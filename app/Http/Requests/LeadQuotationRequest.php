<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadQuotationRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'currency_code' => ['required', 'string', 'size:3'], 'discount_amount' => ['nullable', 'numeric', 'min:0'], 'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'valid_until' => ['nullable', 'date'], 'terms' => ['nullable', 'string', 'max:30000'], 'notes' => ['nullable', 'string', 'max:30000'],
            'items' => ['required', 'array', 'min:1', 'max:100'], 'items.*.plan_id' => ['nullable', 'integer', 'min:1'],
            'items.*.item_type' => ['nullable', Rule::in(['service', 'domain', 'development', 'migration', 'discount', 'other'])],
            'items.*.name' => ['required', 'string', 'max:255'], 'items.*.description' => ['nullable', 'string', 'max:10000'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1', 'max:10000'], 'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.billing_cycle_months' => ['nullable', 'integer', 'min:1', 'max:120'],
        ];
    }
}
