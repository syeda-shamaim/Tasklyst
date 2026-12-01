<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation rules for creating AND updating a project.
 */
class ProjectRequest extends FormRequest
{
    /**
     * Ownership is checked in the controller with the ProjectPolicy,
     * so here we only allow the request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(Project::STATUSES)],
        ];
    }
}
