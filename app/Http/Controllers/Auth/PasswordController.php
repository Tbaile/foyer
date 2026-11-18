<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\ChangePasswordAction;
use App\Actions\Auth\RevokeOtherSessionsAction;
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
     * Replace the signed in user's password, temporary or not, and optionally sign out the other sessions.
     */
    public function update(
        ChangePasswordRequest $request,
        ChangePasswordAction $changePassword,
        RevokeOtherSessionsAction $revokeOtherSessions,
    ): RedirectResponse {
        $wasTemporary = $request->user()->must_change_password;

        $changePassword->handle($request->user(), $request->validated('password'));

        $isRevokingOtherSessions = $request->boolean('revoke_other_sessions');

        if ($isRevokingOtherSessions) {
            $revokeOtherSessions->handle($request->user(), $request->session()->getId());
        }

        Inertia::flash('toast', array_filter([
            'kind' => 'success',
            'title' => __('Password changed'),
            'description' => $isRevokingOtherSessions ? __('Other browsers and devices have been signed out.') : null,
        ]));

        return $wasTemporary ? to_route('dashboard') : back();
    }
}
