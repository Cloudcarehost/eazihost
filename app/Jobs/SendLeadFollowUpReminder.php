<?php

namespace App\Jobs;

use App\Mail\LeadFollowUpReminder;
use App\Models\LeadFollowUp;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendLeadFollowUpReminder implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 30;
    public array $backoff = [60, 300, 900];

    public function __construct(public readonly int $followUpId) { $this->onQueue('lead-messages'); }

    public function handle(): void
    {
        $followUp = LeadFollowUp::query()->with(['lead', 'owner'])->findOrFail($this->followUpId);
        $recipient = $followUp->owner?->email ?: $followUp->lead->owner?->email;
        if ($followUp->status !== 'pending' || ! $recipient) return;
        Mail::to($recipient)->send(new LeadFollowUpReminder($followUp));
    }
}
