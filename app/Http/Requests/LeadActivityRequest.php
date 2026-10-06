<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadActivityRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'activity_type' => ['required', Rule::in(['note', 'call', 'email', 'whatsapp', 'meeting', 'linkedin', 'status_change', 'system'])],
            'channel' => ['nullable', 'string', 'max:30'], 'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:20000'], 'outcome' => ['nullable', 'string', 'max:100'],
            'occurred_at' => ['nullable', 'date'], 'next_follow_up_at' => ['nullable', 'date'],
        ];
    }
}
