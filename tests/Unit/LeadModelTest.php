<?php

use App\Models\Lead;

it('normalizes lead email addresses and phone numbers for duplicate lookup', function () {
    expect(Lead::normalizeEmail('  Sales@Example.COM '))->toBe('sales@example.com')
        ->and(Lead::normalizeEmail(null))->toBeNull()
        ->and(Lead::normalizePhone('+91 (987) 654-3210'))->toBe('919876543210')
        ->and(Lead::normalizePhone(null))->toBeNull();
});

it('exposes the supported CRM pipeline statuses', function () {
    expect(Lead::STATUSES)->toContain('new', 'proposal_sent', 'negotiation', 'won', 'lost')
        ->and(Lead::PRIORITIES)->toBe(['hot', 'warm', 'cold']);
});

it('builds safe one-click contact links from validated lead details', function () {
    $lead = new Lead([
        'phone' => '+91 98765 43210',
        'email' => 'lead@example.com',
        'linkedin_url' => 'https://linkedin.com/in/example',
    ]);

    expect($lead->contact_links)->toMatchArray([
        'call' => 'tel:+919876543210',
        'email' => 'mailto:lead@example.com',
        'whatsapp' => 'https://wa.me/919876543210',
        'linkedin' => 'https://linkedin.com/in/example',
    ]);
});
