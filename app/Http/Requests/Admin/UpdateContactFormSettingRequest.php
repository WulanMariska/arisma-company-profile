<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactFormSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'form_title' => [
                'required',
                'string',
                'max:255',
            ],
            'form_description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'name_label' => [
                'required',
                'string',
                'max:255',
            ],
            'name_placeholder' => [
                'required',
                'string',
                'max:255',
            ],
            'email_label' => [
                'required',
                'string',
                'max:255',
            ],
            'email_placeholder' => [
                'required',
                'string',
                'max:255',
            ],
            'whatsapp_label' => [
                'required',
                'string',
                'max:255',
            ],
            'whatsapp_placeholder' => [
                'required',
                'string',
                'max:255',
            ],
            'service_label' => [
                'required',
                'string',
                'max:255',
            ],
            'service_placeholder' => [
                'required',
                'string',
                'max:255',
            ],
            'message_label' => [
                'required',
                'string',
                'max:255',
            ],
            'message_placeholder' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'submit_button_text' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }
}
