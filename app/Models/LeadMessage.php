<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadMessage extends Model
{
    protected $fillable = ['lead_id', 'created_by', 'channel', 'provider', 'direction', 'recipient', 'subject', 'body', 'status', 'provider_message_id', 'scheduled_at', 'sent_at', 'delivered_at', 'read_at', 'failed_at', 'failure_reason', 'metadata'];
    protected function casts(): array { return ['scheduled_at' => 'datetime', 'sent_at' => 'datetime', 'delivered_at' => 'datetime', 'read_at' => 'datetime', 'failed_at' => 'datetime', 'metadata' => 'array']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
