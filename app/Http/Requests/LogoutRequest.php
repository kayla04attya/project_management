<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LogoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        // user sudah diautentikasi oleh sanctum middleware
        return true;
    }

    public function rules(): array
    {
        // tidak ada field yang perlu divalidasi
        return [];
    }
}
