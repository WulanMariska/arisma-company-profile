<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContactFormServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contactFormService = $this->route('contactFormService');

        $id = is_object($contactFormService)
            ? $contactFormService->id
            : $contactFormService;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('contact_form_services', 'name')->ignore($id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama bidang layanan wajib diisi.',
            'name.string' => 'Nama bidang layanan harus berupa teks.',
            'name.max' => 'Nama bidang layanan maksimal 255 karakter.',
            'name.unique' => 'Nama bidang layanan sudah digunakan.',
        ];
    }
}
