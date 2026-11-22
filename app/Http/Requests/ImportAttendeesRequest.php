<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * The revised Eventbrite export to import. Who can import is checked by the route's `attendees.import` middleware.
 */
class ImportAttendeesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 5 MB: a thousand attendees take about 100 KB.
            'file' => ['required', 'file', 'extensions:csv', 'max:5120'],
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
            'file.required' => __('Choose a CSV file'),
            'file.extensions' => __('Choose a CSV file'),
            'file.max' => __('The file is larger than 5 MB'),
        ];
    }
}
