<?php

use App\Services\HostingSeoService;
use Illuminate\Http\Request;

uses(Tests\TestCase::class);

it('renders one connected schema graph in each production public layout', function ($layout) {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/about-us'));
    $html = view($layout, ['slot' => '<section><h1>About</h1><img src="/images/hero.webp"></section>', 'meta' => []])->render();
    preg_match_all('~<script[^>]*type="application/ld\+json"[^>]*>(.*?)</script>~s', $html, $matches);
    expect($matches[1])->toHaveCount(1);
    $schema = json_decode($matches[1][0], true, 512, JSON_THROW_ON_ERROR);
    expect(array_column($schema['@graph'], '@type'))->toBe(['Organization', 'WebSite', 'AboutPage'])
        ->and($schema['@graph'][2]['primaryImageOfPage']['url'])->toBe('https://www.cloudcarehost.com/images/hero.webp')
        ->and($html)->toContain('font-size: 18px !important;');
})->with(['layouts.modern-userapp', 'layouts.legacy-userapp']);

it('renders the released hosting pages with production includes and metadata', function ($slug, $view) {
    $this->app->instance('request', Request::create('https://www.cloudcarehost.com/'.$slug));
    $html = view($view, [
        'data' => collect(), 'billingCycles' => collect(), 'defaultBillingCycle' => 'monthly',
        'heroImage' => null, 'blogs' => collect(), 'collectionSlug' => $slug,
    ])->render();
    $html = (new HostingSeoService())->render($html, $slug,
        ['plans' => collect(), 'billing_cycles' => collect()], request());

    expect($html)->toContain('content="index, follow"')
        ->and($html)->toContain('href="https://www.cloudcarehost.com/'.$slug.'"')
        ->and(substr_count($html, 'rel="canonical"'))->toBe(1);
    if ($slug === 'shared-hosting') {
        expect($html)->toContain('property="og:title" content="Shared hosting for growing sites | Cloudcarehost"');
    } else {
        expect($html)->toContain('Managed WordPress Hosting That Just Works');
    }
})->with([
    ['shared-hosting', 'hosting.shared'], ['wordpress-hosting', 'hosting.wordpress'],
]);
