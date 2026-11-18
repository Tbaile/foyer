<?php

use App\Actions\Users\UpdateUserAction;
use App\Enums\Role;
use App\Models\User;

it('updates the user and keeps the password', function () {
    $user = User::factory()->create();
    $passwordHash = $user->password;

    app(UpdateUserAction::class)->handle($user, 'New name', 'new@example.com', Role::Admin);

    $user->refresh();
    expect($user->name)->toBe('New name');
    expect($user->email)->toBe('new@example.com');
    expect($user->role)->toBe(Role::Admin);
    expect($user->password)->toBe($passwordHash);
});
