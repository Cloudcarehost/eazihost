<?php

namespace App\Http\Requests;

use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadUpsertRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'], 'company_name' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email:rfc,dns', 'max:255'], 'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp_number' => ['nullable', 'string', 'max:32'], 'alternate_phone' => ['nullable', 'string', 'max:50'],
            'alternate_email' => ['nullable', 'email:rfc,dns', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:2048'], 'linkedin_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'max:2048'], 'facebook_url' => ['nullable', 'url', 'max:2048'],
            'country_code' => ['nullable', 'string', 'size:2'], 'timezone' => ['nullable', 'timezone'],
            'preferred_contact_method' => ['nullable', Rule::in(['phone', 'whatsapp', 'email', 'linkedin', 'instagram', 'facebook'])],
            'preferred_contact_time' => ['nullable', 'string', 'max:100'], 'source' => ['nullable', 'string', 'max:50'],
            'source_detail' => ['nullable', 'string', 'max:255'], 'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'], 'utm_campaign' => ['nullable', 'string', 'max:180'],
            'landing_page' => ['nullable', 'url', 'max:2048'], 'status' => ['nullable', Rule::in(Lead::STATUSES)],
            'priority' => ['nullable', Rule::in(Lead::PRIORITIES)], 'score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')], 'estimated_value' => ['nullable', 'numeric', 'min:0'],
            'currency_code' => ['nullable', 'string', 'size:3'], 'expected_close_date' => ['nullable', 'date'],
            'development_requirements' => ['nullable', 'string', 'max:20000'], 'internal_notes' => ['nullable', 'string', 'max:20000'],
            'marketing_consent' => ['nullable', 'boolean'], 'do_not_contact' => ['nullable', 'boolean'],
            'lost_reason' => ['nullable', 'string', 'max:100'], 'lost_notes' => ['nullable', 'string', 'max:10000'],
            'whmcs_client_id' => ['nullable', 'integer', 'min:1'], 'next_follow_up_at' => ['nullable', 'date'],
            'interests' => ['nullable', 'array', 'max:20'], 'interests.*.service_type' => ['required_with:interests', Rule::in(['hosting', 'domain', 'development', 'migration', 'security', 'other'])],
            'interests.*.plan_id' => ['nullable', 'integer', 'min:1'], 'interests.*.service_name' => ['nullable', 'string', 'max:150'],
            'interests.*.domain_name' => ['nullable', 'string', 'max:255'], 'interests.*.billing_cycle_months' => ['nullable', 'integer', 'min:1', 'max:120'],
            'interests.*.quantity' => ['nullable', 'integer', 'min:1', 'max:10000'], 'interests.*.estimated_value' => ['nullable', 'numeric', 'min:0'],
            'interests.*.currency_code' => ['nullable', 'string', 'size:3'], 'interests.*.requirements' => ['nullable', 'string', 'max:10000'],
            'initial_note' => ['nullable', 'string', 'max:20000'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if (! $this->input('email') && ! $this->input('phone') && ! $this->input('whatsapp_number')) {
                $validator->errors()->add('email', 'Provide at least an email address, phone number, or WhatsApp number.');
            }
            if ($this->input('status') === 'lost' && ! $this->input('lost_reason')) {
                $validator->errors()->add('lost_reason', 'A lost reason is required when a lead is marked lost.');
            }
        }];
    }
}
