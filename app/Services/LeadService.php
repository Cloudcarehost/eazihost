<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadFollowUp;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LeadService
{
    public function __construct(private readonly LeadScoringService $scoring) {}

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes, User $user): Lead
    {
        return DB::transaction(function () use ($attributes, $user): Lead {
            $leadAttributes = $this->leadAttributes($attributes);
            $leadAttributes['assigned_to'] ??= $user->id;
            $lead = Lead::create($leadAttributes);
            $this->replaceInterests($lead, $attributes['interests'] ?? []);
            if ($lead->status === 'won') $lead->update(['converted_at' => now()]);
            if ($lead->status === 'lost') $lead->update(['lost_at' => now()]);
            $lead->statusHistories()->create(['changed_by' => $user->id, 'to_status' => $lead->status, 'reason' => $lead->lost_reason, 'changed_at' => now(), 'note' => 'Lead created.']);

            if (trim((string) ($attributes['initial_note'] ?? '')) !== '') {
                $this->activity($lead, $user, ['activity_type' => 'note', 'body' => $attributes['initial_note'], 'occurred_at' => now()]);
            }
            if ($lead->next_follow_up_at) {
                $this->scheduleFollowUp($lead, $user, ['due_at' => $lead->next_follow_up_at, 'assigned_to' => $lead->assigned_to, 'note' => 'Initial follow-up']);
            }
            $this->scoring->refresh($lead);
            return $lead->fresh(['owner', 'interests']);
        });
    }

    /** @param array<string, mixed> $attributes */
    public function update(Lead $lead, array $attributes, User $user): Lead
    {
        return DB::transaction(function () use ($lead, $attributes, $user): Lead {
            $fromStatus = $lead->status;
            $lead->update($this->leadAttributes($attributes));
            if (array_key_exists('interests', $attributes)) $this->replaceInterests($lead, $attributes['interests'] ?? []);
            if ($lead->status !== $fromStatus) $this->recordStatusChange($lead, $user, $fromStatus, $lead->status, $attributes['lost_reason'] ?? null, $attributes['lost_notes'] ?? null);
            $this->scoring->refresh($lead);
            return $lead->fresh(['owner', 'interests']);
        });
    }

    /** @param array<string, mixed> $attributes */
    public function activity(Lead $lead, User $user, array $attributes): LeadActivity
    {
        $activity = $lead->activities()->create([
            'created_by' => $user->id, 'activity_type' => $attributes['activity_type'], 'channel' => $attributes['channel'] ?? null,
            'subject' => $attributes['subject'] ?? null, 'body' => $attributes['body'] ?? null, 'outcome' => $attributes['outcome'] ?? null,
            'occurred_at' => $attributes['occurred_at'] ?? now(), 'next_follow_up_at' => $attributes['next_follow_up_at'] ?? null,
            'metadata' => $attributes['metadata'] ?? null,
        ]);
        if (in_array($activity->activity_type, ['call', 'email', 'whatsapp', 'meeting', 'linkedin'], true)) $lead->update(['last_contacted_at' => $activity->occurred_at]);
        if ($activity->next_follow_up_at) $lead->update(['next_follow_up_at' => $activity->next_follow_up_at]);
        return $activity;
    }

    /** @param array<string, mixed> $attributes */
    public function scheduleFollowUp(Lead $lead, User $user, array $attributes): LeadFollowUp
    {
        $followUp = $lead->followUps()->create([
            'assigned_to' => $attributes['assigned_to'] ?? $lead->assigned_to ?? $user->id, 'channel' => $attributes['channel'] ?? null,
            'status' => 'pending', 'due_at' => $attributes['due_at'], 'note' => $attributes['note'] ?? null, 'outcome' => $attributes['outcome'] ?? null,
        ]);
        $lead->update(['next_follow_up_at' => $followUp->due_at]);
        return $followUp;
    }

    public function completeFollowUp(LeadFollowUp $followUp, User $user, ?string $outcome, ?string $note): LeadFollowUp
    {
        return DB::transaction(function () use ($followUp, $user, $outcome, $note): LeadFollowUp {
            if ($followUp->status !== 'pending') throw ValidationException::withMessages(['follow_up' => 'Only a pending follow-up can be completed.']);
            $followUp->update(['status' => 'completed', 'completed_by' => $user->id, 'completed_at' => now(), 'outcome' => $outcome, 'note' => $note ?? $followUp->note]);
            $lead = $followUp->lead;
            $lead->update(['last_followed_up_at' => now(), 'last_contacted_at' => now()]);
            $this->activity($lead, $user, ['activity_type' => 'call', 'channel' => $followUp->channel, 'body' => $note, 'outcome' => $outcome, 'occurred_at' => now()]);
            $this->refreshNextFollowUp($lead);
            return $followUp->fresh();
        });
    }

    public function cancelFollowUp(LeadFollowUp $followUp, User $user, ?string $note): LeadFollowUp
    {
        if ($followUp->status !== 'pending') throw ValidationException::withMessages(['follow_up' => 'Only a pending follow-up can be cancelled.']);
        $followUp->update(['status' => 'cancelled', 'note' => $note ?? $followUp->note]);
        $this->activity($followUp->lead, $user, ['activity_type' => 'note', 'body' => 'Follow-up cancelled'.($note ? ': '.$note : ''), 'occurred_at' => now()]);
        $this->refreshNextFollowUp($followUp->lead);
        return $followUp->fresh();
    }

    private function refreshNextFollowUp(Lead $lead): void
    {
        $next = $lead->followUps()->where('status', 'pending')->orderBy('due_at')->value('due_at');
        $lead->update(['next_follow_up_at' => $next]);
    }

    /** @param array<int, array<string, mixed>> $interests */
    private function replaceInterests(Lead $lead, array $interests): void
    {
        $lead->interests()->delete();
        foreach (array_values($interests) as $order => $interest) {
            $lead->interests()->create(Arr::only($interest, ['service_type', 'plan_id', 'service_name', 'domain_name', 'billing_cycle_months', 'quantity', 'estimated_value', 'currency_code', 'requirements']) + ['sort_order' => $order]);
        }
    }

    /** @param array<string, mixed> $attributes */
    private function leadAttributes(array $attributes): array
    {
        return Arr::only($attributes, (new Lead)->getFillable());
    }

    private function recordStatusChange(Lead $lead, User $user, string $from, string $to, ?string $reason, ?string $note): void
    {
        $updates = match ($to) {
            'won' => ['converted_at' => now(), 'lost_at' => null, 'lost_reason' => null, 'lost_notes' => null],
            'lost' => ['lost_at' => now(), 'converted_at' => null, 'lost_reason' => $reason, 'lost_notes' => $note],
            default => [],
        };
        if ($updates !== []) $lead->update($updates);
        $lead->statusHistories()->create(['changed_by' => $user->id, 'from_status' => $from, 'to_status' => $to, 'reason' => $reason, 'note' => $note, 'changed_at' => now()]);
        $this->activity($lead, $user, ['activity_type' => 'status_change', 'subject' => "Status: {$from} → {$to}", 'body' => $note, 'outcome' => $reason, 'occurred_at' => now()]);
    }
}
