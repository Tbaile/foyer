<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        /** @var User|null $user */
        $user = $this->route('user');

        return $user
            ? $this->user()->can('update', $user)
            : $this->user()->can('create', User::class);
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
            'role' => [
                'required',
                // Users can't change their own role, so the super-admin can't demote itself.
                $isEditingSelf
                    ? Rule::in([$user->role->value])
                    : Rule::enum(Role::class)->only($this->user()->role->assignableRoles()),
            ],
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
            'role.enum' => __('You cannot give this role'),
        ];
    }
}
