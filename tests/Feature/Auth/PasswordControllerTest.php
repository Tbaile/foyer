<?php

use App\Actions\Auth\ChangePasswordAction;
use App\Actions\Auth\RevokeOtherSessionsAction;
use App\Models\User;

it('sends users with a temporary password to change it', function (string $routeName) {
    $this->actingAs(User::factory()->admin()->withTemporaryPassword()->create())
        ->get(route($routeName))
        ->assertRedirect(route('password.edit'));
})->with(['dashboard', 'users.index']);

it('lets users with a temporary password reach the change password page and sign out', function () {
    $this->actingAs(User::factory()->withTemporaryPassword()->create());

    $this->get(route('password.edit'))->assertOk();
    $this->post(route('logout'))->assertRedirect(route('login'));
});

it('changes the password and sends the user to the dashboard', function () {
    $user = User::factory()->withTemporaryPassword()->create();
    $this->mock(ChangePasswordAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (User $changed): bool => $changed->is($user)), 'New-secret-1!');
    $this->mock(RevokeOtherSessionsAction::class)->shouldNotReceive('handle');

    $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'New-secret-1!',
            'password_confirmation' => 'New-secret-1!',
        ])
        ->assertRedirect(route('dashboard'))
        ->assertInertiaFlash('toast', ['kind' => 'success', 'title' => 'Password changed']);
});

it('changes a regular password, revokes the other sessions on request and goes back', function () {
    $user = User::factory()->create();
    $this->mock(ChangePasswordAction::class)->shouldReceive('handle')->once();
    $this->mock(RevokeOtherSessionsAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with(Mockery::on(fn (User $revoked): bool => $revoked->is($user)), Mockery::type('string'));

    $this->actingAs($user)
        ->from(route('users.index'))
        ->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'New-secret-1!',
            'password_confirmation' => 'New-secret-1!',
            'revoke_other_sessions' => true,
        ])
        ->assertRedirect(route('users.index'))
        ->assertInertiaFlash('toast', [
            'kind' => 'success',
            'title' => 'Password changed',
            'description' => 'Other browsers and devices have been signed out.',
        ]);
});

it('rejects a wrong current password', function () {
    $user = User::factory()->withTemporaryPassword()->create();

    $this->actingAs($user)
        ->put(route('password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'New-secret-1!',
            'password_confirmation' => 'New-secret-1!',
        ])
        ->assertSessionHasErrors(['current_password' => 'Current password not correct. Check it and try again.']);

    expect($user->refresh()->must_change_password)->toBeTrue();
});

it('rejects keeping the temporary password', function () {
    $this->actingAs(User::factory()->withTemporaryPassword()->create())
        ->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertSessionHasErrors(['password' => 'Enter a password different from the current one']);
});
