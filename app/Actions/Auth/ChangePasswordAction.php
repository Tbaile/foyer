<?php

namespace App\Actions\Auth;

use App\Models\User;

class ChangePasswordAction
{
    /**
     * Replace the user's password, temporary or not.
     */
    public function handle(User $user, string $password): void
    {
        $user->forceFill([
            'password' => $password,
            'must_change_password' => false,
        ])->save();
    }
}
