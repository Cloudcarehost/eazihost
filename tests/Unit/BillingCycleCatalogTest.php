<?php

use App\Support\BillingCycleCatalog;

it('defaults to the longest available duration regardless of display order', function () {
    $cycles = collect([
        (object) ['code' => 'annually', 'months' => 12],
        (object) ['code' => 'triennially', 'months' => 36],
        (object) ['code' => 'monthly', 'months' => 1],
        (object) ['code' => 'biennially', 'months' => 24],
    ]);

    expect(BillingCycleCatalog::longestAvailable($cycles)->code)->toBe('triennially')
        ->and(BillingCycleCatalog::longestAvailable($cycles->reject(fn ($cycle) => $cycle->months === 36))->code)->toBe('biennially')
        ->and(BillingCycleCatalog::longestAvailable($cycles->filter(fn ($cycle) => $cycle->months === 1))->code)->toBe('monthly')
        ->and(BillingCycleCatalog::longestAvailable(collect()))->toBeNull()
        ->and($cycles->first()->code)->toBe('annually');
});

it('maps WHMCS billing cycle keys to generic month labels', function () {
    $labels = array_map(
        static fn (array $definition): array => [
            'name' => $definition['name'],
            'months' => $definition['months'],
        ],
        BillingCycleCatalog::definitions()
    );

    expect($labels)
        ->toBe([
            'monthly' => ['name' => '1 Month', 'months' => 1],
            'quarterly' => ['name' => '3 Months', 'months' => 3],
            'semiannually' => ['name' => '6 Months', 'months' => 6],
            'annually' => ['name' => '12 Months', 'months' => 12],
            'biennially' => ['name' => '24 Months', 'months' => 24],
            'triennially' => ['name' => '36 Months', 'months' => 36],
        ])
        ->and(BillingCycleCatalog::setupFeeKeys())
        ->toBe([
            'monthly' => 'msetupfee',
            'quarterly' => 'qsetupfee',
            'semiannually' => 'ssetupfee',
            'annually' => 'asetupfee',
            'biennially' => 'bsetupfee',
            'triennially' => 'tsetupfee',
        ]);
});
