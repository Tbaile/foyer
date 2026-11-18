<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class RevokeOtherSessionsAction
{
    /**
     * Sign the user out everywhere except the session they are using.
     */
    public function handle(User $user, string $currentSessionId): void
    {
        // shortcut: needs the database session driver (the default), revoke through the driver if another one is adopted
        DB::connection(config('session.connection'))
            ->table(config('session.table'))
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();
    }
}
