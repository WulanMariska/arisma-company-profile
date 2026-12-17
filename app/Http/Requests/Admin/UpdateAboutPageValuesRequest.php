<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutPageValuesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

 public function rules(): array
    {
        return [
            'values' => ['required', 'array'],
            'values.*.id' => [
                'required',
                'integer',
                'exists:about_page_values,id',
            ],
            'values.*.title' => ['required', 'string', 'max:255'],
            'values.*.description' => ['required', 'string'],
            'values.*.is_active' => ['required', 'boolean'],
        ];
    }

}
