<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadFollowUpRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')], 'channel' => ['nullable', Rule::in(['phone', 'whatsapp', 'email', 'meeting', 'linkedin'])],
            'due_at' => ['required', 'date'], 'note' => ['nullable', 'string', 'max:10000'], 'outcome' => ['nullable', 'string', 'max:100'],
        ];
    }
}
