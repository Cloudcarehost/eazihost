<?php

namespace App\Console\Commands;

use App\Models\Lead;
use App\Services\LeadScoringService;
use App\Services\LeadWorkflowService;
use Illuminate\Console\Command;

class RunLeadWorkflows extends Command
{
    protected $signature = 'leads:run-workflows {--refresh-scores : Recalculate all lead scores before workflows run}';
    protected $description = 'Run CRM workflow rules and optionally refresh lead scores';

    public function handle(LeadWorkflowService $workflows, LeadScoringService $scoring): int
    {
        $scored = 0;
        if ($this->option('refresh-scores')) {
            Lead::query()->select('id')->orderBy('id')->eachById(function (Lead $lead) use ($scoring, &$scored): void { $scoring->refresh($lead); $scored++; });
        }
        $runs = $workflows->run();
        $this->info("Refreshed {$scored} lead scores and ran {$runs} workflow actions.");
        return self::SUCCESS;
    }
}
