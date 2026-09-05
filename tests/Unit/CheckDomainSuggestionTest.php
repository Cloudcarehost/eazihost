<?php

use App\Jobs\CheckDomainSuggestion;
use App\Services\DomainAvailabilityService;
use App\Services\DomainSuggestionService;
use Illuminate\Support\Facades\Cache;

uses(Tests\TestCase::class);

beforeEach(function () {
    config(['cache.default' => 'array']);
    Cache::flush();
});

it('publishes completed queued suggestions into the token state', function () {
    Cache::put('domains:suggestions:test-token', [
        'expected' => 1,
        'completed' => 0,
        'delivered' => 0,
        'done' => false,
        'results' => [],
    ], 600);

    $availability = Mockery::mock(DomainAvailabilityService::class);
    $availability->shouldReceive('check')
        ->once()
        ->with('brand.net')
        ->andReturn([
            'domain' => 'brand.net',
            'status' => 'available',
            'raw' => ['status' => 'available'],
        ]);

    (new CheckDomainSuggestion('test-token', 'brand.net', 'net', '15.00'))->handle(
        $availability,
        new DomainSuggestionService,
    );

    $state = Cache::get('domains:suggestions:test-token');

    expect($state['completed'])->toBe(1)
        ->and($state['done'])->toBeTrue()
        ->and($state['results'][0]['suggestion']['price'])->toBe('15.00');
});
