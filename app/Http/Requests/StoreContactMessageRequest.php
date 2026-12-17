<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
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
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'whatsapp' => [
                'required',
                'string',
                'max:30',
            ],

            'service' => [
                'required',
                'string',
                'max:255',
                Rule::exists('contact_form_services', 'name')
                    ->where('is_active', true),
            ],

            'message' => [
                'required',
                'string',
                'max:5000',
            ],
        ];
    }
}
