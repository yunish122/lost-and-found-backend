<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mail' => ['required_without:email', 'email'],
            'email' => ['sometimes', 'email'],
            'pass' => ['required_without:password', 'string', 'min:8'],
            'password' => ['sometimes', 'string', 'min:8'],
        ];
    }
}
