<?php

namespace App\Actions\Users;

use App\Models\User;

class DeleteUserAction
{
    /**
     * Delete a user.
     */
    public function handle(User $user): void
    {
        $user->delete();
    }
}
