<?php

use App\Services\HostingSeoService;
use Illuminate\Http\Request;

uses(Tests\TestCase::class);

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
