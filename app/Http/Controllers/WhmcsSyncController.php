<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhmcsSyncController extends Controller
{
    public function syncCurrencies(Request $request)
    {
        $startedAt = now();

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
                $existingCurrencies
            );

            $summary = DB::transaction(function () use ($currencyRows) {
                return $this->applyCurrencyRows($currencyRows);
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
            Log::error(
                'WHMCS currency synchronization failed.',
                [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]
            );

            return response()->json([
                'ok' => false,
                'message' => 'WHMCS currency synchronization failed.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function syncPlans(Request $request)
    {
        $startedAt = now();

        $summary = [
            'products_received' => 0,

            'groups_created' => 0,

            'plans_created' => 0,

            'prices_created' => 0,

            'features_created' => 0,

            'config_options_created' => 0,
            'config_values_created' => 0,
            'plan_config_links_created' => 0,
            'config_value_prices_created' => 0,
        ];

        try {

            /*
             * =====================================================
             * 1. FETCH PRODUCTS FROM WHMCS
             * =====================================================
             */

            $response = Http::asForm()
                ->timeout(15)
                ->retry(1, 500)
                ->post(config('services.product_api.url'), [
                    'identifier' => config('services.product_api.id'),
                    'secret' => config('services.product_api.secret'),
                    'responsetype' => 'json',
                    'action' => 'GetProducts',
                ]);

            if (!$response->successful()) {
                throw new \RuntimeException(
                    'WHMCS API returned HTTP status ' .
                    $response->status()
                );
            }

            $data = $response->json();

            if (!is_array($data)) {
                throw new \RuntimeException(
                    'WHMCS returned an invalid JSON response.'
                );
            }

            if (($data['result'] ?? '') !== 'success') {
                throw new \RuntimeException(
                    'WHMCS API error: ' .
                    ($data['message'] ?? 'Unknown error')
                );
            }

            $products = $data['products']['product'] ?? [];

            /*
             * Handle the case where WHMCS returns a single product
             * object instead of a numerically indexed array.
             */
            if (
                isset($products['pid']) &&
                !isset($products[0])
            ) {
                $products = [$products];
            }

            if (!is_array($products) || empty($products)) {
                throw new \RuntimeException(
                    'WHMCS returned no products.'
                );
            }

            $summary['products_received'] = count($products);


            /*
             * =====================================================
             * 2. PREPARE STATIC LOOKUPS
             * =====================================================
             *
             * These are loaded ONCE.
             * We never query currencies/billing cycles inside
             * the product loops.
             */

            $billingCycles = DB::table('billing_cycles')
                ->get([
                    'id',
                    'code',
                    'months',
                ])
                ->keyBy('code');


            /*
             * Required WHMCS billing-cycle setup-fee mapping.
             */
            $setupFeeKeys = [
                'monthly' => 'msetupfee',
                'quarterly' => 'qsetupfee',
                'semiannually' => 'ssetupfee',
                'annually' => 'asetupfee',
                'biennially' => 'bsetupfee',
                'triennially' => 'tsetupfee',
            ];

            $billingCycleCodes = [
                'monthly',
                'quarterly',
                'semiannually',
                'annually',
                'biennially',
                'triennially',
            ];


            /*
             * =====================================================
             * 3. PREPARE PLAN GROUPS
             * =====================================================
             *
             * GetProducts gives us gid, but not the friendly group
             * name in the response we are using.
             *
             * Therefore we derive the group slug/name from:
             *
             * /store/shared-hosting/starter
             *              ^
             */

            $groupRows = [];
            $groupSeen = [];

            foreach ($products as $product) {

                if (!is_array($product)) {
                    continue;
                }

                $gid = (int) ($product['gid'] ?? 0);

                if ($gid <= 0 || isset($groupSeen[$gid])) {
                    continue;
                }

                $groupSlug = $this->extractGroupSlug(
                    $product['product_url'] ?? null,
                    $gid
                );

                $groupName = ucwords(
                    str_replace('-', ' ', $groupSlug)
                );

                $groupRows[] = [
                    'whmcs_gid' => $gid,
                    'name' => $groupName,
                    'slug' => $groupSlug,
                    'description' => null,
                    'image' => null,
                    'sort_order' => 0,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $groupSeen[$gid] = true;
            }


            /*
             * =====================================================
             * 4. PREPARE PLANS
             * =====================================================
             */

            $planRows = [];

            foreach ($products as $product) {

                if (!is_array($product)) {
                    continue;
                }

                $pid = (int) ($product['pid'] ?? 0);
                $gid = (int) ($product['gid'] ?? 0);

                if ($pid <= 0 || $gid <= 0) {
                    continue;
                }

                $name = trim(
                    (string) ($product['name'] ?? 'Product')
                );

                $slug = trim(
                    (string) ($product['slug'] ?? '')
                );

                if ($slug === '') {
                    $slug = $this->makeSlug($name);
                }

                $planRows[] = [
                    'whmcs_pid' => $pid,
                    'plan_group_id' => null,

                    'name' => $name,
                    'slug' => $slug,

                    'product_url' =>
                        $product['product_url'] ?? null,

                    'type' =>
                        $product['type'] ?? null,

                    'module' =>
                        $product['module'] ?? null,

                    'pay_type' =>
                        $product['paytype'] ?? null,

                    'allow_quantity' =>
                        $this->toBoolean(
                            $product['allowqty'] ?? 0
                        ),

                    'quantity_available' =>
                        isset(
                            $product['quantity_available']
                        )
                            ? (int) $product[
                                'quantity_available'
                            ]
                            : null,

                    'short_description' => null,

                    'description' =>
                        $product['description'] ?? null,

                    'image' => null,

                    'is_featured' => 0,
                    'is_active' => 1,
                    'sort_order' => 0,

                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }


            /*
             * =====================================================
             * 5. FETCH + PREPARE CURRENCIES FROM WHMCS
             * =====================================================
             *
             * WHMCS is the source of truth for the currency catalogue.
             * The rate from WHMCS is stored in our exchange_rate column.
             *
             * GetCurrencies does not provide a friendly currency name,
             * so existing local names are preserved; a brand-new code
             * temporarily uses its code as the name without hardcoding.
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
                $existingCurrencies
            );


            /*
             * =====================================================
             * 6. TRANSACTION
             * =====================================================
             *
             * IMPORTANT:
             *
             * We DO NOT use TRUNCATE.
             *
             * DELETE is transaction-safe with InnoDB.
             *
             * If anything fails:
             *     rollback
             *     previous DB remains intact.
             */

            DB::transaction(function () use (
                $groupRows,
                &$planRows,
                $products,
                $currencyRows,
                $billingCycles,
                $billingCycleCodes,
                $setupFeeKeys,
                &$summary
            ) {

                /*
                 * -------------------------------------------------
                 * 6A. Synchronize currency catalogue
                 * -------------------------------------------------
                 */

                $this->applyCurrencyRows($currencyRows);

                /*
                 * Reload currency lookup after synchronization.
                 */
                $currencies = DB::table('currencies')
                    ->get([
                        'id',
                        'code',
                    ])
                    ->keyBy('code');

                /*
                 * -------------------------------------------------
                 * 6B. Remove existing WHMCS-owned data
                 * -------------------------------------------------
                 */

                DB::table('config_value_prices')->delete();

                DB::table('config_option_values')->delete();

                DB::table('plan_config_options')->delete();

                DB::table('plan_features')->delete();

                DB::table('plan_prices')->delete();

                DB::table('config_options')->delete();

                DB::table('plans')->delete();

                DB::table('plan_groups')->delete();


                /*
                 * -------------------------------------------------
                 * 6B. Insert groups
                 * -------------------------------------------------
                 */

                if (!empty($groupRows)) {

                    $this->bulkInsert(
                        'plan_groups',
                        $groupRows
                    );

                    $summary['groups_created'] =
                        count($groupRows);
                }

                /*
                 * Get local group IDs.
                 */
                $groups = DB::table('plan_groups')
                    ->get([
                        'id',
                        'whmcs_gid',
                    ])
                    ->keyBy('whmcs_gid');


                /*
                 * -------------------------------------------------
                 * 6C. Add plan_group_id to prepared plan rows
                 * -------------------------------------------------
                 */

                foreach ($planRows as &$planRow) {

                    /*
                     * Find original product by pid.
                     */
                    $product = $this->findProduct(
                        $products,
                        (int) $planRow['whmcs_pid']
                    );

                    if (!$product) {
                        continue;
                    }

                    $gid = (int) ($product['gid'] ?? 0);

                    $planRow['plan_group_id'] =
                        $groups[$gid]->id ?? null;
                }

                unset($planRow);


                /*
                 * Remove invalid plans.
                 */
                $planRows = array_values(
                    array_filter(
                        $planRows,
                        static function ($row) {
                            return !empty(
                                $row['plan_group_id']
                            );
                        }
                    )
                );


                /*
                 * -------------------------------------------------
                 * 6D. Bulk insert plans
                 * -------------------------------------------------
                 */

                if (!empty($planRows)) {

                    $this->bulkInsert(
                        'plans',
                        $planRows
                    );

                    $summary['plans_created'] =
                        count($planRows);
                }


                /*
                 * Get local plan IDs.
                 *
                 * whmcs_pid → local plan id
                 */
                $plans = DB::table('plans')
                    ->get([
                        'id',
                        'whmcs_pid',
                    ])
                    ->keyBy('whmcs_pid');


                /*
                 * =================================================
                 * 7. PREPARE ALL PRICES
                 * =================================================
                 */

                $priceRows = [];

                foreach ($products as $product) {

                    if (!is_array($product)) {
                        continue;
                    }

                    $pid = (int) ($product['pid'] ?? 0);

                    if (
                        $pid <= 0 ||
                        !isset($plans[$pid])
                    ) {
                        continue;
                    }

                    $pricing =
                        $product['pricing'] ?? [];

                    if (!is_array($pricing)) {
                        continue;
                    }

                    foreach ($pricing as $currencyCode => $currencyData) {

                        if (!is_array($currencyData)) {
                            continue;
                        }

                        $currencyCode = strtoupper(
                            trim((string) $currencyCode)
                        );

                        if (
                            !isset(
                                $currencies[$currencyCode]
                            )
                        ) {
                            continue;
                        }

                        $currencyId =
                            $currencies[$currencyCode]->id;

                        foreach (
                            $billingCycleCodes
                            as $cycleCode
                        ) {

                            if (
                                !array_key_exists(
                                    $cycleCode,
                                    $currencyData
                                )
                            ) {
                                continue;
                            }

                            $rawPrice =
                                $currencyData[$cycleCode];

                            $price =
                                is_numeric($rawPrice)
                                    ? (float) $rawPrice
                                    : null;

                            /*
                             * WHMCS uses -1.00 to indicate
                             * an unavailable billing cycle.
                             */
                            $isAvailable =
                                $price !== null &&
                                $price >= 0;

                            if (!$isAvailable) {
                                $price = null;
                            }

                            if (
                                !isset(
                                    $billingCycles[$cycleCode]
                                )
                            ) {
                                continue;
                            }

                            $billingCycleId =
                                $billingCycles[
                                    $cycleCode
                                ]->id;

                            $setupFeeKey =
                                $setupFeeKeys[
                                    $cycleCode
                                ] ?? null;

                            $setupFee =
                                $setupFeeKey &&
                                isset(
                                    $currencyData[
                                        $setupFeeKey
                                    ]
                                )
                                    ? (float) $currencyData[
                                        $setupFeeKey
                                    ]
                                    : 0.00;

                            $priceRows[] = [
                                'plan_id' =>
                                    $plans[$pid]->id,

                                'currency_id' =>
                                    $currencyId,

                                'billing_cycle_id' =>
                                    $billingCycleId,

                                'price' => $price,

                                'setup_fee' =>
                                    $setupFee,

                                /*
                                 * Keep derived marketing
                                 * discount calculation at 0
                                 * for this first sync.
                                 *
                                 * We can add proper discount
                                 * logic later.
                                 */
                                'discount_percentage' => 0,

                                'is_available' =>
                                    $isAvailable ? 1 : 0,

                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                    }
                }


                /*
                 * -------------------------------------------------
                 * 7B. Bulk insert prices
                 * -------------------------------------------------
                 */

                if (!empty($priceRows)) {

                    $this->bulkInsert(
                        'plan_prices',
                        $priceRows
                    );

                    $summary['prices_created'] =
                        count($priceRows);
                }


                /*
                 * =================================================
                 * 8. FEATURES
                 * =================================================
                 */

                $featureRows = [];

                foreach ($products as $product) {

                    if (!is_array($product)) {
                        continue;
                    }

                    $pid = (int) ($product['pid'] ?? 0);

                    if (
                        $pid <= 0 ||
                        !isset($plans[$pid])
                    ) {
                        continue;
                    }

                    $description =
                        (string) (
                            $product['description'] ?? ''
                        );

                    if (
                        trim($description) === ''
                    ) {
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
                            preg_replace(
                                '/\s+/',
                                ' ',
                                $feature
                            )
                        );

                        if ($feature === '') {
                            continue;
                        }

                        $featureRows[] = [
                            'plan_id' =>
                                $plans[$pid]->id,

                            /*
                             * Current table has name/value.
                             * Keep the complete display feature
                             * in name for now.
                             */
                            'name' => $feature,
                            'value' => null,

                            'sort_order' => $sortOrder++,

                            'is_highlighted' => 0,
                            'is_active' => 1,

                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($featureRows)) {

                    $this->bulkInsert(
                        'plan_features',
                        $featureRows
                    );

                    $summary['features_created'] =
                        count($featureRows);
                }


                /*
                 * =================================================
                 * 9. CONFIG OPTIONS
                 * =================================================
                 */

                $configRows = [];
                $configSeen = [];

                foreach ($products as $product) {

                    if (!is_array($product)) {
                        continue;
                    }

                    $configOptions =
                        $this->normalizeList(
                            $product[
                                'configoptions'
                            ]['configoption']
                            ?? []
                        );

                    foreach ($configOptions as $configOption) {

                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId =
                            (int) (
                                $configOption['id']
                                ?? 0
                            );

                        if (
                            $whmcsConfigId <= 0 ||
                            isset(
                                $configSeen[
                                    $whmcsConfigId
                                ]
                            )
                        ) {
                            continue;
                        }

                        $configRows[] = [
                            'whmcs_config_id' =>
                                $whmcsConfigId,

                            'name' =>
                                $configOption['name']
                                ?? 'Configuration',

                            'type' =>
                                isset(
                                    $configOption['type']
                                )
                                    ? (string)
                                    $configOption['type']
                                    : null,

                            /*
                             * We are not guessing from the
                             * WHMCS "required" string yet.
                             */
                            'is_required' => 0,

                            'is_active' => 1,
                            'sort_order' => 0,

                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $configSeen[
                            $whmcsConfigId
                        ] = true;
                    }
                }

                if (!empty($configRows)) {

                    $this->bulkInsert(
                        'config_options',
                        $configRows
                    );

                    $summary['config_options_created'] =
                        count($configRows);
                }


                /*
                 * Get local config-option IDs.
                 *
                 * WHMCS config ID → local ID
                 */
                $configs = DB::table('config_options')
                    ->get([
                        'id',
                        'whmcs_config_id',
                    ])
                    ->keyBy('whmcs_config_id');


                /*
                 * =================================================
                 * 10. LINK PLANS TO CONFIG OPTIONS
                 * =================================================
                 */

                $planConfigRows = [];
                $planConfigSeen = [];

                foreach ($products as $product) {

                    if (!is_array($product)) {
                        continue;
                    }

                    $pid =
                        (int) ($product['pid'] ?? 0);

                    if (
                        $pid <= 0 ||
                        !isset($plans[$pid])
                    ) {
                        continue;
                    }

                    $configOptions =
                        $this->normalizeList(
                            $product[
                                'configoptions'
                            ]['configoption']
                            ?? []
                        );

                    foreach ($configOptions as $configOption) {

                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId =
                            (int) (
                                $configOption['id']
                                ?? 0
                            );

                        if (
                            $whmcsConfigId <= 0 ||
                            !isset(
                                $configs[
                                    $whmcsConfigId
                                ]
                            )
                        ) {
                            continue;
                        }

                        $localConfigId =
                            $configs[
                                $whmcsConfigId
                            ]->id;

                        $uniqueKey =
                            $pid . ':' .
                            $localConfigId;

                        if (
                            isset(
                                $planConfigSeen[
                                    $uniqueKey
                                ]
                            )
                        ) {
                            continue;
                        }

                        $planConfigRows[] = [
                            'plan_id' =>
                                $plans[$pid]->id,

                            'config_option_id' =>
                                $localConfigId,

                            'is_required' => 0,

                            'sort_order' => 0,

                            'created_at' => now(),
                            'updated_at' => now(),
                        ];

                        $planConfigSeen[
                            $uniqueKey
                        ] = true;
                    }
                }

                if (!empty($planConfigRows)) {

                    $this->bulkInsert(
                        'plan_config_options',
                        $planConfigRows
                    );

                    $summary[
                        'plan_config_links_created'
                    ] = count($planConfigRows);
                }


                /*
                 * =================================================
                 * 11. CONFIGURATION OPTION VALUES
                 * =================================================
                 */

                $configValueRows = [];
                $configValueSeen = [];

                foreach ($products as $product) {

                    if (!is_array($product)) {
                        continue;
                    }

                    $configOptions =
                        $this->normalizeList(
                            $product[
                                'configoptions'
                            ]['configoption']
                            ?? []
                        );

                    foreach ($configOptions as $configOption) {

                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId =
                            (int) (
                                $configOption['id']
                                ?? 0
                            );

                        if (
                            $whmcsConfigId <= 0 ||
                            !isset(
                                $configs[
                                    $whmcsConfigId
                                ]
                            )
                        ) {
                            continue;
                        }

                        $localConfigId =
                            $configs[
                                $whmcsConfigId
                            ]->id;

                        $options =
                            $this->normalizeList(
                                $configOption[
                                    'options'
                                ]['option']
                                ?? []
                            );

                        foreach ($options as $option) {

                            if (!is_array($option)) {
                                continue;
                            }

                            $whmcsOptionId =
                                (int) (
                                    $option['id']
                                    ?? 0
                                );

                            if (
                                $whmcsOptionId <= 0
                            ) {
                                continue;
                            }

                            $uniqueKey =
                                $localConfigId . ':' .
                                $whmcsOptionId;

                            if (
                                isset(
                                    $configValueSeen[
                                        $uniqueKey
                                    ]
                                )
                            ) {
                                continue;
                            }

                            $configValueRows[] = [
                                'config_option_id' =>
                                    $localConfigId,

                                'whmcs_option_id' =>
                                    $whmcsOptionId,

                                'name' =>
                                    $option['name']
                                    ?? '',

                                'raw_name' =>
                                    $option['rawName']
                                    ?? (
                                        $option['name']
                                        ?? null
                                    ),

                                'sort_order' => 0,
                                'is_active' => 1,

                                'created_at' => now(),
                                'updated_at' => now(),
                            ];

                            $configValueSeen[
                                $uniqueKey
                            ] = true;
                        }
                    }
                }

                if (!empty($configValueRows)) {

                    $this->bulkInsert(
                        'config_option_values',
                        $configValueRows
                    );

                    $summary[
                        'config_values_created'
                    ] = count($configValueRows);
                }


                /*
                 * Get local config value IDs.
                 */
                $configValues =
                    DB::table(
                        'config_option_values'
                    )
                    ->get([
                        'id',
                        'config_option_id',
                        'whmcs_option_id',
                    ])
                    ->mapWithKeys(
                        function ($row) {
                            return [
                                $row->config_option_id .
                                ':' .
                                $row->whmcs_option_id
                                => $row,
                            ];
                        }
                    );


                /*
                 * =================================================
                 * 12. CONFIG VALUE PRICES
                 * =================================================
                 *
                 * The WHMCS response includes pricing under each
                 * option value.
                 */
                $configPriceRows = [];
                $configPriceSeen = [];

                foreach ($products as $product) {

                    if (!is_array($product)) {
                        continue;
                    }

                    $configOptions =
                        $this->normalizeList(
                            $product[
                                'configoptions'
                            ]['configoption']
                            ?? []
                        );

                    foreach ($configOptions as $configOption) {

                        if (!is_array($configOption)) {
                            continue;
                        }

                        $whmcsConfigId =
                            (int) (
                                $configOption['id']
                                ?? 0
                            );

                        if (
                            $whmcsConfigId <= 0 ||
                            !isset(
                                $configs[
                                    $whmcsConfigId
                                ]
                            )
                        ) {
                            continue;
                        }

                        $localConfigId =
                            $configs[
                                $whmcsConfigId
                            ]->id;

                        $options =
                            $this->normalizeList(
                                $configOption[
                                    'options'
                                ]['option']
                                ?? []
                            );

                        foreach ($options as $option) {

                            if (!is_array($option)) {
                                continue;
                            }

                            $whmcsOptionId =
                                (int) (
                                    $option['id']
                                    ?? 0
                                );

                            if (
                                $whmcsOptionId <= 0
                            ) {
                                continue;
                            }

                            $valueKey =
                                $localConfigId .
                                ':' .
                                $whmcsOptionId;

                            if (
                                !isset(
                                    $configValues[
                                        $valueKey
                                    ]
                                )
                            ) {
                                continue;
                            }

                            $localValueId =
                                $configValues[
                                    $valueKey
                                ]->id;

                            $optionPricing =
                                $option['pricing']
                                ?? [];

                            if (
                                !is_array(
                                    $optionPricing
                                )
                            ) {
                                continue;
                            }

                            foreach (
                                $optionPricing
                                as $currencyCode =>
                                $currencyData
                            ) {

                                if (
                                    !is_array(
                                        $currencyData
                                    )
                                ) {
                                    continue;
                                }

                                $currencyCode =
                                    strtoupper(
                                        trim(
                                            (string)
                                            $currencyCode
                                        )
                                    );

                                if (
                                    !isset(
                                        $currencies[
                                            $currencyCode
                                        ]
                                    )
                                ) {
                                    continue;
                                }

                                $currencyId =
                                    $currencies[
                                        $currencyCode
                                    ]->id;

                                foreach (
                                    $billingCycleCodes
                                    as $cycleCode
                                ) {

                                    if (
                                        !array_key_exists(
                                            $cycleCode,
                                            $currencyData
                                        )
                                    ) {
                                        continue;
                                    }

                                    $rawPrice =
                                        $currencyData[
                                            $cycleCode
                                        ];

                                    $price =
                                        is_numeric(
                                            $rawPrice
                                        )
                                            ? (float)
                                            $rawPrice
                                            : null;

                                    $available =
                                        $price !== null &&
                                        $price >= 0;

                                    if (
                                        !$available
                                    ) {
                                        $price = null;
                                    }

                                    if (
                                        !isset(
                                            $billingCycles[
                                                $cycleCode
                                            ]
                                        )
                                    ) {
                                        continue;
                                    }

                                    $setupFeeKey =
                                        $setupFeeKeys[
                                            $cycleCode
                                        ] ?? null;

                                    $setupFee =
                                        $setupFeeKey &&
                                        isset(
                                            $currencyData[
                                                $setupFeeKey
                                            ]
                                        )
                                            ? (float)
                                            $currencyData[
                                                $setupFeeKey
                                            ]
                                            : 0.00;

                                    /*
                                     * The same WHMCS configuration value can be
                                     * attached to multiple products. Our schema stores
                                     * its price once per value + currency + billing cycle.
                                     *
                                     * Prevent duplicate rows before the bulk INSERT so
                                     * uq_config_value_prices is never violated.
                                     */
                                    $billingCycleId =
                                        $billingCycles[
                                            $cycleCode
                                        ]->id;

                                    $priceKey =
                                        $localValueId . ':' .
                                        $currencyId . ':' .
                                        $billingCycleId;

                                    if (
                                        isset(
                                            $configPriceSeen[
                                                $priceKey
                                            ]
                                        )
                                    ) {
                                        continue;
                                    }

                                    $configPriceSeen[
                                        $priceKey
                                    ] = true;

                                    $configPriceRows[] = [
                                        'config_option_value_id' =>
                                            $localValueId,

                                        'currency_id' =>
                                            $currencyId,

                                        'billing_cycle_id' =>
                                            $billingCycleId,

                                        'price' => $price,

                                        'setup_fee' =>
                                            $setupFee,

                                        'is_available' =>
                                            $available
                                                ? 1
                                                : 0,

                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ];
                                }
                            }
                        }
                    }
                }


                /*
                 * -------------------------------------------------
                 * 12B. Bulk insert configuration pricing
                 * -------------------------------------------------
                 */

                if (!empty($configPriceRows)) {

                    $this->bulkInsert(
                        'config_value_prices',
                        $configPriceRows
                    );

                    $summary[
                        'config_value_prices_created'
                    ] = count(
                        $configPriceRows
                    );
                }
            });


            /*
             * =====================================================
             * 13. WRITE SYNC LOG
             * =====================================================
             */

            DB::table('whmcs_sync_logs')->insert([
                'sync_type' => 'products',
                'status' => 'success',

                'records_received' =>
                    $summary['products_received'],

                'records_created' =>
                    $summary['plans_created'],

                'records_updated' => 0,

                'records_failed' => 0,

                'error_message' => null,

                'started_at' => $startedAt,
                'finished_at' => now(),
                'created_at' => now(),
            ]);


            /*
             * =====================================================
             * 14. RETURN
             * =====================================================
             */

            return response()->json([
                'ok' => true,

                'message' =>
                    'WHMCS products synchronized successfully.',

                'summary' => $summary,
            ]);


        } catch (Throwable $e) {

            Log::error(
                'WHMCS product synchronization failed.',
                [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]
            );

            /*
             * Don't expose the entire SQL query in production.
             */
            return response()->json([
                'ok' => false,

                'message' =>
                    'WHMCS synchronization failed.',

                'error' => $e->getMessage(),
            ], 500);
        }
    }


    /*
     * =========================================================
     * BULK INSERT HELPER
     * =========================================================
     */

    private function bulkInsert(
        string $table,
        array $rows,
        int $chunkSize = 500
    ): void {

        if (empty($rows)) {
            return;
        }

        foreach (
            array_chunk($rows, $chunkSize)
            as $chunk
        ) {
            DB::table($table)->insert($chunk);
        }
    }


    /*
     * =========================================================
     * NORMALIZE WHMCS LIST
     * =========================================================
     *
     * WHMCS can return:
     *
     * [
     *     'option' => [...]
     * ]
     *
     * or directly:
     *
     * [...]
     */

    private function normalizeList($value): array
    {
        if (!is_array($value)) {
            return [];
        }

        if (
            isset($value['option']) &&
            is_array($value['option'])
        ) {
            $value = $value['option'];
        }

        /*
         * If a single associative object is supplied.
         */
        if (
            isset($value['id']) &&
            !isset($value[0])
        ) {
            return [$value];
        }

        return array_values($value);
    }


    /*
     * =========================================================
     * FIND PRODUCT BY WHMCS PID
     * =========================================================
     */

    private function findProduct(
        array $products,
        int $pid
    ): ?array {

        foreach ($products as $product) {

            if (
                is_array($product) &&
                (int) (
                    $product['pid'] ?? 0
                ) === $pid
            ) {
                return $product;
            }
        }

        return null;
    }


    /*
     * =========================================================
     * GROUP SLUG
     * =========================================================
     */

    private function extractGroupSlug(
        ?string $productUrl,
        int $gid
    ): string {

        if ($productUrl) {

            $path = parse_url(
                $productUrl,
                PHP_URL_PATH
            );

            $segments = array_values(
                array_filter(
                    explode(
                        '/',
                        trim($path ?? '', '/')
                    )
                )
            );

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


    /*
     * =========================================================
     * SLUG FALLBACK
     * =========================================================
     */

    private function makeSlug(string $value): string
    {
        $slug = strtolower(
            trim(
                preg_replace(
                    '/[^a-zA-Z0-9]+/',
                    '-',
                    $value
                ),
                '-'
            )
        );

        return $slug !== ''
            ? $slug
            : 'product';
    }


    /*
     * =========================================================
     * FETCH CURRENCIES FROM WHMCS
     * =========================================================
     */

    private function fetchCurrenciesFromWhmcs(): array
    {
        $response = Http::asForm()
            ->timeout(10)
            ->retry(1, 500)
            ->post(config('services.system_api.url'), [
                'identifier' => config('services.system_api.id'),
                'secret' => config('services.system_api.secret'),
                'action' => 'GetCurrencies',
                'responsetype' => 'json',
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException(
                'WHMCS GetCurrencies returned HTTP status ' .
                $response->status()
            );
        }

        $data = $response->json();

        if (!is_array($data)) {
            throw new \RuntimeException(
                'WHMCS GetCurrencies returned invalid JSON.'
            );
        }

        if (($data['result'] ?? '') !== 'success') {
            throw new \RuntimeException(
                'WHMCS GetCurrencies error: ' .
                ($data['message'] ?? 'Unknown error')
            );
        }

        $currencies =
            $data['currencies']['currency'] ?? [];

        if (
            isset($currencies['code']) &&
            !isset($currencies[0])
        ) {
            $currencies = [$currencies];
        }

        if (!is_array($currencies) || empty($currencies)) {
            throw new \RuntimeException(
                'WHMCS GetCurrencies returned no currencies.'
            );
        }

        return array_values(
            array_filter(
                $currencies,
                static fn ($currency) => is_array($currency)
            )
        );
    }


    /*
     * =========================================================
     * PREPARE CURRENCY ROWS
     * =========================================================
     */

    private function prepareCurrencyRows(
        array $whmcsCurrencies,
        $existingCurrencies
    ): array {
        $rows = [];

        foreach ($whmcsCurrencies as $currency) {
            $whmcsId = (int) ($currency['id'] ?? 0);

            $code = strtoupper(
                trim((string) ($currency['code'] ?? ''))
            );

            if (
                $whmcsId <= 0 ||
                strlen($code) !== 3
            ) {
                continue;
            }

            $existing =
                $existingCurrencies->get($code);

            $rate = null;

            if (
                isset($currency['rate']) &&
                is_numeric($currency['rate'])
            ) {
                $rate = (float) $currency['rate'];
            }

            $rows[$code] = [
                'whmcs_currency_id' => $whmcsId,
                'code' => $code,

                /*
                 * GetCurrencies does not provide a name.
                 * Preserve an existing application name when available.
                 */
                'name' =>
                    $existing?->name ?: $code,

                /* WHMCS prefix becomes our display symbol. */
                'symbol' =>
                    isset($currency['prefix'])
                        ? trim((string) $currency['prefix'])
                        : null,

                /* Keep the WHMCS suffix for later rendering rules. */
                'suffix' =>
                    isset($currency['suffix'])
                        ? trim((string) $currency['suffix'])
                        : null,

                /* Keep WHMCS display-format code for later use. */
                'whmcs_format' =>
                    isset($currency['format']) &&
                    is_numeric($currency['format'])
                        ? (int) $currency['format']
                        : null,

                /* WHMCS rate -> our exchange_rate field. */
                'exchange_rate' => $rate,

                'decimal_places' => 2,

                'is_active' => 1,

                /* Keep the admin-selected default. */
                'is_default' =>
                    (int) ($existing?->is_default ?? 0),

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (empty($rows)) {
            throw new \RuntimeException(
                'No valid currencies could be prepared from WHMCS.'
            );
        }

        return $rows;
    }


    /*
     * =========================================================
     * APPLY CURRENCY ROWS
     * =========================================================
     */

    private function applyCurrencyRows(array $currencyRows): array
    {
        $codes = array_keys($currencyRows);

        $existingCodes = DB::table('currencies')
            ->whereIn('code', $codes)
            ->pluck('code')
            ->all();

        $existingLookup = array_fill_keys(
            $existingCodes,
            true
        );

        /*
         * Do not delete old currencies because plan_prices and countries
         * may reference them. Mark currencies outside the WHMCS response
         * inactive instead.
         */
        DB::table('currencies')->update([
            'is_active' => 0,
            'updated_at' => now(),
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

        /*
         * Preserve the configured default when it is still active.
         * If it no longer exists, select the first WHMCS currency
         * dynamically rather than hardcoding a code.
         */
        $defaultExists = DB::table('currencies')
            ->where('is_active', 1)
            ->where('is_default', 1)
            ->exists();

        if (!$defaultExists) {
            $fallbackCode = array_key_first(
                $currencyRows
            );

            DB::table('currencies')->update([
                'is_default' => 0,
            ]);

            if ($fallbackCode !== null) {
                DB::table('currencies')
                    ->where(
                        'code',
                        $fallbackCode
                    )
                    ->update([
                        'is_default' => 1,
                        'updated_at' => now(),
                    ]);
            }
        }

        $defaultCode = DB::table('currencies')
            ->where('is_active', 1)
            ->where('is_default', 1)
            ->value('code');

        $created = count(
            array_diff_key(
                $currencyRows,
                $existingLookup
            )
        );

        return [
            'created' => $created,
            'updated' => count($currencyRows) - $created,
            'active_count' => count($currencyRows),
            'default_code' => $defaultCode,
        ];
    }


    /*
     * =========================================================
     * BOOLEAN
     * =========================================================
     */

    private function toBoolean($value): int
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }

        return in_array(
            strtolower(
                trim((string) $value)
            ),
            ['1', 'true', 'yes', 'on'],
            true
        )
            ? 1
            : 0;
    }
}