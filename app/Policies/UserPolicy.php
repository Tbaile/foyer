<?php

namespace App\Policies;

use App\Models\User;

/**
 * Who can act on which user. Which roles they may give is limited by UserRequest.
 */
class UserPolicy
{
    /**
     * Users who can give at least one role can create users.
     */
    public function create(User $actor): bool
    {
        return $actor->role->assignableRoles() !== [];
    }

    /**
     * Users can edit themselves (but not their role) and the users whose role they can give.
     */
    public function update(User $actor, User $user): bool
    {
        return $actor->is($user) || $actor->role->canManage($user->role);
    }

    /**
     * Users can delete the users whose role they can give, never themselves.
     */
    public function delete(User $actor, User $user): bool
    {
        return ! $actor->is($user) && $actor->role->canManage($user->role);
    }
}
