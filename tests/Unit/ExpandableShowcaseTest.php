<?php

use Illuminate\Http\Request;

uses(Tests\TestCase::class);

it('renders the homepage hosting solutions as crawlable expanding cards without hiding content', function () {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/'));
    $html = view('user.home', [
        'data' => collect(),
        'billingCycles' => collect(),
        'heroImage' => null,
    ])->render();

    expect($html)
        ->toContain('cch-expand-stack', 'data-expand-row', 'cch-expand-card is-active')
        ->toContain('Shared Hosting', 'WordPress Hosting', 'Cloud Hosting', 'VPS Hosting', 'Reseller Hosting', 'Dedicated Servers', 'Domain Registration')
        ->toContain('An affordable starting point for personal websites, blogs, portfolios, and small business websites that need reliable everyday hosting.')
        ->toContain('Find and register the right domain name for your brand, website, or project and establish a memorable identity online.');

    preg_match_all('~<a\b[^>]*class="[^"]*\bcch-expand-card\b[^"]*"[^>]*>.*?</a>~s', $html, $cards);
    expect($cards[0])->toHaveCount(7);
    foreach ($cards[0] as $card) {
        expect($card)->not->toMatch('~class="[^"]*\bhidden\b[^"]*"~');
        expect($card)->not->toContain('display:none', 'display: none');
    }
});

it('renders the VPS why-choose section as crawlable 5-card expanding showcase without hidden descriptions', function () {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/vps-hosting'));
    $html = view('hosting.vps', [
        'data' => collect(),
        'billingCycles' => collect(),
        'defaultBillingCycle' => 'monthly',
        'heroImage' => null,
        'blogs' => collect(),
        'collectionSlug' => 'vps-hosting',
    ])->render();

    expect($html)
        ->toContain('cch-expand-row cch-expand-row--5', 'data-expand-row', 'cch-expand-card is-active')
        ->toContain('why-choose-cloudcarehost-vps.webp')
        ->toContain('Dedicated CPU &amp; RAM', 'High-Speed NVMe SSD', 'Enterprise Security &amp; DDoS', 'Instant Deployment', 'Full Root Access')
        ->toContain('Your VPS is allocated dedicated processing power and memory, ensuring consistent performance without competing for resources with other users.')
        ->toContain('Manage your VPS on your terms. Install preferred software, configure services, and completely customize the server environment.');

    preg_match_all('~<article\b[^>]*class="[^"]*\bcch-expand-card\b[^"]*"[^>]*>.*?</article>~s', $html, $cards);
    expect($cards[0])->toHaveCount(5);
    foreach ($cards[0] as $card) {
        expect($card)->not->toMatch('~class="[^"]*\bhidden\b[^"]*"~');
        expect($card)->not->toContain('display:none', 'display: none');
    }
});

it('includes expandable showcase styles, red highlight palette, and interaction script', function () {
    $css = file_get_contents(__DIR__.'/../../public/css/public-page-consistency.css');
    $js = file_get_contents(__DIR__.'/../../public/js/expandable-showcase.js');
    $layout = file_get_contents(__DIR__.'/../../resources/views/layouts/modern-userapp.blade.php');

    expect($css)
        ->toContain('.cch-expand-card', '#cf2334', 'flex-grow: 2.25', 'flex-grow: 2.05')
        ->and($js)->toContain('data-expand-row', 'mouseenter', 'focusin', 'is-active')
        ->and($layout)->toContain('js/expandable-showcase.js');
});
