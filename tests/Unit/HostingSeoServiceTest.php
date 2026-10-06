<?php

use App\Services\HostingSeoService;
use Illuminate\Http\Request;

uses(Tests\TestCase::class);

function hostingSeoPlans(string $currency = 'INR', float $price = 1200): array
{
    return [
        'plans' => collect([[
            'id' => 7, 'slug' => 'starter', 'name' => 'Starter "Plus"',
            'product_url' => 'https://clients.cloudcarehost.com/cart.php?a=add&pid=7',
            'currency' => ['code' => $currency],
            'prices' => ['monthly' => 150, 'annually' => $price, 'biennially' => null],
        ]]),
        'billing_cycles' => collect([
            (object) ['code' => 'monthly', 'name' => '1 Month', 'months' => 1],
            (object) ['code' => 'annually', 'name' => '12 Months', 'months' => 12],
        ]),
    ];
}

function hostingSeoHtml(): string
{
    return <<<'HTML'
<!DOCTYPE html><html><head><title>Hosting &amp; Servers</title>
<meta name="description" content="Fast &amp; secure hosting">
<link rel="canonical" href="http://localhost/old?currency=USD">
<meta property="og:title" content="Old title"></head><body>
<img id="hero" src="/site-media/site-media/shared-hosting/hero/test.webp">
<div><button class="sh-faq-toggle"><span>Can I upgrade?</span><i></i></button>
<div class="sh-faq-content hidden">Yes, <strong>contact support</strong> &amp; upgrade.</div></div>
<div><button class="wcm-faq-btn">Is checkout supported?</button><div class="wcm-faq-content">Yes, secure checkout is supported.</div></div>
<div class="nj-faq"><details><summary>Does Node.js work?</summary><p>Yes, Node.js is supported.</p></details></div>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"cloudcarehost","contactPoint":{"@type":"ContactPoint","telephone":"+91 8788217891"}}</script>
<script type="application/ld+json">{"@type":"FAQPage","mainEntity":[]}</script>
</body></html>
HTML;
}

function hostingSeoGraph(string $html): array
{
    preg_match('~<script id="hosting-schema" type="application/ld\+json">(.*?)</script>~s', $html, $match);
    return json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
}

it('generates one connected schema graph for every hosting page', function (string $slug) {
    $html = (new HostingSeoService())->render(hostingSeoHtml(), $slug, hostingSeoPlans(),
        Request::create('https://cloudcarehost.com/'.$slug.'?currency=INR'));
    $graph = hostingSeoGraph($html);
    $types = array_column($graph, '@type');

    expect(substr_count($html, 'type="application/ld+json"'))->toBe(1)
        ->and($types)->toBe(['Organization', 'WebSite', 'CollectionPage', 'BreadcrumbList', 'Service', 'FAQPage'])
        ->and($graph[2]['url'])->toBe('https://www.cloudcarehost.com/'.$slug)
        ->and($graph[2]['name'])->toBe('Hosting & Servers')
        ->and($graph[2]['description'])->toBe('Fast & secure hosting')
        ->and($graph[0]['contactPoint']['telephone'])->toBe('+91 8788217891')
        ->and($graph[5]['mainEntity'][0]['acceptedAnswer']['text'])->toBe('Yes, contact support & upgrade.')
        ->and($graph[5]['mainEntity'][1]['name'])->toBe('Is checkout supported?')
        ->and($graph[5]['mainEntity'][2]['name'])->toBe('Does Node.js work?')
        ->and($html)->not->toContain('http://localhost/old')
        ->and(substr_count($html, 'property="og:title"'))->toBe(1);
})->with(['shared-hosting', 'wordpress-hosting', 'woocommerce-hosting', 'vps-hosting',
    'dedicated-server', 'nodejs-hosting', 'reseller-hosting', 'ssl']);

it('uses actual period totals and the current currency and checkout URL', function () {
    $service = new HostingSeoService();
    $catalog = $service->catalog('shared-hosting', hostingSeoPlans(), 'https://cloudcarehost.com/shared-hosting');
    $offers = $catalog['itemListElement'][0]['itemListElement'];
    expect($offers)->toHaveCount(2)
        ->and($offers[1]['price'])->toBe(1200.0)
        ->and($offers[1]['priceCurrency'])->toBe('INR')
        ->and($offers[1]['priceSpecification']['billingDuration'])->toBe('P12M')
        ->and($offers[1]['url'])->toContain('pid=7');

    $usd = $service->catalog('shared-hosting', hostingSeoPlans('USD', 14), 'https://cloudcarehost.com/shared-hosting');
    expect($usd['itemListElement'][0]['itemListElement'][1]['price'])->toBe(14.0)
        ->and($usd['itemListElement'][0]['itemListElement'][1]['priceCurrency'])->toBe('USD');
});

it('omits offers with missing or invalid prices and currencies', function () {
    $service = new HostingSeoService();
    $data = hostingSeoPlans('invalid');
    expect($service->catalog('shared-hosting', $data, 'https://cloudcarehost.com/shared-hosting')['itemListElement'])->toBe([]);
    $data = hostingSeoPlans('INR', -100);
    expect($service->catalog('shared-hosting', $data, 'https://cloudcarehost.com/shared-hosting')['itemListElement'][0]['itemListElement'])->toHaveCount(1);
});

it('keeps staging URLs isolated and normalizes live www canonicals', function () {
    $service = new HostingSeoService();
    expect($service->pageUrl(Request::create('https://staging.cloudcarehost.com/vps-hosting'), 'vps-hosting'))
        ->toBe('https://staging.cloudcarehost.com/vps-hosting')
        ->and($service->pageUrl(Request::create('http://www.cloudcarehost.com/vps-hosting?x=1'), 'vps-hosting'))
        ->toBe('https://www.cloudcarehost.com/vps-hosting');
});

it('encodes unsafe text safely and omits FAQ and offers when content is absent', function () {
    $data = hostingSeoPlans();
    $data['plans'] = collect();
    $html = '<html><head><title>Hosting</title><meta name="description" content="&lt;/script&gt;&lt;script&gt;bad&lt;/script&gt;"></head><body></body></html>';
    $html = (new HostingSeoService())->render($html, 'shared-hosting', $data,
        Request::create('https://cloudcarehost.com/shared-hosting'));
    $graph = hostingSeoGraph($html);
    expect($graph)->toHaveCount(5)
        ->and($graph[4])->not->toHaveKey('hasOfferCatalog')
        ->and($html)->not->toContain('</script><script>bad');
});
