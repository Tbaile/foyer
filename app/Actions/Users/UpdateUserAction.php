<?php

namespace App\Actions\Users;

use App\Enums\Role;
use App\Models\User;

class UpdateUserAction
{
    /**
     * Update a user; a null password keeps the current one.
     */
    public function handle(User $user, string $name, string $email, Role $role, ?string $password): void
    {
        $user->fill(['name' => $name, 'email' => $email, 'role' => $role]);

        if ($password !== null) {
            $user->password = $password;
        }

        $user->save();
    }
}
