<?php

namespace App\Actions\Users;

use App\Models\User;

class UpdateUserAction
{
    /**
     * Update a user; a null password keeps the current one.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function handle(User $user, array $attributes): void
    {
        $user->update(array_filter($attributes, fn (mixed $value): bool => $value !== null));
    }
}
