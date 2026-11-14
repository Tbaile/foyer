<?php

use App\Models\User;

test('a user signs in, lands on the dashboard and signs out', function () {
    $user = User::factory()->create();

    visit('/')
        ->assertPathIs('/login')
        ->fill('input[type=email]', $user->email)
        ->fill('input[type=password]', 'password')
        ->click('button[type=submit]')
        ->waitForText($user->email)
        ->assertPathIs('/dashboard')
        ->assertNoSmoke()
        ->press('Sign out')
        ->waitForText('Email address')
        ->assertPathIs('/login');
});
