<?php

namespace App\Jobs;

use App\Models\LeadActivity;
use App\Models\LeadMessage;
use App\Services\LeadChannelService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendLeadMessage implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 30;
    public array $backoff = [60, 300, 900];

    public function __construct(public readonly int $messageId)
    {
        $this->onQueue('lead-messages');
    }

    public function handle(LeadChannelService $channels): void
    {
        $claimed = LeadMessage::query()->whereKey($this->messageId)
            ->whereIn('status', ['queued', 'scheduled'])
            ->where(fn ($query) => $query->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now()))
            ->update(['status' => 'sending']);
        if (! $claimed) return;

        $message = LeadMessage::query()->with('lead')->findOrFail($this->messageId);
        $delivery = $channels->send($message);
        $message->update(['status' => 'sent', 'provider' => $delivery['provider'], 'provider_message_id' => $delivery['provider_message_id'], 'sent_at' => now(), 'failed_at' => null, 'failure_reason' => null, 'metadata' => array_merge($message->metadata ?? [], $delivery['metadata'])]);
        $message->lead->update(['last_contacted_at' => now()]);
        LeadActivity::query()->firstOrCreate(
            ['lead_id' => $message->lead_id, 'activity_type' => $message->channel, 'metadata->lead_message_id' => $message->id],
            ['created_by' => $message->created_by, 'channel' => $message->channel, 'subject' => $message->subject, 'body' => $message->body, 'outcome' => 'sent', 'occurred_at' => now(), 'metadata' => ['lead_message_id' => $message->id]]
        );
    }

    public function failed(?\Throwable $exception): void
    {
        LeadMessage::query()->whereKey($this->messageId)->update([
            'status' => 'failed', 'failed_at' => now(), 'failure_reason' => str($exception?->getMessage() ?? 'Unknown delivery failure')->limit(2000),
        ]);
    }
}
