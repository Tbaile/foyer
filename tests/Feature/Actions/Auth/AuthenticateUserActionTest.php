<?php

use App\Actions\Auth\AuthenticateUserAction;
use App\Exceptions\SignInFailedException;
use App\Models\User;

function failSignIn(string $email, string $ip, int $times): void
{
    foreach (range(1, $times) as $attempt) {
        try {
            app(AuthenticateUserAction::class)->handle($email, 'wrong-password', $ip);
        } catch (SignInFailedException) {
        }
    }
}

it('signs the user in with valid credentials', function () {
    $user = User::factory()->create();

    app(AuthenticateUserAction::class)->handle($user->email, 'password', '127.0.0.1');

    $this->assertAuthenticatedAs($user);
});

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    expect(fn () => app(AuthenticateUserAction::class)->handle($user->email, 'wrong-password', '127.0.0.1'))
        ->toThrow(SignInFailedException::class, __('Email address or password not correct. Check them and try again.'));

    $this->assertGuest();
});

it('locks out the email and IP pair after five failed attempts', function () {
    $this->freezeTime();
    $user = User::factory()->create();
    failSignIn($user->email, '127.0.0.1', 5);

    expect(fn () => app(AuthenticateUserAction::class)->handle($user->email, 'password', '127.0.0.1'))
        ->toThrow(SignInFailedException::class, __('Too many attempts. Try again in :seconds seconds.', ['seconds' => 60]));

    $this->assertGuest();
});

it('does not lock out the same email from another IP', function () {
    $user = User::factory()->create();
    failSignIn($user->email, '127.0.0.1', 5);

    app(AuthenticateUserAction::class)->handle($user->email, 'password', '10.0.0.1');

    $this->assertAuthenticatedAs($user);
});

it('forgets failed attempts after a successful sign in', function () {
    $user = User::factory()->create();
    failSignIn($user->email, '127.0.0.1', 4);
    app(AuthenticateUserAction::class)->handle($user->email, 'password', '127.0.0.1');
    auth()->logout();
    failSignIn($user->email, '127.0.0.1', 4);

    app(AuthenticateUserAction::class)->handle($user->email, 'password', '127.0.0.1');

    $this->assertAuthenticatedAs($user);
});
