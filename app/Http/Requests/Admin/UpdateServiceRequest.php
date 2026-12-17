<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengubah data JSON segmen warna menjadi array sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $segments = $this->input('hero_title_color_segments');

        if (is_string($segments)) {
            $decodedSegments = json_decode($segments, true);

            if (
                json_last_error() === JSON_ERROR_NONE
                && is_array($decodedSegments)
            ) {
                $this->merge([
                    'hero_title_color_segments' => $decodedSegments,
                ]);
            }
        }
    }

    public function rules(): array
    {
        $serviceId = $this->route('service')?->id;

        return [
            // Informasi utama
            'title' => ['required', 'string', 'max:255'],

            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('services', 'slug')->ignore($serviceId),
            ],

            'type' => ['required', Rule::in(['product', 'service'])],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],

            // Pengaturan Judul Hero
            'hero_title_size' => [
                'sometimes',
                'integer',
                'min:16',
                'max:100',
            ],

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

            // Segmen warna kata pada judul Hero
            'hero_title_color_segments' => [
                'nullable',
                'array',
            ],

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
                Rule::in(['first', 'second']),
            ],

            // Deskripsi layanan
            'content_title' => [
                'required',
                'string',
                'max:255',
            ],

            'content_description' => [
                'nullable',
                'string',
            ],

            // Komitmen kualitas dan pengadaan
            'commitment_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'commitment_description' => [
                'nullable',
                'string',
            ],

            // Cakupan pengadaan dan pasokan
            'coverage_title' => [
                'required',
                'string',
                'max:255',
            ],

            'coverage_description' => [
                'nullable',
                'string',
            ],

            // Enam card cakupan
            'items' => [
                'required',
                'array',
                'size:6',
            ],

            'items.*.id' => [
                'nullable',
                'integer',
                'distinct',
                Rule::exists('service_detail_items', 'id')
                    ->where('service_id', $serviceId),
            ],

            'items.*.description' => [
                'required',
                'string',
            ],

            'items.*.sort_order' => [
                'required',
                'integer',
                'between:1,6',
                'distinct',
            ],

            'items.*.is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * Validasi tambahan untuk rentang teks warna judul Hero.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $title = $this->input('title', '');

                if (! is_string($title)) {
                    return;
                }

                $titleLength = mb_strlen($title);

                $segments = $this->input(
                    'hero_title_color_segments',
                    []
                );

                if (! is_array($segments)) {
                    return;
                }

                foreach ($segments as $index => $segment) {
                    if (! is_array($segment)) {
                        continue;
                    }

                    $start = $segment['start'] ?? null;
                    $end = $segment['end'] ?? null;

                    if (
                        ! is_numeric($start)
                        || ! is_numeric($end)
                    ) {
                        continue;
                    }

                    if ((int) $end <= (int) $start) {
                        $validator->errors()->add(
                            "hero_title_color_segments.{$index}.end",
                            'Posisi akhir warna harus lebih besar dari posisi awal.'
                        );
                    }

                    if ((int) $end > $titleLength) {
                        $validator->errors()->add(
                            "hero_title_color_segments.{$index}.end",
                            'Rentang warna tidak boleh melebihi panjang judul.'
                        );
                    }
                }
            },
        ];
    }
}
