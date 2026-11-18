<?php

namespace App\Http\Controllers;

use App\Actions\Users\CreateUserAction;
use App\Actions\Users\UpdateUserAction;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
    public function store(UserRequest $request, CreateUserAction $createUser): RedirectResponse
    {
        $temporaryPassword = $createUser->handle($request->validated());

        Inertia::flash('temporaryPassword', ['name' => $request->validated('name'), 'password' => $temporaryPassword]);

        return to_route('users.index');
    }

    /**
     * Update a user; an empty password keeps the current one.
     */
    public function update(UserRequest $request, User $user, UpdateUserAction $updateUser): RedirectResponse
    {
        $updateUser->handle($user, $request->validated());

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
