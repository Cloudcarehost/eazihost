<?php

namespace App\Services;

use App\Mail\LeadOutboundMessage;
use App\Models\LeadMessage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class LeadChannelService
{
    /** @return array{provider: string, provider_message_id: ?string, metadata: array<string, mixed>} */
    public function send(LeadMessage $message): array
    {
        return match ($message->channel) {
            'email' => $this->email($message), 'whatsapp' => $this->whatsapp($message), 'sms' => $this->sms($message),
            default => throw new RuntimeException('Unsupported lead message channel.'),
        };
    }

    private function email(LeadMessage $message): array
    {
        Mail::to($message->recipient)->send(new LeadOutboundMessage($message));
        return ['provider' => config('mail.default', 'mail'), 'provider_message_id' => null, 'metadata' => []];
    }

    private function whatsapp(LeadMessage $message): array
    {
        $settings = config('lead-integrations.whatsapp');
        if (! ($settings['enabled'] ?? false) || ! $settings['phone_number_id'] || ! $settings['access_token']) throw new RuntimeException('WhatsApp Cloud API is not configured.');
        $metadata = $message->metadata ?? []; $template = $metadata['whatsapp_template'] ?? null;
        if ($template) {
            $payload = ['messaging_product' => 'whatsapp', 'to' => $message->recipient, 'type' => 'template', 'template' => ['name' => $template, 'language' => ['code' => $metadata['whatsapp_language'] ?? 'en_US']]];
        } else {
            if (! ($settings['allow_freeform_text'] ?? false)) throw new RuntimeException('Use an approved WhatsApp template or enable free-form WhatsApp messages for the active customer-service window.');
            $payload = ['messaging_product' => 'whatsapp', 'to' => $message->recipient, 'type' => 'text', 'text' => ['preview_url' => false, 'body' => $message->body]];
        }
        $response = Http::withToken($settings['access_token'])->acceptJson()->connectTimeout(3)->timeout(10)->post('https://graph.facebook.com/'.$settings['api_version'].'/'.$settings['phone_number_id'].'/messages', $payload);
        if (! $response->successful()) throw new RuntimeException('WhatsApp delivery failed: '.$response->body());
        return ['provider' => 'whatsapp_cloud', 'provider_message_id' => $response->json('messages.0.id'), 'metadata' => ['whatsapp_template' => $template]];
    }

    private function sms(LeadMessage $message): array
    {
        $settings = config('lead-integrations.sms');
        if (! ($settings['enabled'] ?? false) || ($settings['provider'] ?? '') !== 'twilio' || ! $settings['twilio_sid'] || ! $settings['twilio_token'] || ! $settings['twilio_from']) throw new RuntimeException('Twilio SMS is not configured.');
        try {
            $response = Http::asForm()->withBasicAuth($settings['twilio_sid'], $settings['twilio_token'])->connectTimeout(3)->timeout(10)->post('https://api.twilio.com/2010-04-01/Accounts/'.$settings['twilio_sid'].'/Messages.json', ['To' => $message->recipient, 'From' => $settings['twilio_from'], 'Body' => $message->body]);
        } catch (ConnectionException $exception) { throw new RuntimeException('SMS provider connection failed.', previous: $exception); }
        if (! $response->successful()) throw new RuntimeException('SMS delivery failed: '.$response->body());
        return ['provider' => 'twilio', 'provider_message_id' => $response->json('sid'), 'metadata' => []];
    }
}
