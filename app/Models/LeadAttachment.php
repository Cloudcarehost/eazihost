<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadAttachment extends Model
{
    protected $fillable = ['lead_id', 'lead_activity_id', 'uploaded_by', 'disk', 'path', 'original_name', 'mime_type', 'size'];
    protected function casts(): array { return ['size' => 'integer']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function activity(): BelongsTo { return $this->belongsTo(LeadActivity::class, 'lead_activity_id'); }
    public function uploader(): BelongsTo { return $this->belongsTo(User::class, 'uploaded_by'); }
}
