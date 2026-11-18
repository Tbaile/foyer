<?php

use App\Actions\Users\DeleteUserAction;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Support\SessionKey;
use Inertia\Testing\AssertableInertia as Assert;

it('forbids staff from managing users', function (string $method, string $routeName) {
    $staff = User::factory()->create();

    $this->actingAs($staff)
        ->call($method, route($routeName, ['user' => $staff]))
        ->assertForbidden();
})->with([
    'list' => ['GET', 'users.index'],
    'create' => ['POST', 'users.store'],
    'edit' => ['PUT', 'users.update'],
    'delete' => ['DELETE', 'users.destroy'],
]);

it('lists the users to an admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('users/Index')
            ->where('users.0.email', $admin->email)
            ->missing('users.0.password'));
});

it('shows the admin the temporary password, ignoring one sent by the admin', function () {
    $response = $this->actingAs(User::factory()->admin()->create())
        ->post(route('users.store'), [
            'name' => 'Marco Rossi',
            'email' => 'marco@example.com',
            'role' => 'staff',
            'password' => 'chosen-by-admin',
        ]);

    $response->assertRedirect(route('users.index'))
        ->assertInertiaFlash('temporaryPassword.name', 'Marco Rossi');
    $temporaryPassword = session(SessionKey::FLASH_DATA)['temporaryPassword']['password'];
    $user = User::firstWhere('email', 'marco@example.com');
    expect(Hash::check($temporaryPassword, $user->password))->toBeTrue();
    expect(Hash::check('chosen-by-admin', $user->password))->toBeFalse();
});

it('rejects an email address already in use', function () {
    $existing = User::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('users.store'), [
            'name' => 'Marco Rossi',
            'email' => $existing->email,
            'role' => 'staff',
        ])
        ->assertSessionHasErrors(['email' => 'Email address already in use. Enter another one.']);

    expect(User::count())->toBe(2);
});

it('keeps the password when an edit leaves it empty', function () {
    $user = User::factory()->create();
    $passwordHash = $user->password;

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('users.update', $user), [
            'name' => 'New name',
            'email' => $user->email,
            'role' => 'admin',
            'password' => '',
        ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHasNoErrors();

    expect($user->refresh()->password)->toBe($passwordHash);
});

it('prevents admins from changing their own role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'staff',
        ])
        ->assertSessionHasErrors(['role' => 'You cannot change your own role']);

    expect($admin->refresh()->role)->toBe(Role::Admin);
});

it('deletes a user', function () {
    $user = User::factory()->create();
    $this->mock(DeleteUserAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (User $deleted): bool => $deleted->is($user)));

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'));
});

it('prevents admins from deleting themselves', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $admin))
        ->assertForbidden();
});
