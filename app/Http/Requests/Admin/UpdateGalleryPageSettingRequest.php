<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGalleryPageSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Konten Hero
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],

            // Gambar Hero
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Ukuran Judul
            'hero_title_size' => [
                'required',
                'integer',
                'min:16',
                'max:120',
            ],

            // Perataan Judul
            'hero_title_alignment' => [
                'required',
                'in:left,center,right,justify',
            ],

            // Warna Tulisan 1
            'hero_title_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            // Warna Tulisan 2
            'hero_title_accent_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            // Warna Khusus per Kata
            'hero_title_color_segments' => [
                'nullable',
                'json',
            ],
        ];
    }
}
