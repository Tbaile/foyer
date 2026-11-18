<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validates both creating a user and editing one (when the route has a user).
 */
class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User|null $user */
        $user = $this->route('user');
        $isEditingSelf = $user?->is($this->user()) ?? false;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => array_filter([
                'required',
                Rule::enum(Role::class),
                // Admins can't demote themselves, or the app could end up without an admin.
                $isEditingSelf ? Rule::in([$user->role->value]) : null,
            ]),
            // A new user gets a temporary password from the server instead.
            ...($user ? ['password' => ['nullable', 'string', Password::defaults()]] : []),
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Enter a name'),
            'email.required' => __('Enter an email address'),
            'email.email' => __('Enter a valid email address'),
            'email.unique' => __('Email address already in use. Enter another one.'),
            'role.required' => __('Select a role'),
            'role.in' => __('You cannot change your own role'),
        ];
    }
}
