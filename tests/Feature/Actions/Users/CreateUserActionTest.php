<?php

use App\Actions\Users\CreateUserAction;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('creates a user who must change the returned temporary password', function () {
    $temporaryPassword = app(CreateUserAction::class)->handle([
        'name' => 'Marco Rossi',
        'email' => 'marco@example.com',
        'role' => 'staff',
    ]);

    $user = User::firstWhere('email', 'marco@example.com');
    expect($user->role)->toBe(Role::Staff);
    expect($user->must_change_password)->toBeTrue();
    expect(Hash::check($temporaryPassword, $user->password))->toBeTrue();
});

it('ignores a password given with the attributes', function () {
    app(CreateUserAction::class)->handle([
        'name' => 'Marco Rossi',
        'email' => 'marco@example.com',
        'role' => 'staff',
        'password' => 'chosen-by-admin',
    ]);

    expect(Hash::check('chosen-by-admin', User::firstWhere('email', 'marco@example.com')->password))->toBeFalse();
});
