<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * The search, filters and page size of the attendee list, read from the query string.
 * Who can see the list is checked by the route's `attendees.view` middleware.
 */
class ListAttendeesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', 'array'],
            'type.*' => ['in:guest,sponsor'],
            'status' => ['nullable', 'array'],
            'status.*' => ['in:checked_in,not_checked_in'],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
        ];
    }
}
