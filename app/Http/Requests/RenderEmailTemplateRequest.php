<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RenderEmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'currency_code' => strtoupper(trim((string) $this->input('currency_code'))),
            'billing_cycle_code' => strtolower(trim((string) $this->input('billing_cycle_code', 'monthly'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'currency_code' => [
                'required',
                'string',
                'max:10',
                Rule::exists('currencies', 'code')->where('is_active', true),
            ],
            'billing_cycle_code' => [
                'required',
                'string',
                'max:50',
                Rule::exists('billing_cycles', 'code')->where('is_active', true),
            ],
            'selected_plan_id' => [
                'nullable',
                'integer',
                Rule::exists('plans', 'id')->where('is_active', true),
            ],
            'variables' => ['nullable', 'array', 'max:100'],
            'variables.*' => ['nullable', 'string', 'max:10000'],
        ];
    }
}
