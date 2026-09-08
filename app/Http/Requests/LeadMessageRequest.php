<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadMessageRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }
    public function rules(): array
    {
        return [
            'channel' => ['required', Rule::in(['email', 'whatsapp', 'sms'])], 'recipient' => ['nullable', 'string', 'max:255'],
            'subject' => ['required_without:email_template_id', 'nullable', 'string', 'max:255'],
            'body' => ['required_without:email_template_id', 'nullable', 'string', 'max:100000'],
            'email_template_id' => ['nullable', 'integer', Rule::exists('email_templates', 'id')->where('is_active', true)],
            'variables' => ['nullable', 'array'], 'variables.*' => ['nullable', 'string', 'max:1000'],
            'scheduled_at' => ['nullable', 'date', 'after:now'], 'is_marketing' => ['nullable', 'boolean'],
            'whatsapp_template' => ['nullable', 'string', 'max:255'], 'whatsapp_language' => ['nullable', 'string', 'max:20'],
        ];
    }
}
