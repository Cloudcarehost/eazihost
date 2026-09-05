<?php

use App\Services\DomainAvailabilityService;
use App\Services\WhmcsDomainApiClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;

uses(Tests\TestCase::class);

beforeEach(function () {
    config([
        'cache.default' => 'array',
        'domains.whmcs.url' => 'https://whmcs.test/includes/api.php',
        'domains.whmcs.identifier' => 'test-identifier',
        'domains.whmcs.secret' => 'test-secret',
        'domains.availability.requests_per_minute' => 30,
        'domains.availability.circuit_failure_threshold' => 3,
        'domains.availability.circuit_open_seconds' => 60,
    ]);

    Cache::flush();
    RateLimiter::clear('domains:whmcs:availability:global');
});

it('caches successful availability checks and coalesces repeat traffic', function () {
    Http::fake([
        '*' => Http::response(['result' => 'success', 'status' => 'unavailable'], 200),
    ]);

    $service = new DomainAvailabilityService(new WhmcsDomainApiClient);

    expect($service->check('example.com')['status'])->toBe('unavailable')
        ->and($service->check('example.com')['status'])->toBe('unavailable');

    Http::assertSentCount(1);
});

it('opens the circuit after repeated WHMCS failures without guessing availability', function () {
    Http::fake([
        '*' => Http::response(['result' => 'error', 'message' => 'Registrar unavailable'], 200),
    ]);

    $service = new DomainAvailabilityService(new WhmcsDomainApiClient);

    expect($service->check('failure-one.com')['status'])->toBe('unknown')
        ->and($service->check('failure-two.com')['status'])->toBe('unknown')
        ->and($service->check('failure-three.com')['status'])->toBe('unknown')
        ->and($service->check('circuit-protected.com')['raw']['fallback_reason'])->toBe('circuit_open');

    Http::assertSentCount(3);
});

it('serves repeated lookup load from one upstream request', function () {
    Http::fake([
        '*' => Http::response(['result' => 'success', 'status' => 'available'], 200),
    ]);

    $service = new DomainAvailabilityService(new WhmcsDomainApiClient);

    foreach (range(1, 100) as $attempt) {
        expect($service->check('cached-load-test.com')['status'])->toBe('available');
    }

    Http::assertSentCount(1);
});

it('stops excess unique lookups at the global upstream limit', function () {
    config(['domains.availability.requests_per_minute' => 2]);
    Http::fake([
        '*' => Http::response(['result' => 'success', 'status' => 'available'], 200),
    ]);

    $service = new DomainAvailabilityService(new WhmcsDomainApiClient);

    expect($service->check('rate-one.com')['status'])->toBe('available')
        ->and($service->check('rate-two.com')['status'])->toBe('available')
        ->and($service->check('rate-three.com')['raw']['fallback_reason'])->toBe('rate_limited');

    Http::assertSentCount(2);
});

it('retries a temporary upstream response and then succeeds', function () {
    Http::fake([
        '*' => Http::sequence()
            ->push(['result' => 'error'], 503)
            ->push(['result' => 'success', 'status' => 'available'], 200),
    ]);

    $service = new DomainAvailabilityService(new WhmcsDomainApiClient);

    expect($service->check('temporary-failure.com')['status'])->toBe('available');
    Http::assertSentCount(2);
});
