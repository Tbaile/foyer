<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('the seeder creates the admin user from the config', function () {
    config([
        'auth.admin.email' => 'admin@example.com',
        'auth.admin.password' => 'secret-password',
    ]);

    $this->seed();
    $this->seed();

    expect(User::count())->toBe(1);

    $admin = User::firstWhere('email', 'admin@example.com');
    expect(Hash::check('secret-password', $admin->password))->toBeTrue()
        ->and($admin->role)->toBe(Role::Admin);
});
