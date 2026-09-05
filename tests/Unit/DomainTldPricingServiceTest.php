<?php

use App\Models\DomainTldPrice;
use App\Services\DomainTldPricingService;
use App\Services\WhmcsDomainApiClient;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

uses(Tests\TestCase::class);

beforeEach(function () {
    config([
        'domains.whmcs.url' => 'https://whmcs.test/includes/api.php',
        'domains.whmcs.identifier' => 'test-identifier',
        'domains.whmcs.secret' => 'test-secret',
        'domains.base_currency' => 'USD',
    ]);

    Schema::create('domain_tld_prices', function (Blueprint $table) {
        $table->id();
        $table->string('tld')->unique();
        $table->string('currency_code');
        $table->decimal('register_price', 14, 4)->nullable();
        $table->json('pricing_json')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamp('last_synced_at')->nullable();
        $table->timestamps();
    });
});

afterEach(function () {
    Schema::dropIfExists('domain_tld_prices');
});

it('atomically synchronizes valid TLD prices and retains data after an invalid response', function () {
    Http::fakeSequence()
        ->push([
            'result' => 'success',
            'pricing' => [
                '.com' => ['register' => ['1' => '14.00']],
                '.in' => ['register' => ['1' => '7.00']],
            ],
        ], 200)
        ->push(['result' => 'success', 'pricing' => []], 200);

    $service = new DomainTldPricingService(new WhmcsDomainApiClient);

    expect($service->sync())->toBe(2)
        ->and($service->all())->toMatchArray(['com' => '14.00', 'in' => '7.00']);

    expect(fn () => $service->sync())->toThrow(RuntimeException::class)
        ->and(DomainTldPrice::query()->where('is_active', true)->count())->toBe(2);
});
