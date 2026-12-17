<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FooterLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Nama Quick Link wajib diisi.',
            'url.required' => 'URL Quick Link wajib diisi.',
        ];
    }
}
