<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('creates the super-admin user from the config only once', function () {
    config([
        'auth.admin.email' => 'admin@example.com',
        'auth.admin.password' => 'secret-password',
    ]);

    $this->seed();
    $this->seed();

    expect(User::count())->toBe(1);

    $admin = User::firstWhere('email', 'admin@example.com');
    expect(Hash::check('secret-password', $admin->password))->toBeTrue()
        ->and($admin->role)->toBe(Role::SuperAdmin);
});
