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
         * One query for all homepage plans and all billing cycles for the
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
            ->where('p.is_active', 1)
            ->where('p.show_on_homepage', 1)
            ->where('pg.is_active', 1)
            ->select(
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'p.is_featured',
                'p.badge_text',
                'p.sort_order',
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

            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.monthly_equivalent END) AS monthly_equivalent',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.monthly_equivalent END) AS quarterly_equivalent',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.monthly_equivalent END) AS semiannually_equivalent',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.monthly_equivalent END) AS annually_equivalent',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.monthly_equivalent END) AS biennially_equivalent',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.monthly_equivalent END) AS triennially_equivalent',
                ['triennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.standard_period_price END) AS monthly_standard_price',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.standard_period_price END) AS quarterly_standard_price',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.standard_period_price END) AS semiannually_standard_price',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.standard_period_price END) AS annually_standard_price',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.standard_period_price END) AS biennially_standard_price',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.standard_period_price END) AS triennially_standard_price',
                ['triennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS monthly_save',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS quarterly_save',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS semiannually_save',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS annually_save',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS biennially_save',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_percentage END) AS triennially_save',
                ['triennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_label END) AS monthly_save_label',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_label END) AS quarterly_save_label',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_label END) AS semiannually_save_label',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_label END) AS annually_save_label',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_label END) AS biennially_save_label',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.save_label END) AS triennially_save_label',
                ['triennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.final_price END) AS monthly_final_price',
                ['monthly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.final_price END) AS quarterly_final_price',
                ['quarterly']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.final_price END) AS semiannually_final_price',
                ['semiannually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.final_price END) AS annually_final_price',
                ['annually']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.final_price END) AS biennially_final_price',
                ['biennially']
            )
            ->selectRaw(
                'MAX(CASE WHEN bc.code = ? THEN pp.final_price END) AS triennially_final_price',
                ['triennially']
            )
            ->groupBy(
                'p.id',
                'p.name',
                'p.slug',
                'p.product_url',
                'p.pay_type',
                'p.is_featured',
                'p.badge_text',
                'p.sort_order',
                'pg.slug',
                'pg.name'
            )
            ->orderBy('p.sort_order')
            ->orderBy('p.id')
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

            $monthlyEquivalent = $this->nullablePrice($plan->monthly_equivalent);
            $quarterlyEquivalent = $this->nullablePrice($plan->quarterly_equivalent);
            $semiannuallyEquivalent = $this->nullablePrice($plan->semiannually_equivalent);
            $annuallyEquivalent = $this->nullablePrice($plan->annually_equivalent);
            $bienniallyEquivalent = $this->nullablePrice($plan->biennially_equivalent);
            $trienniallyEquivalent = $this->nullablePrice($plan->triennially_equivalent);

            $monthlyStandardPrice = $this->nullablePrice($plan->monthly_standard_price);
            $quarterlyStandardPrice = $this->nullablePrice($plan->quarterly_standard_price);
            $semiannuallyStandardPrice = $this->nullablePrice($plan->semiannually_standard_price);
            $annuallyStandardPrice = $this->nullablePrice($plan->annually_standard_price);
            $bienniallyStandardPrice = $this->nullablePrice($plan->biennially_standard_price);
            $trienniallyStandardPrice = $this->nullablePrice($plan->triennially_standard_price);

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
                'is_featured' => (bool) $plan->is_featured,
                'badge_text' => $plan->badge_text,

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

                /* Pre-calculated server-side; no pricing math is required in the browser. */
                'monthly_equivalents' => [
                    'monthly' => $monthlyEquivalent,
                    'quarterly' => $quarterlyEquivalent,
                    'semiannually' => $semiannuallyEquivalent,
                    'annually' => $annuallyEquivalent,
                    'biennially' => $bienniallyEquivalent,
                    'triennially' => $trienniallyEquivalent,
                ],

                'standard_period_prices' => [
                    'monthly' => $monthlyStandardPrice,
                    'quarterly' => $quarterlyStandardPrice,
                    'semiannually' => $semiannuallyStandardPrice,
                    'annually' => $annuallyStandardPrice,
                    'biennially' => $bienniallyStandardPrice,
                    'triennially' => $trienniallyStandardPrice,
                ],

                'discounts' => [
                    'monthly' => (float) ($plan->monthly_save ?? 0),
                    'quarterly' => (float) ($plan->quarterly_save ?? 0),
                    'semiannually' => (float) ($plan->semiannually_save ?? 0),
                    'annually' => (float) ($plan->annually_save ?? 0),
                    'biennially' => (float) ($plan->biennially_save ?? 0),
                    'triennially' => (float) ($plan->triennially_save ?? 0),
                ],

                'save_labels' => [
                    'monthly' => $this->nullableText($plan->monthly_save_label ?? null),
                    'quarterly' => $this->nullableText($plan->quarterly_save_label ?? null),
                    'semiannually' => $this->nullableText($plan->semiannually_save_label ?? null),
                    'annually' => $this->nullableText($plan->annually_save_label ?? null),
                    'biennially' => $this->nullableText($plan->biennially_save_label ?? null),
                    'triennially' => $this->nullableText($plan->triennially_save_label ?? null),
                ],

                'final_prices' => [
                    'monthly' => $this->nullablePrice($plan->monthly_final_price),
                    'quarterly' => $this->nullablePrice($plan->quarterly_final_price),
                    'semiannually' => $this->nullablePrice($plan->semiannually_final_price),
                    'annually' => $this->nullablePrice($plan->annually_final_price),
                    'biennially' => $this->nullablePrice($plan->biennially_final_price),
                    'triennially' => $this->nullablePrice($plan->triennially_final_price),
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

    private function nullableText($value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value !== '' ? $value : null;
    }

}
