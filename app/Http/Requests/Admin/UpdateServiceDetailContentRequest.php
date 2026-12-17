<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceDetailContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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

            'items.*.title' => ['required', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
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
