<?php

use App\Actions\Auth\AuthenticateUserAction;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Inertia\Testing\AssertableInertia as Assert;

test('the sign in page renders', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

test('a user signs in and lands on the dashboard', function () {
    $this->mock(AuthenticateUserAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with('marco@example.com', 'password', '127.0.0.1');

    $this->post(route('login.store'), [
        'email' => 'marco@example.com',
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));
});

test('a failed sign in shows the error', function () {
    $this->mock(AuthenticateUserAction::class)
        ->shouldReceive('handle')
        ->andThrow(ValidationException::withMessages(['credentials' => 'Not signed in']));

    $this->post(route('login.store'), [
        'email' => 'marco@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors(['credentials' => 'Not signed in']);
});

test('email and password are required', function () {
    $this->post(route('login.store'))
        ->assertSessionHasErrors([
            'email' => __('Enter your email address'),
            'password' => __('Enter your password'),
        ]);
});

test('a signed in user is redirected away from the sign in page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

test('a user signs out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
