<?php

use App\Actions\Users\UpdateUserAction;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('updates the user and changes the password when one is given', function () {
    $user = User::factory()->create();

    app(UpdateUserAction::class)->handle($user, [
        'name' => 'New name',
        'email' => $user->email,
        'role' => 'admin',
        'password' => 'New-secret-1!',
    ]);

    $user->refresh();
    expect($user->name)->toBe('New name');
    expect($user->role)->toBe(Role::Admin);
    expect(Hash::check('New-secret-1!', $user->password))->toBeTrue();
});

it('keeps the password when none is given', function () {
    $user = User::factory()->create();
    $passwordHash = $user->password;

    app(UpdateUserAction::class)->handle($user, [
        'name' => 'New name',
        'email' => $user->email,
        'role' => 'staff',
        'password' => null,
    ]);

    expect($user->refresh()->password)->toBe($passwordHash);
});
