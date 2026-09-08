<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeadMessageUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'recipient' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:100000'],
            'scheduled_at' => ['required', 'date', 'after:now'],
        ];
    }
}
