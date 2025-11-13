<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SightingRequest
 *
 * Handles validation rules for creating and updating sighting records.
 * Using a form request isolates validation logic from the controller and
 * automatically redirects back with error messages when validation fails.
 */
class SightingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization is not implemented for this assignment. Allow all requests.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'species' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'sighting_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}