<?php

use App\Actions\Auth\ChangePasswordAction;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('replaces the password and clears the temporary password flag', function () {
    $user = User::factory()->withTemporaryPassword()->create();

    app(ChangePasswordAction::class)->handle($user, 'New-secret-1!');

    $user->refresh();
    expect($user->must_change_password)->toBeFalse();
    expect(Hash::check('New-secret-1!', $user->password))->toBeTrue();
});
