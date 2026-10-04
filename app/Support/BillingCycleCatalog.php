<?php

namespace App\Support;

use Illuminate\Support\Collection;

final class BillingCycleCatalog
{
    public static function longestAvailable(Collection $cycles): ?object
    {
        return $cycles->sortByDesc('months')->first();
    }

    /**
     * WHMCS GetProducts pricing keys mapped to generic month-based labels.
     *
     * @var array<string, array{name: string, months: int, sort_order: int, setup_fee_key: string}>
     */
    private const DEFINITIONS = [
        'monthly' => [
            'name' => '1 Month',
            'months' => 1,
            'sort_order' => 1,
            'setup_fee_key' => 'msetupfee',
        ],
        'quarterly' => [
            'name' => '3 Months',
            'months' => 3,
            'sort_order' => 2,
            'setup_fee_key' => 'qsetupfee',
        ],
        'semiannually' => [
            'name' => '6 Months',
            'months' => 6,
            'sort_order' => 3,
            'setup_fee_key' => 'ssetupfee',
        ],
        'annually' => [
            'name' => '12 Months',
            'months' => 12,
            'sort_order' => 4,
            'setup_fee_key' => 'asetupfee',
        ],
        'biennially' => [
            'name' => '24 Months',
            'months' => 24,
            'sort_order' => 5,
            'setup_fee_key' => 'bsetupfee',
        ],
        'triennially' => [
            'name' => '36 Months',
            'months' => 36,
            'sort_order' => 6,
            'setup_fee_key' => 'tsetupfee',
        ],
    ];

    /** @return array<string, array{name: string, months: int, sort_order: int, setup_fee_key: string}> */
    public static function definitions(): array
    {
        return self::DEFINITIONS;
    }

    /** @return list<string> */
    public static function codes(): array
    {
        return array_keys(self::DEFINITIONS);
    }

    /** @return array<string, string> */
    public static function setupFeeKeys(): array
    {
        return array_map(
            static fn (array $definition): string => $definition['setup_fee_key'],
            self::DEFINITIONS
        );
    }
}
