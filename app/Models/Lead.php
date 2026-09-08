<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Lead extends Model
{
    public const STATUSES = ['new', 'contacted', 'qualified', 'proposal_sent', 'negotiation', 'won', 'lost', 'on_hold', 'spam'];
    public const PRIORITIES = ['hot', 'warm', 'cold'];

    protected $fillable = [
        'lead_code', 'name', 'company_name', 'email', 'email_normalized', 'phone', 'phone_normalized',
        'whatsapp_number', 'alternate_phone', 'alternate_email', 'website_url', 'linkedin_url', 'instagram_url',
        'facebook_url', 'country_code', 'timezone', 'preferred_contact_method', 'preferred_contact_time',
        'source', 'source_detail', 'utm_source', 'utm_medium', 'utm_campaign', 'landing_page', 'status',
        'priority', 'score', 'assigned_to', 'estimated_value', 'currency_code', 'expected_close_date',
        'development_requirements', 'internal_notes', 'marketing_consent', 'marketing_consent_at',
        'do_not_contact', 'lost_reason', 'lost_notes', 'whmcs_client_id', 'last_contacted_at',
        'last_followed_up_at', 'next_follow_up_at', 'converted_at', 'lost_at', 'whmcs_synced_at',
    ];

    protected $appends = ['contact_links'];

    protected function casts(): array
    {
        return [
            'score' => 'integer', 'estimated_value' => 'decimal:2', 'expected_close_date' => 'date',
            'marketing_consent' => 'boolean', 'marketing_consent_at' => 'datetime', 'do_not_contact' => 'boolean',
            'last_contacted_at' => 'datetime', 'last_followed_up_at' => 'datetime', 'next_follow_up_at' => 'datetime',
            'converted_at' => 'datetime', 'lost_at' => 'datetime', 'whmcs_synced_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $lead): void {
            $lead->lead_code ??= 'LD-'.now()->format('ymd').'-'.strtoupper(Str::random(6));
            $lead->email_normalized = self::normalizeEmail($lead->email);
            $lead->phone_normalized = self::normalizePhone($lead->phone);
        });

        static::saving(function (self $lead): void {
            $lead->email_normalized = self::normalizeEmail($lead->email);
            $lead->phone_normalized = self::normalizePhone($lead->phone);
        });
    }

    public static function normalizeEmail(?string $email): ?string
    {
        $email = strtolower(trim((string) $email));
        return $email !== '' ? $email : null;
    }

    public static function normalizePhone(?string $phone): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $phone) ?? '';
        return $phone !== '' ? $phone : null;
    }

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function interests(): HasMany { return $this->hasMany(LeadInterest::class); }
    public function activities(): HasMany { return $this->hasMany(LeadActivity::class); }
    public function followUps(): HasMany { return $this->hasMany(LeadFollowUp::class); }
    public function messages(): HasMany { return $this->hasMany(LeadMessage::class); }
    public function attachments(): HasMany { return $this->hasMany(LeadAttachment::class); }
    public function statusHistories(): HasMany { return $this->hasMany(LeadStatusHistory::class); }
    public function quotations(): HasMany { return $this->hasMany(LeadQuotation::class); }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') return $query;
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
        return $query->where(fn (Builder $q) => $q->where('name', 'like', $like)->orWhere('company_name', 'like', $like)
            ->orWhere('email_normalized', 'like', $like)->orWhere('phone_normalized', 'like', $like)->orWhere('lead_code', 'like', $like));
    }

    /** @return array<string, string> */
    public function getContactLinksAttribute(): array
    {
        $phone = self::normalizePhone($this->phone);
        $whatsapp = self::normalizePhone($this->whatsapp_number ?: $this->phone);

        return array_filter([
            'call' => $phone ? 'tel:+'.$phone : null,
            'email' => $this->email ? 'mailto:'.$this->email : null,
            'whatsapp' => $whatsapp ? 'https://wa.me/'.$whatsapp : null,
            'website' => $this->website_url,
            'linkedin' => $this->linkedin_url,
            'instagram' => $this->instagram_url,
            'facebook' => $this->facebook_url,
        ]);
    }
}
