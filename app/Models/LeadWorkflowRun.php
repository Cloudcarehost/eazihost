<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadWorkflowRun extends Model
{
    protected $fillable = ['lead_workflow_rule_id', 'lead_id', 'run_key', 'status', 'result', 'ran_at'];
    protected function casts(): array { return ['result' => 'array', 'ran_at' => 'datetime']; }
    public function rule(): BelongsTo { return $this->belongsTo(LeadWorkflowRule::class, 'lead_workflow_rule_id'); }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
}
