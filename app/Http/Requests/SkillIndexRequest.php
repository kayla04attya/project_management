<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkillIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        // jika hanya admin yg boleh, ganti sesuai policy
        return true;
    }

    public function rules(): array
    {
        return [
            // ?q=frontend
            'q'        => ['sometimes', 'string'],

            // ?per_page=50  (default 10)
            'per_page' => ['sometimes', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'per_page.max' => 'Maximum records per request is 100.',
        ];
    }
}
