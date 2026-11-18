<?php

namespace App\Actions\Users;

use App\Models\User;
use Illuminate\Support\Str;

class CreateUserAction
{
    /**
     * Create a user with a temporary password, to be changed at the first sign in.
     *
     * @param  array<string, mixed>  $attributes
     * @return string The temporary password, readable only now.
     */
    public function handle(array $attributes): string
    {
        // No symbols: the admin passes it on by hand, and symbols are easy to mistype.
        $temporaryPassword = Str::password(16, symbols: false);

        $user = new User($attributes);
        $user->forceFill(['password' => $temporaryPassword, 'must_change_password' => true])->save();

        return $temporaryPassword;
    }
}
