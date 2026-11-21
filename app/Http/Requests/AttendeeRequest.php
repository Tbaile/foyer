<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates both adding an attendee and editing one.
 * Who can do which is checked by the routes' `attendees.edit` middleware.
 */
class AttendeeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'job_role' => ['nullable', 'string', 'max:255'],
            'is_sponsor' => ['required', 'boolean'],
            'allows_photos' => ['required', 'boolean'],
            'allows_data_sharing' => ['required', 'boolean'],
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
            'first_name.required' => __('Enter a first name'),
            'last_name.required' => __('Enter a last name'),
            'email.required' => __('Enter an email address'),
            'email.email' => __('Enter a valid email address'),
        ];
    }
}
