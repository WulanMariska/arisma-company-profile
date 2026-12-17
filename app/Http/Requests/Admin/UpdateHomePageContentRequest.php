<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomePageContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'about_title' => ['nullable', 'string', 'max:255'],
            'about_heading' => ['nullable', 'string', 'max:255'],
            'about_summary' => ['nullable', 'string'],

            'about_business_count' => [
                'required',
                'integer',
                'min:0',
                'max:999999',
            ],

            'about_business_summary' => ['nullable', 'string'],

            'about_advantage_one_title' => ['nullable', 'string', 'max:255'],
            'about_advantage_one_description' => ['nullable', 'string'],

            'about_advantage_two_title' => ['nullable', 'string', 'max:255'],
            'about_advantage_two_description' => ['nullable', 'string'],

            'about_visible' => ['required', 'boolean'],
            'services_visible' => ['required', 'boolean'],
            'gallery_visible' => ['required', 'boolean'],

            'service_count' => ['required', 'integer', 'in:3,4,6'],
            'gallery_count' => ['required', 'integer', 'in:4,6,8'],
        ];
    }
}
