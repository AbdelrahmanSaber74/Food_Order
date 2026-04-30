<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title'    => 'required|string|max:100|unique:categories,title',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'featured' => 'required|in:Yes,No',
            'active'   => 'required|in:Yes,No',
        ];
    }
}
