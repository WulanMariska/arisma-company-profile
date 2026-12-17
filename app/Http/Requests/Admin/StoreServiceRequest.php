<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $segments = $this->input('hero_title_color_segments');

        if (is_string($segments)) {
            $decodedSegments = json_decode($segments, true);

            if (is_array($decodedSegments)) {
                $this->merge([
                    'hero_title_color_segments' => $decodedSegments,
                ]);
            }
        }
    }

    public function rules(): array
    {
        return [
            // Informasi utama
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:services,slug'],
            'type' => ['required', Rule::in(['product', 'service'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],

            // Pengaturan Judul Hero
            'hero_title_size' => ['sometimes', 'integer', 'min:16', 'max:100'],
            'hero_title_alignment' => [
                'sometimes',
                Rule::in(['left', 'center', 'right', 'justify']),
            ],
            'hero_title_color' => [
                'sometimes',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'hero_title_accent_color' => [
                'sometimes',
                'string',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'hero_title_color_segments' => ['sometimes', 'array'],
            'hero_title_color_segments.*.start' => ['required', 'integer', 'min:0'],
            'hero_title_color_segments.*.end' => ['required', 'integer', 'min:0'],
            'hero_title_color_segments.*.color' => [
                'required',
                Rule::in(['first', 'second']),
            ],

            // Deskripsi layanan
            'content_title' => ['required', 'string', 'max:255'],
            'content_description' => ['nullable', 'string'],

            // Komitmen kualitas dan pengadaan
            'commitment_title' => ['nullable', 'string', 'max:255'],
            'commitment_description' => ['nullable', 'string'],

            // Cakupan pengadaan dan pasokan
            'coverage_title' => ['required', 'string', 'max:255'],
            'coverage_description' => ['nullable', 'string'],

            // Enam card cakupan
            'items' => ['required', 'array', 'size:6'],
            'items.*.description' => ['required', 'string'],
            'items.*.sort_order' => [
                'required',
                'integer',
                'between:1,6',
                'distinct',
            ],
            'items.*.is_active' => ['required', 'boolean'],
        ];
    }
}
