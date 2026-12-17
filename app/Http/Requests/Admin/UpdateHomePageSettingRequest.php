<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateHomePageSettingRequest extends FormRequest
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
            // HERO CONTENT
            'hero_category' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],

            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // HERO BUTTON
            'hero_button' => ['nullable', 'string', 'max:100'],
            'hero_link' => ['nullable', 'string', 'max:255'],
            'hero_second_button' => ['nullable', 'string', 'max:100'],
            'hero_second_link' => ['nullable', 'string', 'max:255'],

            // HERO TITLE STYLING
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

            // ABOUT CONTENT
            'about_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'about_heading' => [
                'nullable',
                'string',
                'max:255',
            ],

            'about_summary' => [
                'nullable',
                'string',
            ],

            // ABOUT BUSINESS STATISTIC
            'about_business_count' => [
                'nullable',
                'integer',
                'min:0',
                'max:999999',
            ],

            'about_business_summary' => [
                'nullable',
                'string',
            ],

            // ABOUT ADVANTAGE ONE - TERPERCAYA
            'about_advantage_one_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'about_advantage_one_description' => [
                'nullable',
                'string',
            ],

            // ABOUT ADVANTAGE TWO - BERORIENTASI DIGITAL
            'about_advantage_two_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'about_advantage_two_description' => [
                'nullable',
                'string',
            ],

            // VISIBILITY
            'about_visible' => ['required', 'boolean'],
            'services_visible' => ['required', 'boolean'],
            'gallery_visible' => ['required', 'boolean'],

            // DISPLAY COUNT
            'service_count' => [
                'required',
                'integer',
                'min:1',
                'max:8',
            ],

            'gallery_count' => [
                'required',
                'integer',
                'in:4,6,8',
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
                        is_numeric($start)
                        && is_numeric($end)
                        && $end <= $start
                    ) {
                        $validator->errors()->add(
                            "hero_title_color_segments.{$index}.end",
                            'Akhir segmen harus lebih besar dari awal segmen.'
                        );
                    }

                    if (
                        is_numeric($end)
                        && $end > $titleLength
                    ) {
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
