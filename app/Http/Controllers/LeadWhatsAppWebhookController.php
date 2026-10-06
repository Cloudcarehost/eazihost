<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\LeadMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LeadWhatsAppWebhookController extends Controller
{
    public function verify(Request $request)
    {
        abort_unless($request->query('hub_mode') === 'subscribe' && hash_equals((string) config('lead-integrations.whatsapp.verify_token'), (string) $request->query('hub_verify_token')), 403);
        return response((string) $request->query('hub_challenge'), 200);
    }

    public function receive(Request $request)
    {
        $secret = (string) config('lead-integrations.whatsapp.app_secret');
        $signature = (string) $request->header('X-Hub-Signature-256');
        abort_unless($secret !== '' && hash_equals('sha256='.hash_hmac('sha256', $request->getContent(), $secret), $signature), 403);
        foreach ($request->input('entry', []) as $entry) foreach ($entry['changes'] ?? [] as $change) {
            $value = $change['value'] ?? [];
            foreach ($value['statuses'] ?? [] as $status) $this->status($status);
            foreach ($value['messages'] ?? [] as $message) $this->incoming($message);
        }
        return response()->json(['ok' => true]);
    }

    private function status(array $status): void
    {
        $message = LeadMessage::query()->where('provider', 'whatsapp_cloud')->where('provider_message_id', $status['id'] ?? null)->first();
        if (! $message) return;
        $updates = match ($status['status'] ?? null) { 'delivered' => ['delivered_at' => now()], 'read' => ['read_at' => now()], 'failed' => ['status' => 'failed', 'failed_at' => now(), 'failure_reason' => data_get($status, 'errors.0.title')], default => [] };
        if ($updates) $message->update($updates);
    }

    private function incoming(array $message): void
    {
        $phone = Lead::normalizePhone($message['from'] ?? null);
        $lead = $phone ? Lead::query()->where(fn ($q) => $q->where('phone_normalized', $phone)->orWhere('whatsapp_number', $phone))->first() : null;
        if (! $lead) { Log::info('Ignored WhatsApp inbound message without a matching lead.', ['from' => $phone]); return; }
        $body = data_get($message, 'text.body', '[Non-text WhatsApp message]');
        LeadActivity::create(['lead_id' => $lead->id, 'activity_type' => 'whatsapp', 'channel' => 'whatsapp', 'body' => $body, 'outcome' => 'received', 'occurred_at' => now(), 'metadata' => ['provider_message_id' => $message['id'] ?? null, 'direction' => 'inbound']]);
        $lead->update(['last_contacted_at' => now()]);
    }
}
