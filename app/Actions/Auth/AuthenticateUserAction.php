<?php

namespace App\Actions\Auth;

use App\Exceptions\SignInFailedException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthenticateUserAction
{
    /**
     * Sign the user in, locking out an email and IP pair after five failed attempts.
     *
     * @throws SignInFailedException
     */
    public function handle(string $email, string $password, string $ip): void
    {
        $throttleKey = Str::transliterate(Str::lower($email).'|'.$ip);

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw new SignInFailedException(__('Too many attempts. Try again in :seconds seconds.', [
                'seconds' => RateLimiter::availableIn($throttleKey),
            ]));
        }

        if (! Auth::attempt(['email' => $email, 'password' => $password])) {
            RateLimiter::hit($throttleKey);

            throw new SignInFailedException(__('Email address or password not correct. Check them and try again.'));
        }

        RateLimiter::clear($throttleKey);
    }
}
