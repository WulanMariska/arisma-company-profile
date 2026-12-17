<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PriceRequestSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],

            'primary_button_text' => ['required', 'string', 'max:100'],
            'primary_button_link' => ['required', 'string', 'max:2048'],

            'secondary_button_text' => ['required', 'string', 'max:100'],
            'secondary_button_link' => ['required', 'string', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Label wajib diisi.',
            'title.required' => 'Judul wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'primary_button_text.required' => 'Teks tombol utama wajib diisi.',
            'primary_button_link.required' => 'Link tombol utama wajib diisi.',
            'secondary_button_text.required' => 'Teks tombol kedua wajib diisi.',
            'secondary_button_link.required' => 'Link tombol kedua wajib diisi.',
        ];
    }
}
