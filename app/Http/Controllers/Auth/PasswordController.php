<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ChangePasswordAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PasswordController extends Controller
{
    /**
     * Show the change password page.
     */
    public function edit(): Response
    {
        return Inertia::render('auth/ChangePassword');
    }

    /**
     * Replace the signed in user's password, temporary or not.
     */
    public function update(ChangePasswordRequest $request, ChangePasswordAction $changePassword): RedirectResponse
    {
        $changePassword->handle($request->user(), $request->validated('password'));

        return to_route('dashboard');
    }
}
