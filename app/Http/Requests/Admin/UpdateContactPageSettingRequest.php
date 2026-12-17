<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactPageSettingRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $segments = $this->input('hero_title_color_segments');

        if (is_string($segments)) {
            $decodedSegments = json_decode($segments, true);

            if (
                json_last_error() === JSON_ERROR_NONE &&
                is_array($decodedSegments)
            ) {
                $this->merge([
                    'hero_title_color_segments' => $decodedSegments,
                ]);
            }
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // ==========================================
            // PENGATURAN HERO
            // ==========================================

            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'hero_title_size' => ['nullable', 'integer', 'min:20', 'max:100'],
            'hero_title_alignment' => ['nullable', 'in:left,center,right'],
            'hero_title_color' => ['nullable', 'string', 'max:20'],
            'hero_title_accent_color' => ['nullable', 'string', 'max:20'],

            // Warna per bagian judul Hero
            'hero_title_color_segments' => ['nullable', 'array'],
            'hero_title_color_segments.*.start' => [
                'required',
                'integer',
                'min:0',
            ],
            'hero_title_color_segments.*.end' => [
                'required',
                'integer',
                'min:1',
            ],
            'hero_title_color_segments.*.color' => [
                'required',
                'in:first,second',
            ],

            // ==========================================
            // INFORMASI KONTAK PERUSAHAAN
            // ==========================================

            'whatsapp' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'address_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}
