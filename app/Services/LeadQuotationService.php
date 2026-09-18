<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadQuotation;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LeadQuotationService
{
    public function __construct(private readonly LeadMessageService $messages) {}

    /** @param array<string, mixed> $data */
    public function create(Lead $lead, array $data, User $user): LeadQuotation
    {
        return DB::transaction(function () use ($lead, $data, $user): LeadQuotation {
            $quote = $lead->quotations()->create($this->attributes($data) + [
                'quote_number' => $this->nextNumber(), 'public_token' => Str::random(64), 'status' => 'draft', 'created_by' => $user->id, 'updated_by' => $user->id,
            ]);
            $this->replaceItems($quote, $data['items']);
            $this->recalculate($quote);
            $this->event($quote, $user, 'created');
            return $quote->fresh(['items', 'events']);
        });
    }

    /** @param array<string, mixed> $data */
    public function update(LeadQuotation $quote, array $data, User $user): LeadQuotation
    {
        if (! in_array($quote->status, ['draft', 'sent'], true)) throw ValidationException::withMessages(['quotation' => 'Only draft or sent quotations can be edited.']);
        return DB::transaction(function () use ($quote, $data, $user): LeadQuotation {
            $quote->update($this->attributes($data) + ['updated_by' => $user->id]);
            if (array_key_exists('items', $data)) $this->replaceItems($quote, $data['items']);
            $this->recalculate($quote);
            $this->event($quote, $user, 'updated');
            return $quote->fresh(['items', 'events']);
        });
    }

    public function send(LeadQuotation $quote, User $user): LeadQuotation
    {
        if (! in_array($quote->status, ['draft', 'sent'], true)) throw ValidationException::withMessages(['quotation' => 'This quotation cannot be sent in its current status.']);
        $url = url('/quotes/'.$quote->public_token);
        $body = '<p>Hello '.e($quote->lead->name).',</p><p>Your quotation <strong>'.e($quote->quote_number).'</strong> is ready.</p><p><a href="'.e($url).'">View your quotation</a></p>';
        $this->messages->queue($quote->lead, $user, ['channel' => 'email', 'subject' => 'Your CloudCareHost quotation '.$quote->quote_number, 'body' => $body]);
        $quote->update(['status' => 'sent', 'issued_at' => $quote->issued_at ?? now(), 'sent_at' => now(), 'updated_by' => $user->id]);
        $this->event($quote, $user, 'sent', 'Quotation email queued.', ['url' => $url]);
        return $quote->fresh();
    }

    public function markViewed(LeadQuotation $quote): void
    {
        if (! $quote->viewed_at) {
            $quote->update(['viewed_at' => now(), 'status' => $quote->status === 'sent' ? 'viewed' : $quote->status]);
            $quote->events()->create(['event_type' => 'viewed', 'occurred_at' => now()]);
        }
    }

    /** @param array<string, mixed> $data */
    private function attributes(array $data): array { return Arr::only($data, ['currency_code', 'discount_amount', 'tax_amount', 'valid_until', 'terms', 'notes', 'metadata']); }

    /** @param array<int, array<string, mixed>> $items */
    private function replaceItems(LeadQuotation $quote, array $items): void
    {
        $quote->items()->delete();
        foreach (array_values($items) as $order => $item) {
            $quantity = max(1, (int) ($item['quantity'] ?? 1)); $unit = round((float) $item['unit_price'], 2);
            $quote->items()->create(Arr::only($item, ['plan_id', 'item_type', 'name', 'description', 'billing_cycle_months', 'metadata']) + ['quantity' => $quantity, 'unit_price' => $unit, 'line_total' => round($quantity * $unit, 2), 'sort_order' => $order]);
        }
    }

    private function recalculate(LeadQuotation $quote): void
    {
        $subtotal = (float) $quote->items()->sum('line_total');
        $discount = max(0, (float) $quote->discount_amount); $tax = max(0, (float) $quote->tax_amount);
        $quote->update(['subtotal' => $subtotal, 'total' => max(0, $subtotal - $discount + $tax)]);
    }

    private function event(LeadQuotation $quote, ?User $user, string $type, ?string $note = null, ?array $metadata = null): void
    {
        $quote->events()->create(['created_by' => $user?->id, 'event_type' => $type, 'note' => $note, 'metadata' => $metadata, 'occurred_at' => now()]);
    }

    private function nextNumber(): string
    {
        do { $number = 'Q-'.now()->format('Ym').'-'.strtoupper(Str::random(6)); } while (LeadQuotation::query()->where('quote_number', $number)->exists());
        return $number;
    }
}
