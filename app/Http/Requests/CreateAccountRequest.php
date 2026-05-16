<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'  => ['required', 'integer', 'exists:users,id'],
            'currency' => ['required', 'string', 'size:3'],             
            'balance'  => ['sometimes', 'numeric', 'min:0'],            
        ];
    }
}
