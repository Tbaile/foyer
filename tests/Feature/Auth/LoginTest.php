<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the sign in page renders', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/Login'));
});

test('a user signs in with valid credentials', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('a wrong password is rejected', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors(['credentials' => __('Email address or password not correct. Check them and try again.')]);

    $this->assertGuest();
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
