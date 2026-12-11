<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'phone_number' => ['nullable', 'string'],
            'age' => ['required', 'integer', 'min:1'],
            'email' => ['required', 'email', 'unique:authors,email'],
        ];
    }
}