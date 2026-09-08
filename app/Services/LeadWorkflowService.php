<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\LeadWorkflowRule;
use Illuminate\Support\Facades\DB;

class LeadWorkflowService
{
    public function run(): int
    {
        $count = 0;
        foreach (LeadWorkflowRule::query()->where('is_active', true)->orderBy('sort_order')->get() as $rule) {
            $leads = $this->matchingLeads($rule);
            foreach ($leads as $lead) {
                $runKey = $rule->code.':'.now()->format('Y-m-d');
                $created = DB::table('lead_workflow_runs')->insertOrIgnore(['lead_workflow_rule_id' => $rule->id, 'lead_id' => $lead->id, 'run_key' => $runKey, 'status' => 'completed', 'result' => json_encode([]), 'ran_at' => now(), 'created_at' => now(), 'updated_at' => now()]);
                if (! $created) continue;
                $action = $rule->actions['create_follow_up'] ?? null;
                if (is_array($action) && ! LeadFollowUp::query()->where('lead_id', $lead->id)->where('status', 'pending')->where('due_at', '<=', now())->exists()) {
                    LeadFollowUp::create(['lead_id' => $lead->id, 'assigned_to' => $lead->assigned_to, 'channel' => $action['channel'] ?? null, 'status' => 'pending', 'due_at' => now(), 'note' => $action['note'] ?? null]);
                    $lead->update(['next_follow_up_at' => now()]);
                }
                $count++;
            }
        }
        return $count;
    }

    private function matchingLeads(LeadWorkflowRule $rule)
    {
        $conditions = $rule->conditions ?? [];
        return match ($rule->trigger_type) {
            'new_lead_uncontacted' => Lead::query()->where('status', 'new')->whereNull('last_contacted_at')->where('created_at', '<=', now()->subMinutes((int) ($conditions['age_minutes'] ?? 120)))->get(),
            'inactive_lead' => Lead::query()->whereNotIn('status', ['won', 'lost', 'spam'])->where(fn ($q) => $q->where('last_contacted_at', '<=', now()->subDays((int) ($conditions['inactive_days'] ?? 7)))->orWhere(fn ($q) => $q->whereNull('last_contacted_at')->where('created_at', '<=', now()->subDays((int) ($conditions['inactive_days'] ?? 7)))))->get(),
            default => collect(),
        };
    }
}
