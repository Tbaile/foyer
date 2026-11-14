<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('a signed in user sees the dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('auth.user.email', $user->email));
});

test('a guest is redirected to the sign in page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});
