<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutPageMissionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'missions' => ['required', 'array', 'size:4'],
            'missions.*' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'missions.required' => 'Empat misi wajib diisi.',
            'missions.size' => 'Misi harus berjumlah tepat empat.',
            'missions.*.required' => 'Setiap misi wajib diisi.',
            'missions.*.string' => 'Misi harus berupa teks.',
        ];
    }
}
