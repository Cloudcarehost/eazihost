<?php

use App\Services\DomainSuggestionService;
use Illuminate\Support\Facades\Cache;

uses(Tests\TestCase::class);

beforeEach(function () {
    config([
        'cache.default' => 'array',
        'domains.suggestions.max_wait_seconds' => 15,
    ]);
    Cache::flush();
});

it('returns completed suggestions in one batch and ignores duplicates', function () {
    $service = new DomainSuggestionService;
    $service->start(str_repeat('a', 40), 'owner', 2);

    $suggestion = ['domain' => 'brand.net', 'status' => 'available'];
    $service->add(str_repeat('a', 40), 'brand.net', 'net', $suggestion);
    $service->add(str_repeat('a', 40), 'brand.net', 'net', $suggestion);

    $response = $service->take(str_repeat('a', 40), 'owner', true);

    expect($response['results'])->toHaveCount(1)
        ->and($response['remaining'])->toBe(1)
        ->and($response['pending'])->toBeFalse();
});

it('finishes cleanly when the suggestion deadline expires', function () {
    $service = new DomainSuggestionService;
    $token = str_repeat('b', 40);
    $service->start($token, 'owner', 4);

    $state = Cache::get("domains:suggestions:{$token}");
    $state['deadline_at'] = now()->subSecond()->timestamp;
    Cache::put("domains:suggestions:{$token}", $state, 600);

    $response = $service->take($token, 'owner', true);

    expect($response['done'])->toBeTrue()
        ->and($response['remaining'])->toBe(0)
        ->and($response['results'])->toBe([]);
});

it('keeps the legacy single-result response compatible for the final result', function () {
    $service = new DomainSuggestionService;
    $token = str_repeat('c', 40);
    $service->start($token, 'owner', 1);
    $service->add($token, 'brand.org', 'org', ['domain' => 'brand.org', 'status' => 'available']);

    $response = $service->take($token, 'owner', false);

    expect($response['results'])->toHaveCount(1)
        ->and($response['remaining'])->toBe(0)
        ->and($response['done'])->toBeFalse();
});
