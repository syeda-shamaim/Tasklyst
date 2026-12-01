<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation rules for the "My Profile" form.
 * Laravel runs these rules automatically before the controller method runs.
 */
class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // any logged-in user may edit their own profile
    }

    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'max:30'],
            'job_title' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
