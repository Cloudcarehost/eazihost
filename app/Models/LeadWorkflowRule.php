<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadWorkflowRule extends Model
{
    protected $fillable = ['code', 'name', 'trigger_type', 'conditions', 'actions', 'is_active', 'sort_order'];
    protected function casts(): array { return ['conditions' => 'array', 'actions' => 'array', 'is_active' => 'boolean', 'sort_order' => 'integer']; }
    public function runs(): HasMany { return $this->hasMany(LeadWorkflowRun::class); }
}
