<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateServicePageSettingRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $segments = $this->input('hero_title_color_segments');

        if (is_string($segments)) {
            $decoded = json_decode($segments, true);

            if (is_array($decoded)) {
                $this->merge([
                    'hero_title_color_segments' => $decoded,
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
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'hero_button' => ['nullable', 'string', 'max:255'],
            'hero_link' => ['nullable', 'string', 'max:255'],
            'hero_second_button' => ['nullable', 'string', 'max:255'],
            'hero_second_link' => ['nullable', 'string', 'max:255'],

            // Pengaturan Judul Hero
            'hero_title_size' => [
                'required',
                'integer',
                'min:16',
                'max:120',
            ],
            'hero_title_alignment' => [
                'required',
                Rule::in(['left', 'center', 'right', 'justify']),
            ],
            'hero_title_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'hero_title_accent_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            // Segmen warna judul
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
                Rule::in(['first', 'second']),
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $titleLength = mb_strlen(
                    (string) $this->input('hero_title', '')
                );

                $segments = $this->input('hero_title_color_segments', []);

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
                        is_numeric($start)
                        && is_numeric($end)
                        && $end <= $start
                    ) {
                        $validator->errors()->add(
                            "hero_title_color_segments.{$index}.end",
                            'Akhir segmen harus lebih besar dari awal segmen.'
                        );
                    }

                    if (is_numeric($end) && $end > $titleLength) {
                        $validator->errors()->add(
                            "hero_title_color_segments.{$index}.end",
                            'Rentang warna melebihi panjang judul.'
                        );
                    }
                }
            },
        ];
    }
}
