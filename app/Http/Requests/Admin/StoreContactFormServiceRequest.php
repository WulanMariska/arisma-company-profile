<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactFormServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:contact_form_services,name',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama bidang layanan wajib diisi.',
            'name.string' => 'Nama bidang layanan harus berupa teks.',
            'name.max' => 'Nama bidang layanan maksimal 255 karakter.',
            'name.unique' => 'Nama bidang layanan sudah tersedia.',
        ];
    }
}
