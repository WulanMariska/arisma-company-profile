<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProcurementStepsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'steps' => ['required', 'array'],
            'steps.*.id' => [
                'required',
                'integer',
                'exists:procurement_steps,id',
            ],
            'steps.*.title' => ['required', 'string', 'max:255'],
            'steps.*.description' => ['required', 'string'],
            'steps.*.is_active' => ['required', 'boolean'],
        ];
    }

}
