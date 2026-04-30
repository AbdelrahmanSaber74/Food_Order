<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'food' => 'required|string',
            'price' => 'required|numeric',
            'qty' => 'required|integer|min:1',
            'full_name' => 'required|string|max:150',
            'contact' => 'required|string|max:20',
            'email' => 'required|email|max:150',
            'address' => 'required|string',
        ];
    }
}
