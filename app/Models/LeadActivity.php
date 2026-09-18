<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadActivity extends Model
{
    protected $fillable = ['lead_id', 'created_by', 'activity_type', 'channel', 'subject', 'body', 'outcome', 'occurred_at', 'next_follow_up_at', 'metadata'];
    protected function casts(): array { return ['occurred_at' => 'datetime', 'next_follow_up_at' => 'datetime', 'metadata' => 'array']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
