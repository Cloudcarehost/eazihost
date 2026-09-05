<?php

namespace App\Services;

use App\Models\DomainTldPrice;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DomainTldPricingService
{
    public function __construct(private readonly WhmcsDomainApiClient $client) {}

    public function all(): array
    {
        return DomainTldPrice::query()
            ->where('is_active', true)
            ->whereNotNull('register_price')
            ->orderBy('id')
            ->pluck('register_price', 'tld')
            ->map(fn ($price) => number_format((float) $price, 2, '.', ''))
            ->all();
    }

    public function sync(): int
    {
        $data = $this->client->call('GetTLDPricing');
        $pricing = $data['pricing'] ?? null;

        if (! is_array($pricing) || $pricing === []) {
            throw new RuntimeException('WHMCS returned no TLD pricing. Existing local prices were retained.');
        }

        $now = now();
        $rows = [];

        foreach ($pricing as $tld => $details) {
            if (! is_array($details)) {
                continue;
            }

            $normalizedTld = ltrim(strtolower(trim((string) $tld)), '.');
            $register = $details['register'] ?? null;
            $oneYear = is_array($register) ? ($register['1'] ?? reset($register)) : null;

            if ($normalizedTld === '' || ! is_numeric($oneYear) || (float) $oneYear < 0) {
                continue;
            }

            $rows[] = [
                'tld' => $normalizedTld,
                'currency_code' => (string) config('domains.base_currency', 'USD'),
                'register_price' => (float) $oneYear,
                'pricing_json' => json_encode($details, JSON_THROW_ON_ERROR),
                'is_active' => true,
                'last_synced_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($rows === []) {
            throw new RuntimeException('WHMCS TLD pricing contained no usable registration prices. Existing local prices were retained.');
        }

        DB::transaction(function () use ($rows): void {
            DomainTldPrice::query()->update(['is_active' => false]);
            DomainTldPrice::query()->upsert(
                $rows,
                ['tld'],
                ['currency_code', 'register_price', 'pricing_json', 'is_active', 'last_synced_at', 'updated_at']
            );
        });

        return count($rows);
    }
}
