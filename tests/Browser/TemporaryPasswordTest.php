<?php

use App\Models\User;

test('an admin creates a user, who changes the temporary password at the first sign in', function () {
    $this->actingAs(User::factory()->admin()->create());

    $page = visit('/users')
        ->press('Create user')
        ->fill('input[type=text]', 'Marco Rossi')
        ->fill('input[type=email]', 'marco@example.com')
        ->click('button[form=user-form]')
        ->waitForText('Share this temporary password with Marco Rossi')
        ->assertNoSmoke();
    $temporaryPassword = $page->value('input[readonly]');

    auth()->logout();
    visit('/login')
        ->fill('input[type=email]', 'marco@example.com')
        ->fill('input[type=password]', $temporaryPassword)
        ->click('button[type=submit]')
        ->waitForText('Choose a new one to continue')
        ->assertPathIs('/password')
        ->fill('input[autocomplete=current-password]', $temporaryPassword)
        ->fill('input[autocomplete=new-password] >> nth=0', 'New-secret-123!')
        ->fill('input[autocomplete=new-password] >> nth=1', 'New-secret-123!')
        ->click('button[type=submit]')
        ->waitForText('Account')
        ->assertPathIs('/dashboard');
});
