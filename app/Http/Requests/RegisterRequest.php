<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string'],
            'email'     => ['required', 'email', 'unique:m_employee,email'],
            'password'  => ['required', 'min:6'],
            'divisi_id' => ['required'],
            'roles_id'  => ['required'],
        ];
    }
}
