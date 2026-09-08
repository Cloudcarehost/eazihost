<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadQuotation extends Model
{
    public const STATUSES = ['draft', 'sent', 'viewed', 'accepted', 'rejected', 'expired', 'cancelled'];
    protected $fillable = ['lead_id', 'quote_number', 'public_token', 'status', 'currency_code', 'subtotal', 'discount_amount', 'tax_amount', 'total', 'valid_until', 'terms', 'notes', 'created_by', 'updated_by', 'whmcs_order_id', 'issued_at', 'sent_at', 'viewed_at', 'accepted_at', 'rejected_at', 'expired_at', 'metadata'];
    protected function casts(): array { return ['subtotal' => 'decimal:2', 'discount_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'total' => 'decimal:2', 'valid_until' => 'date', 'issued_at' => 'datetime', 'sent_at' => 'datetime', 'viewed_at' => 'datetime', 'accepted_at' => 'datetime', 'rejected_at' => 'datetime', 'expired_at' => 'datetime', 'metadata' => 'array']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function updater(): BelongsTo { return $this->belongsTo(User::class, 'updated_by'); }
    public function items(): HasMany { return $this->hasMany(LeadQuotationItem::class); }
    public function events(): HasMany { return $this->hasMany(LeadQuotationEvent::class); }
}
