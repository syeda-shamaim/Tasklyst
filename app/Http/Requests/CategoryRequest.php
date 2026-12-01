<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation rules for creating AND updating a category.
 */
class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:50',
                // Name must be unique. When editing, ignore the category being edited
                // ($this->route('category') is null when creating).
                Rule::unique('categories', 'name')->ignore($this->route('category')),
            ],
        ];
    }
}
