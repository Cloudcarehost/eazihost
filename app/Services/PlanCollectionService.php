<?php

namespace App\Services;

use App\Support\BillingCycleCatalog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PlanCollectionService
{
    /** Return the catalog's lowest monthly equivalent for several categories in one query. */
    public function startingPrices(array $collectionSlugs, ?string $currencyCode = null): array
    {
        $currency = $this->currency($currencyCode);
        if (!$currency || $collectionSlugs === []) {
            return ['currency' => $currency, 'starting_prices' => []];
        }

        $rows = DB::table('plan_collections as pc')
            ->join('plan_collection_items as pci', 'pci.plan_collection_id', '=', 'pc.id')
            ->join('plans as p', 'p.id', '=', 'pci.plan_id')
            ->join('plan_groups as pg', 'pg.id', '=', 'p.plan_group_id')
            ->join('plan_prices as pp', function ($join) use ($currency) {
                $join->on('pp.plan_id', '=', 'p.id')
                    ->where('pp.currency_id', '=', $currency->id);
            })
            ->join('billing_cycles as bc', 'bc.id', '=', 'pp.billing_cycle_id')
            ->leftJoin('plan_group_billing_cycle_settings as pgbcs', function ($join) {
                $join->on('pgbcs.plan_group_id', '=', 'pg.id')
                    ->on('pgbcs.billing_cycle_id', '=', 'bc.id');
            })
            ->whereIn('pc.slug', $collectionSlugs)
            ->where('pc.is_active', 1)
            ->where('pci.is_visible', 1)
            ->where('p.is_active', 1)
            ->where('p.pay_type', 'recurring')
            ->where('pg.is_active', 1)
            ->whereNotNull('pp.price')
            ->whereRaw('COALESCE(pgbcs.is_enabled, 1) = 1')
            ->get([
                'pc.slug as collection_slug',
                'p.id as plan_id',
                'bc.months',
                'pp.price',
                'pp.monthly_equivalent',
            ]);

        $longestCycleByPlan = [];
        foreach ($rows as $row) {
            $key = $row->collection_slug.':'.$row->plan_id;
            $months = max(1, (int) $row->months);
            if (isset($longestCycleByPlan[$key]) && $longestCycleByPlan[$key]['months'] >= $months) {
                continue;
            }

            $monthly = is_numeric($row->monthly_equivalent)
                ? (float) $row->monthly_equivalent
                : round((float) $row->price / $months, 4);
            $longestCycleByPlan[$key] = [
                'collection' => $row->collection_slug,
                'months' => $months,
                'amount' => round($monthly, 2),
            ];
        }

        $startingPrices = [];
        foreach ($longestCycleByPlan as $planPrice) {
            $slug = $planPrice['collection'];
            if (!isset($startingPrices[$slug]) || $planPrice['amount'] < $startingPrices[$slug]['amount']) {
                $startingPrices[$slug] = ['amount' => $planPrice['amount']];
            }
        }

        return ['currency' => $currency, 'starting_prices' => $startingPrices];
    }

    public function get(string $collectionSlug, ?string $currencyCode = null): array
    {
        $currency = $this->currency($currencyCode);

        if (!$currency) {
            return [
                'currency' => null,
                'billing_cycles' => collect(),
                'default_billing_cycle' => null,
                'starting_price' => null,
                'plans' => collect(),
            ];
        }

        $query = DB::table('plans as p')
            ->join('plan_groups as pg', 'pg.id', '=', 'p.plan_group_id')
            ->join('plan_collection_items as pci', 'pci.plan_id', '=', 'p.id')
            ->join('plan_collections as pc', function ($join) use ($collectionSlug) {
                $join->on('pc.id', '=', 'pci.plan_collection_id')
                    ->where('pc.slug', '=', $collectionSlug)
                    ->where('pc.is_active', '=', 1);
            })
            ->leftJoin('plan_prices as pp', function ($join) use ($currency) {
                $join->on('pp.plan_id', '=', 'p.id')
                    ->where('pp.currency_id', '=', $currency->id);
            })
            ->leftJoin('billing_cycles as bc', 'bc.id', '=', 'pp.billing_cycle_id')
            ->leftJoin('plan_group_billing_cycle_settings as pgbcs', function ($join) {
                $join->on('pgbcs.plan_group_id', '=', 'pg.id')
                    ->on('pgbcs.billing_cycle_id', '=', 'bc.id');
            })
            ->where('p.is_active', 1)
            ->where('pg.is_active', 1)
            ->where('pci.is_visible', 1)
            ->select([
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'pci.is_featured',
                'pci.badge_text',
                'pci.sort_order',
                'pg.slug as group_slug',
                'pg.name as group_name',
            ]);

        foreach (BillingCycleCatalog::codes() as $cycle) {
            $query->selectRaw("MAX(CASE WHEN bc.code = ? AND COALESCE(pgbcs.is_enabled, 1) = 1 THEN pp.price END) AS {$cycle}", [$cycle]);
            $query->selectRaw("MAX(CASE WHEN bc.code = ? AND COALESCE(pgbcs.is_enabled, 1) = 1 THEN pp.monthly_equivalent END) AS {$cycle}_equivalent", [$cycle]);
            $query->selectRaw("MAX(CASE WHEN bc.code = ? AND COALESCE(pgbcs.is_enabled, 1) = 1 THEN pp.standard_period_price END) AS {$cycle}_standard", [$cycle]);
            $query->selectRaw("MAX(CASE WHEN bc.code = ? AND COALESCE(pgbcs.is_enabled, 1) = 1 THEN pp.save_percentage END) AS {$cycle}_save", [$cycle]);
            $query->selectRaw("MAX(CASE WHEN bc.code = ? AND COALESCE(pgbcs.is_enabled, 1) = 1 THEN pp.save_label END) AS {$cycle}_save_label", [$cycle]);
            $query->selectRaw("MAX(CASE WHEN bc.code = ? AND COALESCE(pgbcs.is_enabled, 1) = 1 THEN pp.final_price END) AS {$cycle}_final", [$cycle]);
        }

        $rows = $query
            ->groupBy([
                'p.id', 'p.name', 'p.slug', 'p.product_url', 'p.pay_type',
                'pci.is_featured', 'pci.badge_text', 'pci.sort_order',
                'pg.slug', 'pg.name',
            ])
            ->orderBy('pci.sort_order')
            ->orderBy('p.id')
            ->get();

        $features = $this->features($rows->pluck('id'));

        $plans = $rows->map(function ($row) use ($currency, $features) {
            $prices = [];
            $equivalents = [];
            $standardPrices = [];
            $discounts = [];
            $saveLabels = [];
            $finalPrices = [];

            foreach (BillingCycleCatalog::codes() as $cycle) {
                $prices[$cycle] = $this->price($row->{$cycle});
                $equivalents[$cycle] = $this->price($row->{$cycle.'_equivalent'});
                $standardPrices[$cycle] = $this->price($row->{$cycle.'_standard'});
                $discounts[$cycle] = (float) ($row->{$cycle.'_save'} ?? 0);
                $saveLabels[$cycle] = $this->text($row->{$cycle.'_save_label'} ?? null);
                $finalPrices[$cycle] = $this->price($row->{$cycle.'_final'});
            }

            return [
                'id' => $row->id,
                'name' => $row->name,
                'slug' => $row->slug,
                'group_slug' => $row->group_slug,
                'group_name' => $row->group_name,
                'pay_type' => $row->pay_type,
                'product_url' => $this->productUrl($row->product_url, $currency->whmcs_currency_id),
                'is_featured' => (bool) $row->is_featured,
                'badge_text' => $row->badge_text,
                'sort_order' => (int) $row->sort_order,
                'currency' => [
                    'id' => $currency->id,
                    'whmcs_currency_id' => $currency->whmcs_currency_id,
                    'code' => $currency->code,
                    'name' => $currency->name,
                    'symbol' => $currency->symbol,
                    'decimal_places' => (int) $currency->decimal_places,
                ],
                'prices' => $prices,
                'monthly_equivalents' => $equivalents,
                'standard_period_prices' => $standardPrices,
                'discounts' => $discounts,
                'save_labels' => $saveLabels,
                'final_prices' => $finalPrices,
                'features' => collect($features->get($row->id, []))->values()->all(),
            ];
        })->values();

        $billingCycles = $this->availableBillingCycles(
            $plans,
            $collectionSlug === 'homepage'
        );

        return [
            'currency' => $currency,
            'billing_cycles' => $billingCycles,
            'default_billing_cycle' => BillingCycleCatalog::longestAvailable($billingCycles),
            'starting_price' => $this->startingPrice($plans),
            'plans' => $plans,
        ];
    }

    public function legacyPage(string $collectionSlug, ?string $currencyCode = null): array
    {
        $result = $this->get($collectionSlug, $currencyCode);

        return [
            'seo_plan_data' => $result,
            'billing_cycles' => $result['billing_cycles'],
            'default_billing_cycle' => $result['default_billing_cycle'],
            'starting_price' => $result['starting_price'],
            'plans' => $this->toLegacyPlans($result['plans'], $result['currency']),
        ];
    }

    public function legacyPlans(string $collectionSlug, ?string $currencyCode = null): Collection
    {
        $result = $this->get($collectionSlug, $currencyCode);

        return $this->toLegacyPlans($result['plans'], $result['currency']);
    }

    private function toLegacyPlans(Collection $plans, ?object $currency): Collection
    {
        return $plans->map(function (array $plan) use ($currency) {
            $legacy = (object) $plan;
            $legacy->slug2 = $plan['slug'];
            $legacy->usd_prefix = $currency?->symbol ?? '';
            $legacy->features_json = json_encode(
                collect($plan['features'])->pluck('text')->values()->all(),
                JSON_UNESCAPED_UNICODE
            );
            $legacy->url_curr_id = '';

            foreach (BillingCycleCatalog::codes() as $cycle) {
                $legacy->{'usd_'.$cycle} = $plan['prices'][$cycle];
                $legacy->{'usd_discounted_'.$cycle} = $plan['discounts'][$cycle];
            }

            $legacy->usd_discounted_quaterly = $plan['discounts']['quarterly'];

            return $legacy;
        });
    }

    private function availableBillingCycles(Collection $plans, bool $useUnion = false): Collection
    {
        $recurringPlans = $plans
            ->filter(static fn (array $plan): bool => $plan['pay_type'] === 'recurring')
            ->values();

        if ($recurringPlans->isEmpty()) {
            return collect();
        }

        $availableCodes = collect(BillingCycleCatalog::codes())
            ->filter(static fn (string $code): bool => $useUnion
                ? $recurringPlans->contains(
                    static fn (array $plan): bool => ($plan['prices'][$code] ?? null) !== null
                )
                : $recurringPlans->every(
                    static fn (array $plan): bool => ($plan['prices'][$code] ?? null) !== null
                ))
            ->values();

        if ($availableCodes->isEmpty()) {
            return collect();
        }

        return DB::table('billing_cycles')
            ->whereIn('code', $availableCodes->all())
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('months')
            ->get(['id', 'code', 'name', 'months', 'sort_order'])
            ->values();
    }

    /**
     * Find the lowest monthly equivalent after first selecting each plan's
     * longest available billing cycle.
     */
    private function startingPrice(Collection $plans): ?array
    {
        $cycles = array_reverse(BillingCycleCatalog::definitions(), true);
        $starting = null;

        foreach ($plans as $plan) {
            if (($plan['pay_type'] ?? null) !== 'recurring') {
                continue;
            }

            foreach ($cycles as $code => $definition) {
                $price = $plan['prices'][$code] ?? null;

                if ($price === null) {
                    continue;
                }

                $monthly = $plan['monthly_equivalents'][$code]
                    ?? round($price / max(1, $definition['months']), 4);

                $candidate = [
                    'plan_id' => $plan['id'],
                    'plan_slug' => $plan['slug'],
                    'billing_cycle' => $code,
                    'months' => $definition['months'],
                    'amount' => round((float) $monthly, 2),
                    'save_percentage' => (int) round((float) ($plan['discounts'][$code] ?? 0)),
                ];

                if ($starting === null || $candidate['amount'] < $starting['amount']) {
                    $starting = $candidate;
                }

                break;
            }
        }

        return $starting;
    }

    private function currency(?string $code): ?object
    {
        $columns = ['id', 'whmcs_currency_id', 'code', 'name', 'symbol', 'decimal_places', 'exchange_rate'];
        $code = strtoupper(trim((string) $code));

        if ($code !== '') {
            $currency = DB::table('currencies')->where('code', $code)->where('is_active', 1)->first($columns);
            if ($currency) return $currency;
        }

        return DB::table('currencies')->where('is_active', 1)->where('is_default', 1)->first($columns)
            ?? DB::table('currencies')->where('is_active', 1)->orderBy('id')->first($columns);
    }

    private function features(Collection $planIds): Collection
    {
        if ($planIds->isEmpty()) return collect();

        return DB::table('plan_features')
            ->whereIn('plan_id', $planIds)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get(['id', 'plan_id', 'name', 'value', 'sort_order', 'is_highlighted'])
            ->map(function ($feature) {
                $text = trim((string) ($feature->name ?: $feature->value));
                return [
                    'id' => $feature->id,
                    'plan_id' => $feature->plan_id,
                    'text' => $text,
                    'sort_order' => (int) $feature->sort_order,
                    'is_highlighted' => (bool) $feature->is_highlighted,
                ];
            })
            ->filter(fn (array $feature) => $feature['text'] !== '')
            ->groupBy('plan_id');
    }

    private function productUrl(?string $url, $whmcsCurrencyId): string
    {
        $url = trim((string) $url);
        if ($url === '' || !$whmcsCurrencyId) return $url;

        if (preg_match('/([?&])currency=[^&]*/i', $url)) {
            return preg_replace(
                '/([?&])currency=[^&]*/i',
                '$1currency='.rawurlencode((string) $whmcsCurrencyId),
                $url,
                1
            );
        }

        $separator = str_contains($url, '?') ? '&' : '?';
        return $url.$separator.'currency='.rawurlencode((string) $whmcsCurrencyId);
    }

    private function price($value): ?float
    {
        return $value !== null && $value !== '' && is_numeric($value) && (float) $value >= 0
            ? (float) $value
            : null;
    }

    private function text($value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value !== '' ? $value : null;
    }
}
