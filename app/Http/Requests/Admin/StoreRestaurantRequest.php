<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'address' => 'required|string|max:500',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
