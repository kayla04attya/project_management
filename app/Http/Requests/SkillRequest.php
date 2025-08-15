<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;                // sudah di-proteksi Sanctum
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100|unique:m_skill,name,' . $this->skill?->id,
            'description' => 'nullable|string|max:255',
        ];
    }
}
