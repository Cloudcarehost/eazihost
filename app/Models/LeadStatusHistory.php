<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadStatusHistory extends Model
{
    protected $fillable = ['lead_id', 'changed_by', 'from_status', 'to_status', 'reason', 'note', 'changed_at'];
    protected function casts(): array { return ['changed_at' => 'datetime']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'changed_by'); }
}
