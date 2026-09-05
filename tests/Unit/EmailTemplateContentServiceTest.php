<?php

use App\Services\EmailTemplateContentService;
use Database\Seeders\EmailTemplateSeeder;

it('preserves email formatting and unicode while removing unsafe html', function () {
    $content = (new EmailTemplateContentService())->sanitize(
        '<h3>Hosting 🚀</h3><p>Hello {{client_name}}</p>'
        .'<a href="mailto:sales@cloudcarehost.com">Email us</a>'
        .'<script>alert(1)</script><a href="javascript:alert(1)">Unsafe</a>'
    );

    expect($content)
        ->toContain('Hosting 🚀')
        ->toContain('{{client_name}}')
        ->toContain('mailto:sales&#64;cloudcarehost.com')
        ->not->toContain('<script')
        ->not->toContain('javascript:');
});

it('creates readable plain text for copying into an email client', function () {
    $text = (new EmailTemplateContentService())->toPlainText(
        '<h3>Plans</h3><ul><li>Shared Hosting</li><li>VPS Hosting</li></ul><p>Thank you.</p>'
    );

    expect($text)
        ->toContain('Plans')
        ->toContain('• Shared Hosting')
        ->toContain('• VPS Hosting')
        ->toContain('Thank you.');
});

it('ships all approved templates and converts catalogue prices and shared contact details', function () {
    $source = file_get_contents(__DIR__.'/../../database/seeders/data/email-templates-source.txt');

    preg_match_all('/^TEMPLATE\s+\d+\s+—/mu', $source, $templates);

    $seeder = new EmailTemplateSeeder();
    $prepareBody = new ReflectionMethod($seeder, 'prepareBody');
    $body = $prepareBody->invoke(
        $seeder,
        "Shared Starter — \$4.54/month\n\nEstimated Price\nMonthly: [PRICE]\nQuarterly: [PRICE]\nAnnually: [PRICE]\n\n📞 CONTACT & SUPPORT\n📧 Sales:\nsales@cloudcarehost.com\n━━━━━━━━━━"
    );

    expect($templates[0])->toHaveCount(25)
        ->and($body)->toContain('{{plan_price:shared-starter}}')
        ->and($body)->toContain('{{contact_footer}}')
        ->and($body)->not->toContain('$4.54/month')
        ->and($body)->not->toContain('Estimated Price')
        ->and($body)->not->toContain('Quarterly:')
        ->and($body)->not->toContain('sales@cloudcarehost.com');
});
