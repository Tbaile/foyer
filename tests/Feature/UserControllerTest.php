<?php

use App\Actions\Users\CreateUserAction;
use App\Actions\Users\DeleteUserAction;
use App\Actions\Users\UpdateUserAction;
use App\Enums\Role;
use App\Models\User;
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

it('creates the user and shows the admin the temporary password', function () {
    $this->mock(CreateUserAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with('Marco Rossi', 'marco@example.com', Role::Staff)
        ->andReturn('temporary-password');

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('users.store'), [
            'name' => 'Marco Rossi',
            'email' => 'marco@example.com',
            'role' => 'staff',
        ])
        ->assertRedirect(route('users.index'))
        ->assertInertiaFlash('temporaryPassword', ['name' => 'Marco Rossi', 'password' => 'temporary-password']);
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
});

it('passes an empty password on as none', function () {
    $user = User::factory()->create();
    $this->mock(UpdateUserAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(
            Mockery::on(fn (User $updated): bool => $updated->is($user)),
            'New name',
            $user->email,
            Role::Admin,
            null,
        );

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('users.update', $user), [
            'name' => 'New name',
            'email' => $user->email,
            'role' => 'admin',
            'password' => '',
        ])
        ->assertRedirect(route('users.index'))
        ->assertSessionHasNoErrors()
        ->assertInertiaFlash('toast', ['kind' => 'success', 'title' => 'User updated', 'description' => 'User New name has been updated']);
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
});

it('deletes a user', function () {
    $user = User::factory()->create();
    $this->mock(DeleteUserAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (User $deleted): bool => $deleted->is($user)));

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('users.destroy', $user))
        ->assertRedirect(route('users.index'))
        ->assertInertiaFlash('toast', ['kind' => 'success', 'title' => 'User deleted', 'description' => "User {$user->name} has been deleted"]);
});

it('prevents admins from deleting themselves', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('users.destroy', $admin))
        ->assertForbidden();
});
