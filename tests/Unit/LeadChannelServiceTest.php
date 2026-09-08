<?php

use App\Models\LeadMessage;
use App\Services\LeadChannelService;

uses(Tests\TestCase::class);

it('does not attempt WhatsApp delivery until the provider is configured', function () {
    config(['lead-integrations.whatsapp.enabled' => false]);
    $message = new LeadMessage(['channel' => 'whatsapp', 'recipient' => '919876543210', 'body' => 'Hello']);

    expect(fn () => app(LeadChannelService::class)->send($message))
        ->toThrow(RuntimeException::class, 'WhatsApp Cloud API is not configured');
});

it('does not attempt SMS delivery until the provider is configured', function () {
    config(['lead-integrations.sms.enabled' => false]);
    $message = new LeadMessage(['channel' => 'sms', 'recipient' => '919876543210', 'body' => 'Hello']);

    expect(fn () => app(LeadChannelService::class)->send($message))
        ->toThrow(RuntimeException::class, 'Twilio SMS is not configured');
});
