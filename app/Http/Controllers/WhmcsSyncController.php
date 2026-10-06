<?php

namespace App\Http\Controllers;

use App\Services\DomainTldPricingService;
use App\Support\BillingCycleCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhmcsSyncController extends Controller
{
    /**
     * Synchronize the WHMCS TLD price catalogue into the local database.
     */
    public function syncDomainTldPricing(
        Request $request,
        DomainTldPricingService $pricingService
    ) {
        try {
            $synced = $pricingService->sync();

            return response()->json([
                'ok' => true,
                'message' => "{$synced} domain TLD prices synchronized successfully.",
                'summary' => [
                    'tld_prices_synced' => $synced,
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('WHMCS domain TLD pricing synchronization failed.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'WHMCS domain TLD pricing synchronization failed. Please check the application log for details.',
            ], 502);
        }
    }

    /**
     * Synchronize the WHMCS currency catalogue into the local database.
     *
     * WHMCS remains the source of truth for the currency catalogue and rate.
     * Local admin settings such as is_default are preserved.
     */
    public function syncCurrencies(Request $request)
    {
        $startedAt = now();
        $timestamp = now();

        try {
            $whmcsCurrencies = $this->fetchCurrenciesFromWhmcs();

            $existingCurrencies = DB::table('currencies')
                ->get([
                    'code',
                    'name',
                    'is_default',
                ])
                ->keyBy('code');

            $currencyRows = $this->prepareCurrencyRows(
                $whmcsCurrencies,
                $existingCurrencies,
                $timestamp
            );

            $summary = DB::transaction(function () use ($currencyRows, $timestamp) {
                return $this->applyCurrencyRows($currencyRows, $timestamp);
            });

            DB::table('whmcs_sync_logs')->insert([
                'sync_type' => 'currencies',
                'status' => 'success',
                'records_received' => count($whmcsCurrencies),
                'records_created' => $summary['created'],
                'records_updated' => $summary['updated'],
                'records_failed' => 0,
                'error_message' => null,
                'started_at' => $startedAt,
                'finished_at' => now(),
                'created_at' => now(),
            ]);

            return response()->json([
                'ok' => true,
                'message' => 'WHMCS currencies synchronized successfully.',
                'summary' => [
                    'currencies_received' => count($whmcsCurrencies),
                    'currencies_created' => $summary['created'],
                    'currencies_updated' => $summary['updated'],
                    'active_currency_count' => $summary['active_count'],
                    'default_currency' => $summary['default_code'],
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('WHMCS currency synchronization failed.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'WHMCS currency synchronization failed.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Synchronize WHMCS products into the local normalized database.
     *
     * Important design rules:
     * - WHMCS supplies product metadata and USD pricing only.
     * - Non-USD prices are calculated locally from currencies.exchange_rate.
     * - Existing CloudCareHost admin fields are preserved.
     * - Plans are upserted by whmcs_pid; they are never truncated/deleted.
     * - Derived pricing is pre-calculated so the public site does not perform
     *   currency or discount calculations on every request.
     */
    public function syncPlans(Request $request)
    {
        $startedAt = now();
        $timestamp = now();

        $summary = [
            'products_received' => 0,
            'groups_created' => 0,
            'groups_updated' => 0,
            'plans_created' => 0,
            'plans_updated' => 0,
            'plans_deactivated' => 0,
            'prices_created' => 0,
            'prices_updated' => 0,
            'prices_synced' => 0,
            'features_created' => 0,
            'config_options_created' => 0,
            'config_values_created' => 0,
            'plan_config_links_created' => 0,
            'config_value_prices_created' => 0,
            'billing_cycle_settings_created' => 0,
            'promotion_prices_applied' => 0,
            'promotion_prices_cleared' => 0,
        ];

        try {
            /*
             * ============================================================
             * 1. FETCH PRODUCTS FROM WHMCS
             * ============================================================
             *
             * We deliberately request GetProducts once. The public website
             * never calls WHMCS directly.
             */
            $products = $this->fetchProductsFromWhmcs();
            $summary['products_received'] = count($products);

            /*
             * Prepare O(1) product lookup by WHMCS PID.
             */
            $productsByPid = [];

            foreach ($products as $product) {
                if (!is_array($product)) {
                    continue;
                }

                $pid = (int) ($product['pid'] ?? 0);

                if ($pid > 0) {
                    $productsByPid[$pid] = $product;
                }
            }

            if (empty($productsByPid)) {
                throw new \RuntimeException('WHMCS returned no valid products.');
            }

            /*
             * ============================================================
             * 2. FETCH CURRENCIES FROM WHMCS
             * ============================================================
             *
             * This gives us the current WHMCS currency catalogue and rates.
             * Any new WHMCS currency is therefore picked up automatically.
             */
            $whmcsCurrencies = $this->fetchCurrenciesFromWhmcs();

            $existingCurrencies = DB::table('currencies')
                ->get([
                    'code',
                    'name',
                    'is_default',
                ])
                ->keyBy('code');

            $currencyRows = $this->prepareCurrencyRows(
                $whmcsCurrencies,
                $existingCurrencies,
                $timestamp
            );

            /*
             * ============================================================
             * 3. LOAD STATIC LOOKUPS ONCE
             * ============================================================
             */
            $billingCycleDefinitions = BillingCycleCatalog::definitions();
            $billingCycleCodes = BillingCycleCatalog::codes();
            $setupFeeKeys = BillingCycleCatalog::setupFeeKeys();

            $billingCycleRows = array_map(
                static fn (array $definition, string $code): array => [
                    'code' => $code,
                    'name' => $definition['name'],
                    'months' => $definition['months'],
                    'sort_order' => $definition['sort_order'],
                    'is_active' => 1,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
                $billingCycleDefinitions,
                array_keys($billingCycleDefinitions)
            );

            DB::table('billing_cycles')->upsert(
                $billingCycleRows,
                ['code'],
                ['name', 'months', 'sort_order', 'is_active', 'updated_at']
            );

            $billingCycles = DB::table('billing_cycles')
                ->whereIn('code', $billingCycleCodes)
                ->where('is_active', 1)
                ->get([
                    'id',
                    'code',
                    'months',
                ])
                ->keyBy('code');

            $billingCycleCodes = array_values(array_filter(
                $billingCycleCodes,
                static fn (string $code): bool => isset($billingCycles[$code])
            ));

            if (empty($billingCycleCodes)) {
                throw new \RuntimeException('No supported billing cycles are configured.');
            }

            /*
             * ============================================================
             * 4. PREPARE PLAN GROUPS
             * ============================================================
             *
             * GetProducts gives us gid. The current product URL contains the
             * store group slug, so we use that instead of hardcoding groups.
             */
            $groupRows = [];
            $groupPosition = 0;

            foreach ($productsByPid as $product) {
                $gid = (int) ($product['gid'] ?? 0);

                if ($gid <= 0 || isset($groupRows[$gid])) {
                    continue;
                }

                $groupSlug = $this->extractGroupSlug(
                    $product['product_url'] ?? null,
                    $gid
                );

                $groupRows[$gid] = [
                    'whmcs_gid' => $gid,
                    'name' => ucwords(str_replace('-', ' ', $groupSlug)),
                    'slug' => $groupSlug,
                    'description' => null,
                    'sort_order' => $groupPosition++,
                    'is_active' => 1,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            $groupRows = array_values($groupRows);

            /*
             * ============================================================
             * 5. PREPARE PLAN ROWS
             * ============================================================
             *
             * Only WHMCS-owned fields are included in the update set later.
             * is_featured, badge_text, sort_order, show_on_homepage and
             * existing is_active are intentionally preserved for admin controls.
             */
            $pidList = array_keys($productsByPid);

            $existingPlans = DB::table('plans')
                ->whereIn('whmcs_pid', $pidList)
                ->get([
                    'id',
                    'whmcs_pid',
                ])
                ->keyBy('whmcs_pid');

            $planRows = [];
            $planPosition = 0;

            foreach ($productsByPid as $pid => $product) {
                $gid = (int) ($product['gid'] ?? 0);

                $name = trim((string) ($product['name'] ?? 'Product'));
                $slug = trim((string) ($product['slug'] ?? ''));

                if ($slug === '') {
                    $slug = $this->makeSlug($name);
                }

                $planRows[] = [
                    'whmcs_pid' => (int) $pid,
                    'plan_group_id' => null,
                    'name' => $name,
                    'slug' => $slug,
                    'product_url' => $product['product_url'] ?? null,
                    'type' => $product['type'] ?? null,
                    'module' => $product['module'] ?? null,
                    'pay_type' => $product['paytype'] ?? null,
                    'allow_quantity' => $this->toBoolean($product['allowqty'] ?? 0),
                    'quantity_available' => isset($product['quantity_available'])
                        ? (int) $product['quantity_available']
                        : null,
                    'short_description' => null,
                    'description' => $product['description'] ?? null,
                    'image' => null,
                    'is_featured' => 0,
                    'badge_text' => null,
                    'is_active' => 1,
                    'sort_order' => $planPosition++,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            if (empty($planRows)) {
                throw new \RuntimeException('No valid plan rows could be prepared.');
            }

            $existingPlanCount = count($existingPlans);
            $summary['plans_created'] = max(0, count($planRows) - $existingPlanCount);
            $summary['plans_updated'] = min($existingPlanCount, count($planRows));

            /*
             * ============================================================
             * 6. SINGLE TRANSACTION FOR LOCAL SYNC
             * ============================================================
             *
             * No TRUNCATE is used. Existing plans remain in place so their
             * local IDs and admin-controlled attributes survive a sync.
             */
            DB::transaction(function () use (
                $currencyRows,
                $groupRows,
                &$planRows,
                $products,
                $productsByPid,
                $pidList,
                $billingCycles,
                $billingCycleCodes,
                $setupFeeKeys,
                &$summary,
                $timestamp
            ) {
                /*
                 * --------------------------------------------------------
                 * 6A. Synchronize currencies
                 * --------------------------------------------------------
                 */
                $this->applyCurrencyRows($currencyRows, $timestamp);

                $currencies = DB::table('currencies')
                    ->where('is_active', 1)
                    ->get([
                        'id',
                        'code',
                        'exchange_rate',
                    ])
                    ->keyBy('code');

                if ($currencies->isEmpty()) {
                    throw new \RuntimeException('No active currencies are available for pricing.');
                }

                /*
                 * --------------------------------------------------------
                 * 6B. Upsert plan groups without destroying local IDs.
                 * --------------------------------------------------------
                 */
                $incomingGroupIds = array_values(array_map(
                    static fn (array $row): int => (int) $row['whmcs_gid'],
                    $groupRows
                ));

                $existingGroupIds = !empty($incomingGroupIds)
                    ? DB::table('plan_groups')
                        ->whereIn('whmcs_gid', $incomingGroupIds)
                        ->pluck('whmcs_gid')
                        ->map(static fn ($gid) => (int) $gid)
                        ->all()
                    : [];

                if (!empty($groupRows)) {
                    DB::table('plan_groups')->upsert(
                        $groupRows,
                        ['whmcs_gid'],
                        [
                            'name',
                            'slug',
                            'description',
                            'updated_at',
                            'is_active',
                        ]
                    );
                }

                $summary['groups_created'] = count(array_diff(
                    $incomingGroupIds,
                    $existingGroupIds
                ));

                $summary['groups_updated'] = count(array_intersect(
                    $incomingGroupIds,
                    $existingGroupIds
                ));

                $groups = DB::table('plan_groups')
                    ->get([
                        'id',
                        'whmcs_gid',
                    ])
                    ->keyBy('whmcs_gid');

                foreach ($planRows as &$planRow) {
                    $product = $productsByPid[(int) $planRow['whmcs_pid']] ?? null;
                    $gid = (int) ($product['gid'] ?? 0);

                    $planRow['plan_group_id'] = $groups[$gid]->id ?? null;
                }
                unset($planRow);

                $planRows = array_values(array_filter(
                    $planRows,
                    static fn (array $row): bool => !empty($row['plan_group_id'])
                ));

                if (empty($planRows)) {
                    throw new \RuntimeException('No plans could be linked to a plan group.');
                }

                /*
                 * --------------------------------------------------------
                 * 6C. Upsert plans.
                 *
                 * IMPORTANT: local admin fields are NOT in the update list.
                 * --------------------------------------------------------
                 */
                DB::table('plans')->upsert(
                    $planRows,
                    ['whmcs_pid'],
                    [
                        'plan_group_id',
                        'name',
                        'slug',
                        'product_url',
                        'type',
                        'module',
                        'pay_type',
                        'allow_quantity',
                        'quantity_available',
                        'description',
                        'updated_at',
                    ]
                );

                /*
                 * Products no longer returned by WHMCS are kept in the DB but
                 * hidden. We do not delete them because other local relations
                 * may reference them.
                 */
                $deactivated = DB::table('plans')
                    ->whereNotNull('whmcs_pid')
                    ->whereNotIn('whmcs_pid', $pidList)
                    ->where('is_active', 1)
                    ->update([
                        'is_active' => 0,
                        'updated_at' => $timestamp,
                    ]);

                $summary['plans_deactivated'] = $deactivated;

                $plans = DB::table('plans')
                    ->whereIn('whmcs_pid', $pidList)
                    ->get([
                        'id',
                        'whmcs_pid',
                    ])
                    ->keyBy('whmcs_pid');

                if ($plans->isEmpty()) {
                    throw new \RuntimeException('Plans could not be loaded after synchronization.');
                }

                $planIds = $plans->pluck('id')->all();

                /*
                 * Ensure newly synchronized products are available in the
                 * appropriate admin display collections. Homepage entries
                 * start hidden; WHMCS-group collections start visible.
                 * Existing collection settings are never overwritten.
                 */
                $collectionGroups = DB::table('plan_groups')
                    ->get([
                        'id',
                        'name',
                        'slug',
                        'is_active',
                    ]);

                foreach ($collectionGroups as $group) {
                    DB::table('plan_collections')->insertOrIgnore([
                        'plan_group_id' => $group->id,
                        'name' => $group->name,
                        'slug' => $group->slug,
                        'is_active' => $group->is_active,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);

                    DB::table('plan_collections')
                        ->where('slug', $group->slug)
                        ->whereNull('plan_group_id')
                        ->update([
                            'plan_group_id' => $group->id,
                            'updated_at' => $timestamp,
                        ]);
                }

                $collections = DB::table('plan_collections')
                    ->get([
                        'id',
                        'plan_group_id',
                        'slug',
                    ]);
                $plansForCollections = DB::table('plans')
                    ->whereIn('id', $planIds)
                    ->get([
                        'id',
                        'whmcs_pid',
                        'plan_group_id',
                    ]);
                $collectionRows = [];

                foreach ($collections as $collection) {
                    foreach ($plansForCollections as $plan) {
                        $isHomepage = $collection->slug === 'homepage';
                        $belongsToMappedGroup = $collection->plan_group_id !== null
                            && (int) $collection->plan_group_id === (int) $plan->plan_group_id;

                        if (!$isHomepage && !$belongsToMappedGroup) {
                            continue;
                        }

                        $collectionRows[] = [
                            'plan_collection_id' => $collection->id,
                            'plan_id' => $plan->id,
                            'is_visible' => $belongsToMappedGroup,
                            'is_featured' => false,
                            'badge_text' => null,
                            'sort_order' => (int) $plan->whmcs_pid,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];
                    }
                }

                if (!empty($collectionRows)) {
                    DB::table('plan_collection_items')->insertOrIgnore($collectionRows);
                }

                /*
                 * Ensure every synchronized WHMCS group has billing-cycle
                 * visibility settings. insertOrIgnore preserves admin choices.
                 */
                $groupBillingRows = [];
                $syncedGroupIds = $plansForCollections
                    ->pluck('plan_group_id')
                    ->unique()
                    ->filter();

                foreach ($syncedGroupIds as $groupId) {
                    foreach ($billingCycleCodes as $cycleCode) {
                        $groupBillingRows[] = [
                            'plan_group_id' => $groupId,
                            'billing_cycle_id' => $billingCycles[$cycleCode]->id,
                            'is_enabled' => 1,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];
                    }
                }

                if ($groupBillingRows) {
                    DB::table('plan_group_billing_cycle_settings')
                        ->insertOrIgnore($groupBillingRows);
                }

                /*
                 * --------------------------------------------------------
                 * 6D. Ensure every plan has local billing-cycle settings.
                 *
                 * Existing admin overrides are preserved because we only
                 * update updated_at on duplicate rows.
                 * --------------------------------------------------------
                 */
                $billingSettingRows = [];

                foreach ($plans as $plan) {
                    foreach ($billingCycleCodes as $cycleCode) {
                        $billingSettingRows[] = [
                            'plan_id' => $plan->id,
                            'billing_cycle_id' => $billingCycles[$cycleCode]->id,
                            'is_enabled' => 1,
                            'save_percentage_override' => null,
                            'save_label_override' => null,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];
                    }
                }

                if (!empty($billingSettingRows)) {
                    $existingSettingKeys = DB::table('plan_billing_cycle_settings')
                        ->whereIn('plan_id', $plans->pluck('id')->all())
                        ->whereIn('billing_cycle_id', $billingCycles
                            ->only($billingCycleCodes)
                            ->pluck('id')
                            ->all())
                        ->get([
                            'plan_id',
                            'billing_cycle_id',
                        ])
                        ->mapWithKeys(static function ($row) {
                            return [$row->plan_id . ':' . $row->billing_cycle_id => true];
                        });

                    DB::table('plan_billing_cycle_settings')->upsert(
                        $billingSettingRows,
                        ['plan_id', 'billing_cycle_id'],
                        ['updated_at']
                    );

                    $summary['billing_cycle_settings_created'] = count(array_filter(
                        $billingSettingRows,
                        static function (array $row) use ($existingSettingKeys): bool {
                            return !isset($existingSettingKeys[$row['plan_id'] . ':' . $row['billing_cycle_id']]);
                        }
                    ));
                }

                /*
                 * Load billing-cycle save overrides after ensuring all default
                 * settings exist. Existing admin values are preserved.
                 */
                $billingSettings = DB::table('plan_billing_cycle_settings')
                    ->whereIn('plan_id', $planIds)
                    ->get([
                        'plan_id',
                        'billing_cycle_id',
                        'is_enabled',
                        'save_percentage_override',
                        'save_label_override',
                    ])
                    ->mapWithKeys(static function ($row) {
                        return [
                            $row->plan_id . ':' . $row->billing_cycle_id => $row,
                        ];
                    });

                /*
                 * Load only currently active promotions and their plan/cycle
                 * assignments. This is a single query and is used during the
                 * same sync to pre-calculate final prices.
                 */
                $promotionRows = DB::table('plan_promotions as pprom')
                    ->join('promotions as promo', 'promo.id', '=', 'pprom.promotion_id')
                    ->where('pprom.is_active', 1)
                    ->where('promo.is_active', 1)
                    ->where(function ($query) use ($timestamp) {
                        $query->whereNull('promo.starts_at')
                            ->orWhere('promo.starts_at', '<=', $timestamp);
                    })
                    ->where(function ($query) use ($timestamp) {
                        $query->whereNull('promo.ends_at')
                            ->orWhere('promo.ends_at', '>=', $timestamp);
                    })
                    ->orderByDesc('promo.priority')
                    ->orderByDesc('promo.id')
                    ->get([
                        'pprom.plan_id',
                        'pprom.billing_cycle_id',
                        'pprom.discount_percentage_override',
                        'pprom.badge_text_override',
                        'promo.id as promotion_id',
                        'promo.discount_type',
                        'promo.discount_value',
                        'promo.badge_text',
                        'promo.priority',
                    ]);

                $promotionMap = [];

                foreach ($promotionRows as $promotion) {
                    $planId = (int) $promotion->plan_id;
                    $cycleId = $promotion->billing_cycle_id === null
                        ? null
                        : (int) $promotion->billing_cycle_id;

                    $key = $planId . ':' . ($cycleId ?? '*');

                    // First row wins because rows are sorted by priority/id.
                    if (!isset($promotionMap[$key])) {
                        $promotionMap[$key] = $promotion;
                    }
                }

                /*
                 * --------------------------------------------------------
                 * 6E. Plan prices
                 *
                 * ONLY USD comes from WHMCS.
                 * Every other currency is calculated locally using the
                 * currency's WHMCS exchange_rate.
                 * --------------------------------------------------------
                 */
                $existingPriceKeys = DB::table('plan_prices')
                    ->whereIn('plan_id', $planIds)
                    ->get([
                        'plan_id',
                        'currency_id',
                        'billing_cycle_id',
                    ])
                    ->mapWithKeys(static function ($row) {
                        return [
                            $row->plan_id . ':' . $row->currency_id . ':' . $row->billing_cycle_id => true,
                        ];
                    });

                /*
                 * Mark currently stored rows unavailable first. Upserted rows
                 * below will turn the current WHMCS/DB combinations back on.
                 * This avoids deleting rows and is safer for future promotion
                 * relations.
                 */
                DB::table('plan_prices')
                    ->whereIn('plan_id', $planIds)
                    ->update([
                        'is_available' => 0,
                        'updated_at' => $timestamp,
                    ]);

                $priceRows = [];

                foreach ($productsByPid as $pid => $product) {
                    if (!isset($plans[$pid])) {
                        continue;
                    }

                    $pricing = $product['pricing'] ?? [];
                    $usdPricing = $this->getCurrencyPricingBlock($pricing, 'USD');

                    if (empty($usdPricing)) {
                        continue;
                    }

                    $usdMonthly = $this->getAvailablePrice($usdPricing['monthly'] ?? null);
                    $usdMonthlySetupFee = $this->getNonNegativeNumber(
                        $usdPricing[$setupFeeKeys['monthly'] ?? 'msetupfee'] ?? null
                    );

                    foreach ($currencies as $currencyCode => $currency) {
                        $rate = is_numeric($currency->exchange_rate)
                            ? (float) $currency->exchange_rate
                            : null;

                        if ($currencyCode === 'USD') {
                            $rate = $rate !== null && $rate > 0 ? $rate : 1.0;
                        }

                        foreach ($billingCycleCodes as $cycleCode) {
                            $cycle = $billingCycles[$cycleCode];
                            $months = max(1, (int) $cycle->months);

                            $usdCyclePrice = $this->getAvailablePrice(
                                $usdPricing[$cycleCode] ?? null
                            );

                            $available = false;
                            $price = null;
                            $setupFee = 0.00;
                            $monthlyEquivalent = null;
                            $standardPeriodPrice = null;
                            $calculatedSavePercentage = 0.00;

                            if (
                                $usdCyclePrice !== null &&
                                $rate !== null &&
                                $rate > 0
                            ) {
                                $price = $currencyCode === 'USD'
                                    ? round($usdCyclePrice, 2)
                                    : round($usdCyclePrice * $rate, 2);

                                $available = $price >= 0;

                                $rawSetupKey = $setupFeeKeys[$cycleCode] ?? null;
                                $usdSetupFee = $rawSetupKey !== null
                                    ? $this->getNonNegativeNumber($usdPricing[$rawSetupKey] ?? null)
                                    : 0.00;

                                $setupFee = $currencyCode === 'USD'
                                    ? $usdSetupFee
                                    : round($usdSetupFee * $rate, 2);

                                if ($usdMonthly !== null) {
                                    $monthlyForCurrency = $currencyCode === 'USD'
                                        ? round($usdMonthly, 2)
                                        : round($usdMonthly * $rate, 2);

                                    $standardPeriodPrice = round(
                                        $monthlyForCurrency * $months,
                                        2
                                    );

                                    $monthlyEquivalent = $months > 0
                                        ? round($price / $months, 4)
                                        : null;

                                    if ($standardPeriodPrice > 0) {
                                        $calculatedSavePercentage = round(
                                            (($standardPeriodPrice - $price) / $standardPeriodPrice) * 100,
                                            2
                                        );

                                        $calculatedSavePercentage = max(
                                            0,
                                            $calculatedSavePercentage
                                        );
                                    }
                                } else {
                                    $monthlyEquivalent = $months > 0
                                        ? round($price / $months, 4)
                                        : null;
                                }
                            }

                            $settingKey = $plans[$pid]->id . ':' . $cycle->id;
                            $setting = $billingSettings->get($settingKey);

                            $savePercentage = $calculatedSavePercentage;

                            if (
                                $setting &&
                                (int) $setting->is_enabled === 1 &&
                                $setting->save_percentage_override !== null &&
                                is_numeric($setting->save_percentage_override)
                            ) {
                                $savePercentage = max(
                                    0,
                                    min(100, (float) $setting->save_percentage_override)
                                );
                            } elseif ($setting && (int) $setting->is_enabled !== 1) {
                                $savePercentage = 0.00;
                            }

                            $saveLabel = null;

                            if ($setting && trim((string) ($setting->save_label_override ?? '')) !== '') {
                                $saveLabel = trim((string) $setting->save_label_override);
                            } elseif ($savePercentage > 0) {
                                $saveLabel = 'Save ' . (int) round($savePercentage) . '%';
                            }

                            /*
                             * Pre-calculate the currently active promotion.
                             * Exact plan/cycle assignments take precedence over
                             * a plan-wide assignment. Promotion is applied to
                             * the already-converted local currency price.
                             */
                            $promotion = $promotionMap[
                                $plans[$pid]->id . ':' . $cycle->id
                            ] ?? $promotionMap[
                                $plans[$pid]->id . ':*'
                            ] ?? null;

                            $promotionId = null;
                            $promotionDiscountPercentage = null;
                            $promotionDiscountAmount = null;
                            $finalPrice = $available ? $price : null;

                            if ($promotion && $available && $price !== null) {
                                $discountType = strtolower(
                                    trim((string) $promotion->discount_type)
                                );

                                $configuredPercentage = null;

                                if (
                                    $promotion->discount_percentage_override !== null &&
                                    is_numeric($promotion->discount_percentage_override)
                                ) {
                                    $configuredPercentage = max(
                                        0,
                                        min(100, (float) $promotion->discount_percentage_override)
                                    );
                                }

                                if ($discountType === 'percentage') {
                                    $percentage = $configuredPercentage ?? (float) $promotion->discount_value;
                                    $percentage = max(0, min(100, $percentage));

                                    $finalPrice = round(
                                        max(0, $price * (1 - ($percentage / 100))),
                                        2
                                    );

                                    $promotionDiscountPercentage = round($percentage, 2);
                                    $promotionDiscountAmount = round(
                                        max(0, $price - $finalPrice),
                                        2
                                    );
                                } elseif ($discountType === 'fixed') {
                                    $fixedAmount = is_numeric($promotion->discount_value)
                                        ? max(0, (float) $promotion->discount_value)
                                        : 0.00;

                                    $fixedAmount = min($price, $fixedAmount);
                                    $finalPrice = round($price - $fixedAmount, 2);
                                    $promotionDiscountAmount = round($fixedAmount, 2);
                                    $promotionDiscountPercentage = $price > 0
                                        ? round(($fixedAmount / $price) * 100, 2)
                                        : 0.00;
                                }

                                $promotionId = (int) $promotion->promotion_id;
                            }

                            $priceKey =
                                $plans[$pid]->id . ':' .
                                $currency->id . ':' .
                                $cycle->id;

                            $priceRows[] = [
                                'plan_id' => $plans[$pid]->id,
                                'currency_id' => $currency->id,
                                'billing_cycle_id' => $cycle->id,
                                'price' => $available ? $price : null,
                                'price_source' => $currencyCode === 'USD'
                                    ? 'whmcs'
                                    : 'calculated',
                                'exchange_rate_used' => $rate,
                                'monthly_equivalent' => $monthlyEquivalent,
                                'standard_period_price' => $standardPeriodPrice,
                                'save_percentage' => round($savePercentage, 2),
                                'save_label' => $saveLabel,
                                'promotion_id' => $promotionId,
                                'promotion_discount_percentage' => $promotionDiscountPercentage,
                                'promotion_discount_amount' => $promotionDiscountAmount,
                                'final_price' => $finalPrice,
                                'calculated_at' => $timestamp,
                                'setup_fee' => round($setupFee, 2),
                                'discount_percentage' => round($savePercentage, 2),
                                'is_available' => $available ? 1 : 0,
                                'created_at' => $timestamp,
                                'updated_at' => $timestamp,
                            ];

                            if ($promotionId !== null) {
                                $summary['promotion_prices_applied']++;
                            } elseif ($available) {
                                $summary['promotion_prices_cleared']++;
                            }

                            if (isset($existingPriceKeys[$priceKey])) {
                                $summary['prices_updated']++;
                            } else {
                                $summary['prices_created']++;
                            }
                        }
                    }
                }

                if (!empty($priceRows)) {
                    DB::table('plan_prices')->upsert(
                        $priceRows,
                        ['plan_id', 'currency_id', 'billing_cycle_id'],
                        [
                            'price',
                            'price_source',
                            'exchange_rate_used',
                            'monthly_equivalent',
                            'standard_period_price',
                            'save_percentage',
                            'save_label',
                            'promotion_id',
                            'promotion_discount_percentage',
                            'promotion_discount_amount',
                            'final_price',
                            'setup_fee',
                            'discount_percentage',
                            'is_available',
                            'calculated_at',
                            'updated_at',
                        ]
                    );

                    $summary['prices_synced'] = count($priceRows);
                }

                /*
                 * --------------------------------------------------------
                 * 6F. Features
                 * --------------------------------------------------------
                 * WHMCS owns the display text, so the feature list is rebuilt
                 * from the current product description.
                 */
                DB::table('plan_features')
                    ->whereIn('plan_id', $planIds)
                    ->delete();

                $featureRows = [];

                foreach ($productsByPid as $pid => $product) {
                    if (!isset($plans[$pid])) {
                        continue;
                    }

                    $description = (string) ($product['description'] ?? '');

                    if (trim($description) === '') {
                        continue;
                    }

                    preg_match_all(
                        '/<li[^>]*>(.*?)<\/li>/is',
                        $description,
                        $matches
                    );

                    $sortOrder = 1;

                    foreach ($matches[1] ?? [] as $feature) {
                        $feature = html_entity_decode(
                            strip_tags($feature),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        );

                        $feature = trim(
                            preg_replace('/\s+/', ' ', $feature)
                        );

                        if ($feature === '') {
                            continue;
                        }

                        $featureRows[] = [
                            'plan_id' => $plans[$pid]->id,
                            'name' => $feature,
                            'value' => null,
                            'sort_order' => $sortOrder++,
                            'is_highlighted' => 0,
                            'is_active' => 1,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];
                    }
                }

                if (!empty($featureRows)) {
                    $this->bulkInsert('plan_features', $featureRows);
                    $summary['features_created'] = count($featureRows);
                }

                /*
                 * --------------------------------------------------------
                 * 6G. Configuration options and values
                 * --------------------------------------------------------
                 * These are rebuilt from the current WHMCS response because
                 * WHMCS owns the configuration catalogue at this stage.
                 */
                DB::table('config_value_prices')->delete();
                DB::table('config_option_values')->delete();
                DB::table('plan_config_options')->delete();
                DB::table('config_options')->delete();

                $configRows = [];
                $configSeen = [];

                foreach ($productsByPid as $product) {
                    $configOptions = $this->normalizeList(
                        $product['configoptions']['configoption'] ?? []
                    );

                    foreach ($configOptions as $configOption) {
                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId = (int) ($configOption['id'] ?? 0);

                        if ($whmcsConfigId <= 0 || isset($configSeen[$whmcsConfigId])) {
                            continue;
                        }

                        $configRows[] = [
                            'whmcs_config_id' => $whmcsConfigId,
                            'name' => $configOption['name'] ?? 'Configuration',
                            'type' => isset($configOption['type'])
                                ? (string) $configOption['type']
                                : null,
                            'is_required' => 0,
                            'is_active' => 1,
                            'sort_order' => 0,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];

                        $configSeen[$whmcsConfigId] = true;
                    }
                }

                if (!empty($configRows)) {
                    $this->bulkInsert('config_options', $configRows);
                    $summary['config_options_created'] = count($configRows);
                }

                $configs = DB::table('config_options')
                    ->get([
                        'id',
                        'whmcs_config_id',
                    ])
                    ->keyBy('whmcs_config_id');

                /*
                 * Plan/config links.
                 */
                $planConfigRows = [];
                $planConfigSeen = [];

                foreach ($productsByPid as $pid => $product) {
                    if (!isset($plans[$pid])) {
                        continue;
                    }

                    $configOptions = $this->normalizeList(
                        $product['configoptions']['configoption'] ?? []
                    );

                    foreach ($configOptions as $configOption) {
                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId = (int) ($configOption['id'] ?? 0);

                        if (
                            $whmcsConfigId <= 0 ||
                            !isset($configs[$whmcsConfigId])
                        ) {
                            continue;
                        }

                        $localConfigId = $configs[$whmcsConfigId]->id;
                        $uniqueKey = $plans[$pid]->id . ':' . $localConfigId;

                        if (isset($planConfigSeen[$uniqueKey])) {
                            continue;
                        }

                        $planConfigRows[] = [
                            'plan_id' => $plans[$pid]->id,
                            'config_option_id' => $localConfigId,
                            'is_required' => 0,
                            'sort_order' => 0,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];

                        $planConfigSeen[$uniqueKey] = true;
                    }
                }

                if (!empty($planConfigRows)) {
                    $this->bulkInsert('plan_config_options', $planConfigRows);
                    $summary['plan_config_links_created'] = count($planConfigRows);
                }

                /*
                 * Configuration values.
                 */
                $configValueRows = [];
                $configValueSeen = [];

                foreach ($productsByPid as $product) {
                    $configOptions = $this->normalizeList(
                        $product['configoptions']['configoption'] ?? []
                    );

                    foreach ($configOptions as $configOption) {
                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId = (int) ($configOption['id'] ?? 0);

                        if (
                            $whmcsConfigId <= 0 ||
                            !isset($configs[$whmcsConfigId])
                        ) {
                            continue;
                        }

                        $localConfigId = $configs[$whmcsConfigId]->id;
                        $options = $this->normalizeList(
                            $configOption['options']['option'] ?? []
                        );

                        foreach ($options as $option) {
                            if (!is_array($option)) {
                                continue;
                            }

                            $whmcsOptionId = (int) ($option['id'] ?? 0);

                            if ($whmcsOptionId <= 0) {
                                continue;
                            }

                            $uniqueKey = $localConfigId . ':' . $whmcsOptionId;

                            if (isset($configValueSeen[$uniqueKey])) {
                                continue;
                            }

                            $configValueRows[] = [
                                'config_option_id' => $localConfigId,
                                'whmcs_option_id' => $whmcsOptionId,
                                'name' => $option['name'] ?? '',
                                'raw_name' => $option['rawName'] ?? ($option['name'] ?? null),
                                'sort_order' => 0,
                                'is_active' => 1,
                                'created_at' => $timestamp,
                                'updated_at' => $timestamp,
                            ];

                            $configValueSeen[$uniqueKey] = true;
                        }
                    }
                }

                if (!empty($configValueRows)) {
                    $this->bulkInsert('config_option_values', $configValueRows);
                    $summary['config_values_created'] = count($configValueRows);
                }

                /*
                 * Configuration value lookup.
                 */
                $configValues = DB::table('config_option_values')
                    ->get([
                        'id',
                        'config_option_id',
                        'whmcs_option_id',
                    ])
                    ->mapWithKeys(static function ($row) {
                        return [
                            $row->config_option_id . ':' . $row->whmcs_option_id => $row,
                        ];
                    });

                /*
                 * Configuration value pricing follows the same rule as plan
                 * pricing: USD comes from WHMCS; other active currencies are
                 * calculated from the WHMCS currency rate.
                 */
                $configPriceRows = [];
                $configPriceSeen = [];

                foreach ($productsByPid as $product) {
                    $configOptions = $this->normalizeList(
                        $product['configoptions']['configoption'] ?? []
                    );

                    foreach ($configOptions as $configOption) {
                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId = (int) ($configOption['id'] ?? 0);

                        if (
                            $whmcsConfigId <= 0 ||
                            !isset($configs[$whmcsConfigId])
                        ) {
                            continue;
                        }

                        $localConfigId = $configs[$whmcsConfigId]->id;
                        $options = $this->normalizeList(
                            $configOption['options']['option'] ?? []
                        );

                        foreach ($options as $option) {
                            if (!is_array($option)) {
                                continue;
                            }

                            $whmcsOptionId = (int) ($option['id'] ?? 0);

                            if ($whmcsOptionId <= 0) {
                                continue;
                            }

                            $valueKey = $localConfigId . ':' . $whmcsOptionId;

                            if (!isset($configValues[$valueKey])) {
                                continue;
                            }

                            $localValueId = $configValues[$valueKey]->id;
                            $usdPricing = $this->getCurrencyPricingBlock(
                                $option['pricing'] ?? [],
                                'USD'
                            );

                            if (empty($usdPricing)) {
                                continue;
                            }

                            foreach ($currencies as $currencyCode => $currency) {
                                $rate = is_numeric($currency->exchange_rate)
                                    ? (float) $currency->exchange_rate
                                    : null;

                                if ($currencyCode === 'USD') {
                                    $rate = $rate !== null && $rate > 0 ? $rate : 1.0;
                                }

                                foreach ($billingCycleCodes as $cycleCode) {
                                    $cycle = $billingCycles[$cycleCode];
                                    $usdPrice = $this->getAvailablePrice(
                                        $usdPricing[$cycleCode] ?? null
                                    );

                                    $available =
                                        $usdPrice !== null &&
                                        $rate !== null &&
                                        $rate > 0;

                                    $price = $available
                                        ? ($currencyCode === 'USD'
                                            ? round($usdPrice, 2)
                                            : round($usdPrice * $rate, 2))
                                        : null;

                                    $setupFeeKey = $setupFeeKeys[$cycleCode] ?? null;
                                    $usdSetupFee = $setupFeeKey !== null
                                        ? $this->getNonNegativeNumber($usdPricing[$setupFeeKey] ?? null)
                                        : 0.00;

                                    $setupFee = $currencyCode === 'USD'
                                        ? $usdSetupFee
                                        : ($rate !== null && $rate > 0
                                            ? round($usdSetupFee * $rate, 2)
                                            : 0.00);

                                    $priceKey =
                                        $localValueId . ':' .
                                        $currency->id . ':' .
                                        $cycle->id;

                                    if (isset($configPriceSeen[$priceKey])) {
                                        continue;
                                    }

                                    $configPriceSeen[$priceKey] = true;

                                    $configPriceRows[] = [
                                        'config_option_value_id' => $localValueId,
                                        'currency_id' => $currency->id,
                                        'billing_cycle_id' => $cycle->id,
                                        'price' => $price,
                                        'setup_fee' => round($setupFee, 2),
                                        'is_available' => $available ? 1 : 0,
                                        'created_at' => $timestamp,
                                        'updated_at' => $timestamp,
                                    ];
                                }
                            }
                        }
                    }
                }

                if (!empty($configPriceRows)) {
                    $this->bulkInsert('config_value_prices', $configPriceRows);
                    $summary['config_value_prices_created'] = count($configPriceRows);
                }
            });

            DB::table('whmcs_sync_logs')->insert([
                'sync_type' => 'products',
                'status' => 'success',
                'records_received' => $summary['products_received'],
                'records_created' => $summary['plans_created'],
                'records_updated' => $summary['plans_updated'],
                'records_failed' => 0,
                'error_message' => null,
                'started_at' => $startedAt,
                'finished_at' => now(),
                'created_at' => now(),
            ]);

            return response()->json([
                'ok' => true,
                'message' => 'WHMCS products synchronized successfully.',
                'summary' => $summary,
            ]);
        } catch (Throwable $e) {
            Log::error('WHMCS product synchronization failed.', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'WHMCS synchronization failed.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Fetch GetProducts from WHMCS.
     */
    private function fetchProductsFromWhmcs(): array
    {
        $response = Http::asForm()
            ->connectTimeout(5)
            ->timeout(12)
            ->post(config('services.product_api.url'), [
                'identifier' => config('services.product_api.id'),
                'secret' => config('services.product_api.secret'),
                'responsetype' => 'json',
                'action' => 'GetProducts',
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException(
                'WHMCS GetProducts returned HTTP status ' . $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new \RuntimeException('WHMCS GetProducts returned invalid JSON.');
        }

        if (($data['result'] ?? '') !== 'success') {
            throw new \RuntimeException(
                'WHMCS GetProducts error: ' .
                ($data['message'] ?? 'Unknown error')
            );
        }

        $products = $data['products']['product'] ?? [];

        if (isset($products['pid']) && !isset($products[0])) {
            $products = [$products];
        }

        if (!is_array($products) || empty($products)) {
            throw new \RuntimeException('WHMCS GetProducts returned no products.');
        }

        return array_values(array_filter(
            $products,
            static fn ($product): bool => is_array($product)
        ));
    }

    /**
     * Fetch GetCurrencies from WHMCS.
     */
    private function fetchCurrenciesFromWhmcs(): array
    {
        $response = Http::asForm()
            ->connectTimeout(5)
            ->timeout(12)
            ->post(config('services.system_api.url'), [
                'identifier' => config('services.system_api.id'),
                'secret' => config('services.system_api.secret'),
                'action' => 'GetCurrencies',
                'responsetype' => 'json',
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException(
                'WHMCS GetCurrencies returned HTTP status ' . $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new \RuntimeException('WHMCS GetCurrencies returned invalid JSON.');
        }

        if (($data['result'] ?? '') !== 'success') {
            throw new \RuntimeException(
                'WHMCS GetCurrencies error: ' .
                ($data['message'] ?? 'Unknown error')
            );
        }

        $currencies = $data['currencies']['currency'] ?? [];

        if (isset($currencies['code']) && !isset($currencies[0])) {
            $currencies = [$currencies];
        }

        if (!is_array($currencies) || empty($currencies)) {
            throw new \RuntimeException('WHMCS GetCurrencies returned no currencies.');
        }

        return array_values(array_filter(
            $currencies,
            static fn ($currency): bool => is_array($currency)
        ));
    }

    /**
     * Build local currency rows from WHMCS.
     */
    private function prepareCurrencyRows(
        array $whmcsCurrencies,
        $existingCurrencies,
        $timestamp
    ): array {
        $rows = [];

        foreach ($whmcsCurrencies as $currency) {
            $whmcsId = (int) ($currency['id'] ?? 0);
            $code = strtoupper(trim((string) ($currency['code'] ?? '')));

            if ($whmcsId <= 0 || strlen($code) !== 3) {
                continue;
            }

            $existing = $existingCurrencies->get($code);

            $rate = isset($currency['rate']) && is_numeric($currency['rate'])
                ? (float) $currency['rate']
                : null;

            $rows[$code] = [
                'whmcs_currency_id' => $whmcsId,
                'code' => $code,
                'name' => $existing?->name ?: $code,
                'symbol' => isset($currency['prefix'])
                    ? trim((string) $currency['prefix'])
                    : null,
                'suffix' => isset($currency['suffix'])
                    ? trim((string) $currency['suffix'])
                    : null,
                'whmcs_format' => isset($currency['format']) && is_numeric($currency['format'])
                    ? (int) $currency['format']
                    : null,
                'exchange_rate' => $rate,
                'decimal_places' => 2,
                'is_active' => 1,
                'is_default' => (int) ($existing?->is_default ?? 0),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        if (empty($rows)) {
            throw new \RuntimeException('No valid currencies could be prepared from WHMCS.');
        }

        return $rows;
    }

    /**
     * Apply currency rows while preserving local default selection.
     */
    private function applyCurrencyRows(array $currencyRows, $timestamp): array
    {
        $codes = array_keys($currencyRows);

        $existingLookup = DB::table('currencies')
            ->whereIn('code', $codes)
            ->pluck('code')
            ->mapWithKeys(static fn ($code) => [(string) $code => true])
            ->all();

        DB::table('currencies')->update([
            'is_active' => 0,
            'updated_at' => $timestamp,
        ]);

        DB::table('currencies')->upsert(
            array_values($currencyRows),
            ['code'],
            [
                'whmcs_currency_id',
                'name',
                'symbol',
                'suffix',
                'whmcs_format',
                'exchange_rate',
                'decimal_places',
                'is_active',
                'updated_at',
            ]
        );

        $defaultExists = DB::table('currencies')
            ->where('is_active', 1)
            ->where('is_default', 1)
            ->exists();

        if (!$defaultExists) {
            $fallbackCode = array_key_first($currencyRows);

            DB::table('currencies')->update([
                'is_default' => 0,
            ]);

            if ($fallbackCode !== null) {
                DB::table('currencies')
                    ->where('code', $fallbackCode)
                    ->update([
                        'is_default' => 1,
                        'updated_at' => $timestamp,
                    ]);
            }
        }

        $defaultCode = DB::table('currencies')
            ->where('is_active', 1)
            ->where('is_default', 1)
            ->value('code');

        $created = count(array_diff_key($currencyRows, $existingLookup));

        return [
            'created' => $created,
            'updated' => count($currencyRows) - $created,
            'active_count' => count($currencyRows),
            'default_code' => $defaultCode,
        ];
    }

    /**
     * Return a currency-specific pricing block from WHMCS pricing data.
     */
    private function getCurrencyPricingBlock($pricing, string $currencyCode): array
    {
        if (!is_array($pricing) || empty($pricing)) {
            return [];
        }

        $target = strtoupper($currencyCode);

        foreach ($pricing as $code => $currencyData) {
            if (
                strtoupper(trim((string) $code)) === $target &&
                is_array($currencyData)
            ) {
                return $currencyData;
            }
        }

        return [];
    }

    /**
     * Convert a WHMCS price to a non-negative float; WHMCS uses -1 for
     * unavailable billing cycles.
     */
    private function getAvailablePrice($value): ?float
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return null;
        }

        $value = (float) $value;

        return $value >= 0 ? $value : null;
    }

    /**
     * Read a setup fee safely.
     */
    private function getNonNegativeNumber($value): float
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            return 0.00;
        }

        $value = (float) $value;

        return $value >= 0 ? $value : 0.00;
    }

    /**
     * Bulk insert helper.
     */
    private function bulkInsert(
        string $table,
        array $rows,
        int $chunkSize = 500
    ): void {
        if (empty($rows)) {
            return;
        }

        foreach (array_chunk($rows, $chunkSize) as $chunk) {
            DB::table($table)->insert($chunk);
        }
    }

    /**
     * Normalize WHMCS nested list/object responses.
     */
    private function normalizeList($value): array
    {
        if (!is_array($value)) {
            return [];
        }

        if (isset($value['option']) && is_array($value['option'])) {
            $value = $value['option'];
        }

        if (isset($value['id']) && !isset($value[0])) {
            return [$value];
        }

        return array_values($value);
    }

    /**
     * Extract group slug from the WHMCS product store URL.
     */
    private function extractGroupSlug(?string $productUrl, int $gid): string
    {
        if ($productUrl) {
            $path = parse_url($productUrl, PHP_URL_PATH);

            $segments = array_values(array_filter(
                explode('/', trim($path ?? '', '/'))
            ));

            if (
                isset($segments[0]) &&
                $segments[0] === 'store' &&
                isset($segments[1]) &&
                $segments[1] !== ''
            ) {
                return $segments[1];
            }
        }

        return 'group-' . $gid;
    }

    /**
     * Slug fallback when WHMCS does not provide one.
     */
    private function makeSlug(string $value): string
    {
        $slug = strtolower(trim(
            preg_replace('/[^a-zA-Z0-9]+/', '-', $value),
            '-'
        ));

        return $slug !== '' ? $slug : 'product';
    }

    /**
     * Boolean normalization for WHMCS flags.
     */
    private function toBoolean($value): int
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }

        return in_array(
            strtolower(trim((string) $value)),
            ['1', 'true', 'yes', 'on'],
            true
        ) ? 1 : 0;
    }


}
