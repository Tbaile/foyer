<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\AuthenticateUserAction;
use App\Exceptions\SignInFailedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    /**
     * Show the sign in page.
     */
    public function create(): Response
    {
        return Inertia::render('auth/Login');
    }

    /**
     * Sign the user in.
     */
    public function store(LoginRequest $request, AuthenticateUserAction $authenticateUser): RedirectResponse
    {
        try {
            $authenticateUser->handle($request->validated('email'), $request->validated('password'), $request->ip());
        } catch (SignInFailedException $exception) {
            throw ValidationException::withMessages(['credentials' => $exception->getMessage()]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Sign the user out.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
