<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * List the users.
     */
    public function index(): Response
    {
        return Inertia::render('users/Index', [
            'users' => User::orderBy('name')->get(['id', 'name', 'email', 'role']),
        ]);
    }

    /**
     * Create a user with a temporary password, shown once to the admin and changed at the first sign in.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        // No symbols: the admin passes it on by hand, and symbols are easy to mistype.
        $temporaryPassword = Str::password(16, symbols: false);

        $user = new User($request->validated());
        $user->forceFill(['password' => $temporaryPassword, 'must_change_password' => true])->save();

        Inertia::flash('temporaryPassword', ['name' => $user->name, 'password' => $temporaryPassword]);

        return to_route('users.index');
    }

    /**
     * Update a user; an empty password keeps the current one.
     */
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $user->update(array_filter($request->validated(), fn (mixed $value): bool => $value !== null));

        return to_route('users.index');
    }

    /**
     * Delete a user, except the signed in one.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);

        $user->delete();

        return to_route('users.index');
    }
}
