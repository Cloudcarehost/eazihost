<?php

namespace App\Console\Commands;

use App\Jobs\SendLeadMessage;
use App\Jobs\SendLeadFollowUpReminder;
use App\Models\LeadFollowUp;
use App\Models\LeadMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessLeadMessages extends Command
{
    protected $signature = 'leads:process-communications';
    protected $description = 'Queue due lead emails and follow-up reminders';

    public function handle(): int
    {
        $messages = LeadMessage::query()->where('status', 'scheduled')->where('scheduled_at', '<=', now())->pluck('id');
        foreach ($messages as $id) {
            LeadMessage::query()->whereKey($id)->where('status', 'scheduled')->update(['status' => 'queued']);
            SendLeadMessage::dispatch($id);
        }

        $followUps = DB::transaction(function () {
            $due = LeadFollowUp::query()->where('status', 'pending')->whereNull('reminded_at')->where('due_at', '<=', now())->lockForUpdate()->get();
            foreach ($due as $followUp) $followUp->update(['reminded_at' => now()]);
            return $due->pluck('id');
        });
        foreach ($followUps as $id) SendLeadFollowUpReminder::dispatch($id);
        $this->info("Queued {$messages->count()} emails and {$followUps->count()} follow-up reminders.");
        return self::SUCCESS;
    }
}
