<?php

namespace App\Actions\Users;

use App\Enums\Role;
use App\Models\User;

class UpdateUserAction
{
    /**
     * Update a user's details; users change their password themselves.
     */
    public function handle(User $user, string $name, string $email, Role $role): void
    {
        $user->update(['name' => $name, 'email' => $email, 'role' => $role]);
    }
}
