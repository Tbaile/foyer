<?php

namespace App\Actions\Users;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Str;

class CreateUserAction
{
    /**
     * Create a user with a temporary password, to be changed at the first sign in.
     *
     * @return string The temporary password, readable only now.
     */
    public function handle(string $name, string $email, Role $role): string
    {
        // No symbols: the admin passes it on by hand, and symbols are easy to mistype.
        $temporaryPassword = Str::password(16, symbols: false);

        $user = new User(['name' => $name, 'email' => $email, 'role' => $role]);
        $user->forceFill(['password' => $temporaryPassword, 'must_change_password' => true])->save();

        return $temporaryPassword;
    }
}
