<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation rules for creating AND updating a task.
 */
class TaskRequest extends FormRequest
{
    /**
     * Ownership of an existing task is checked in the controller with the TaskPolicy.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // The project must exist AND belong to the logged-in user,
            // so nobody can add a task to someone else's project.
            'project_id' => [
                'required',
                Rule::exists('projects', 'id')->where('user_id', $this->user()->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(Task::STATUSES)],
            'due_date' => ['nullable', 'date'],

            // Optional list of category ids (checkboxes on the form)
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ];
    }

    /**
     * Friendlier error message for the project rule.
     */
    public function messages(): array
    {
        return [
            'project_id.required' => 'Please choose a project.',
            'project_id.exists' => 'Please choose one of your projects.',
        ];
    }
}
