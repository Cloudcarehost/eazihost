<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    /**
     * Read homepage plan data from the local normalized database.
     *
     * WHMCS is NOT called here. WHMCS synchronization is handled by
     * WhmcsSyncController.
     *
     * Example:
     * GET /api/plans?currency=INR
     */
    public function getPlansData(Request $request)
    {
        $currencyCode = strtoupper(
            trim(
                (string) $request->query('currency', '')
            )
        );

        $currency = null;

        if ($currencyCode !== '') {
            $currency = DB::table('currencies')
                ->where('code', $currencyCode)
                ->where('is_active', 1)
                ->first([
                    'id',
                    'code',
                    'name',
                    'symbol',
                    'decimal_places',
                    'exchange_rate',
                ]);
        }

        /*
         * No hardcoded fallback currency.
         * Use the active currency marked as default in the database.
         */
        if (!$currency) {
            $currency = DB::table('currencies')
                ->where('is_active', 1)
                ->where('is_default', 1)
                ->first([
                    'id',
                    'code',
                    'name',
                    'symbol',
                    'decimal_places',
                    'exchange_rate',
                ]);
        }

        /*
         * Safety fallback if no default has been configured yet:
         * use the first active currency from the DB.
         */
        if (!$currency) {
            $currency = DB::table('currencies')
                ->where('is_active', 1)
                ->orderBy('id')
                ->first([
                    'id',
                    'code',
                    'name',
                    'symbol',
                    'decimal_places',
                    'exchange_rate',
                ]);
        }

        if (!$currency) {
            return response()->json([
                'ok' => false,
                'message' => 'No active currency configuration found.',
            ], 500);
        }

        /*
         * LANDING PAGE CHANGE:
         *
         * Use the WHMCS product IDs that currently power the homepage.
         * This keeps the four existing cards stable even when another
         * plan uses the same slug in another product group.
         *
         * 1  = Shared Starter
         * 5  = CloudCare Micro
         * 6  = CloudCare Turbo
         * 8  = CloudCare Boost
         */
        $homepageProductIds = [
            1,
            5,
            6,
            8,
        ];

        /*
         * One query for all four plans and all billing cycles for the
         * requested currency.
         */
        $plans = DB::table('plans as p')
            ->join(
                'plan_groups as pg',
                'pg.id',
                '=',
                'p.plan_group_id'
            )
            ->leftJoin(
                'plan_prices as pp',
                function ($join) use ($currency) {
                    $join->on('pp.plan_id', '=', 'p.id')
                        ->where('pp.currency_id', '=', $currency->id);
                }
            )
            ->leftJoin(
                'billing_cycles as bc',
                'bc.id',
                '=',
                'pp.billing_cycle_id'
            )
            ->whereIn('p.whmcs_pid', $homepageProductIds)
            ->where('p.is_active', 1)
            ->select(
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'pg.slug as group_slug',
                'pg.name as group_name'
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS monthly',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS quarterly',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS semiannually',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS annually',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS biennially',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.price END) AS triennially',
                ['triennially']
            )
            ->groupBy(
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'pg.slug',
                'pg.name'
            )
            /*
             * Preserve the exact current homepage card order.
             */
            ->orderByRaw(
                "FIELD(p.whmcs_pid, 1, 5, 6, 8)"
            )
            ->get();

        $planIds = $plans->pluck('id')->all();

        $features = collect();

        if (!empty($planIds)) {
            $features = DB::table('plan_features')
                ->whereIn('plan_id', $planIds)
                ->where('is_active', 1)
                ->orderBy('sort_order')
                ->get([
                    'id',
                    'plan_id',
                    'name',
                    'value',
                    'sort_order',
                    'is_highlighted',
                ])
                ->groupBy('plan_id');
        }

        $result = $plans->map(function ($plan) use ($features, $currency) {
            $monthly = $this->nullablePrice($plan->monthly);
            $quarterly = $this->nullablePrice($plan->quarterly);
            $semiannually = $this->nullablePrice($plan->semiannually);
            $annually = $this->nullablePrice($plan->annually);
            $biennially = $this->nullablePrice($plan->biennially);
            $triennially = $this->nullablePrice($plan->triennially);

            $planFeatures = collect($features->get($plan->id, []))
                ->map(function ($feature) {
                    $text = trim((string) ($feature->name ?? ''));

                    if ($text === '') {
                        $text = trim((string) ($feature->value ?? ''));
                    }

                    return [
                        'id' => $feature->id,
                        'text' => $text,
                        'sort_order' => $feature->sort_order,
                        'is_highlighted' => (bool) $feature->is_highlighted,
                    ];
                })
                ->filter(fn ($feature) => $feature['text'] !== '')
                ->values()
                ->all();

            return [
                'id' => $plan->id,
                'name' => $plan->name,
                'slug' => $plan->slug,
                'group_slug' => $plan->group_slug,
                'group_name' => $plan->group_name,
                'product_url' => $plan->product_url,
                'pay_type' => $plan->pay_type,

                'currency' => [
                    'id' => $currency->id,
                    'code' => $currency->code,
                    'name' => $currency->name,
                    'symbol' => $currency->symbol,
                    'decimal_places' => $currency->decimal_places,
                ],

                'prices' => [
                    'monthly' => $monthly,
                    'quarterly' => $quarterly,
                    'semiannually' => $semiannually,
                    'annually' => $annually,
                    'biennially' => $biennially,
                    'triennially' => $triennially,
                ],

                'discounts' => [
                    'monthly' => 0,
                    'quarterly' => $this->getDiscountPercentage($monthly, $quarterly, 3),
                    'semiannually' => $this->getDiscountPercentage($monthly, $semiannually, 6),
                    'annually' => $this->getDiscountPercentage($monthly, $annually, 12),
                    'biennially' => $this->getDiscountPercentage($monthly, $biennially, 24),
                    'triennially' => $this->getDiscountPercentage($monthly, $triennially, 36),
                ],

                'features' => $planFeatures,
            ];
        })->values();

        return response()->json([
            'ok' => true,
            'currency' => [
                'id' => $currency->id,
                'code' => $currency->code,
                'name' => $currency->name,
                'symbol' => $currency->symbol,
                'decimal_places' => $currency->decimal_places,
                'exchange_rate' => $currency->exchange_rate,
            ],
            'plans' => $result,
        ]);
    }

    private function nullablePrice($price): ?float
    {
        if ($price === null || $price === '' || !is_numeric($price)) {
            return null;
        }

        $price = (float) $price;

        return $price >= 0 ? $price : null;
    }

    private function getDiscountPercentage(
        ?float $monthly,
        ?float $periodPrice,
        int $months
    ): int {
        if (
            $monthly === null ||
            $periodPrice === null ||
            $monthly <= 0 ||
            $periodPrice < 0 ||
            $months <= 0
        ) {
            return 0;
        }

        $regularTotal = $monthly * $months;

        if ($regularTotal <= 0) {
            return 0;
        }

        $discount = (($regularTotal - $periodPrice) / $regularTotal) * 100;

        return max(0, (int) round($discount));
    }
}
