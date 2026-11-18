<?php

use App\Actions\Auth\AuthenticateUserAction;
use App\Exceptions\SignInFailedException;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the sign in page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

it('signs the user in and sends them to the dashboard', function () {
    $this->mock(AuthenticateUserAction::class)
        ->shouldReceive('handle')
        ->once()
        ->with('marco@example.com', 'password', '127.0.0.1');

    $this->post(route('login.store'), [
        'email' => 'marco@example.com',
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));
});

it('shows the error of a failed sign in', function () {
    $this->mock(AuthenticateUserAction::class)
        ->shouldReceive('handle')
        ->andThrow(new SignInFailedException('Not signed in'));

    $this->post(route('login.store'), [
        'email' => 'marco@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors(['credentials' => 'Not signed in']);
});

it('requires the email and password', function () {
    $this->post(route('login.store'))
        ->assertSessionHasErrors([
            'email' => __('Enter your email address'),
            'password' => __('Enter your password'),
        ]);
});

it('redirects a signed in user away from the sign in page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

it('signs the user out', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
