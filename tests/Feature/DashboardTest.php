<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows the dashboard to a signed in user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('auth.user.email', $user->email));
});

it('redirects a guest to the sign in page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});
