<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadQuotationItem extends Model
{
    protected $fillable = ['lead_quotation_id', 'plan_id', 'item_type', 'name', 'description', 'quantity', 'unit_price', 'line_total', 'billing_cycle_months', 'sort_order', 'metadata'];
    protected function casts(): array { return ['plan_id' => 'integer', 'quantity' => 'integer', 'unit_price' => 'decimal:2', 'line_total' => 'decimal:2', 'billing_cycle_months' => 'integer', 'sort_order' => 'integer', 'metadata' => 'array']; }
    public function quotation(): BelongsTo { return $this->belongsTo(LeadQuotation::class, 'lead_quotation_id'); }
}
