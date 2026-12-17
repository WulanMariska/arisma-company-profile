<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CtaSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cta_title' => ['nullable', 'string', 'max:255'],
            'cta_description' => ['nullable', 'string', 'max:1000'],
            'cta_button' => ['nullable', 'string', 'max:100'],
            'cta_url' => ['nullable', 'string', 'max:2048'],
            'cta_image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}