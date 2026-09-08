<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadFollowUp extends Model
{
    protected $fillable = ['lead_id', 'assigned_to', 'completed_by', 'channel', 'status', 'due_at', 'completed_at', 'reminded_at', 'note', 'outcome'];
    protected function casts(): array { return ['due_at' => 'datetime', 'completed_at' => 'datetime', 'reminded_at' => 'datetime']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function completedBy(): BelongsTo { return $this->belongsTo(User::class, 'completed_by'); }
}
