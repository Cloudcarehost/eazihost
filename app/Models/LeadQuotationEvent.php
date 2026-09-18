<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadQuotationEvent extends Model
{
    protected $fillable = ['lead_quotation_id', 'created_by', 'event_type', 'note', 'metadata', 'occurred_at'];
    protected function casts(): array { return ['metadata' => 'array', 'occurred_at' => 'datetime']; }
    public function quotation(): BelongsTo { return $this->belongsTo(LeadQuotation::class, 'lead_quotation_id'); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
