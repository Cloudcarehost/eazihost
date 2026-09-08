<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadInterest extends Model
{
    protected $fillable = ['service_type', 'plan_id', 'service_name', 'domain_name', 'billing_cycle_months', 'quantity', 'estimated_value', 'currency_code', 'requirements', 'sort_order'];
    protected function casts(): array { return ['plan_id' => 'integer', 'billing_cycle_months' => 'integer', 'quantity' => 'integer', 'estimated_value' => 'decimal:2', 'sort_order' => 'integer']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
}
