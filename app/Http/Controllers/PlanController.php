<?php

namespace App\Http\Controllers;

use App\Services\PlanCollectionService;
use App\Services\HostingSeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public function __construct(
        private readonly PlanCollectionService $planCollections,
        private readonly HostingSeoService $seo
    )
    {
    }

    /**
     * GET /api/plans?collection=vps-hosting&currency=INR
     */
    public function getPlansData(Request $request)
    {
        $collectionSlug = trim((string) $request->query('collection', 'homepage'));

        if (!DB::table('plan_collections')->where('slug', $collectionSlug)->where('is_active', 1)->exists()) {
            return response()->json([
                'ok' => false,
                'message' => 'Plan collection not found.',
            ], 404);
        }

        $result = $this->planCollections->get(
            $collectionSlug,
            (string) $request->query('currency', '')
        );

        if (!$result['currency']) {
            return response()->json([
                'ok' => false,
                'message' => 'No active currency configuration found.',
            ], 500);
        }

        $currency = $result['currency'];

        return response()->json([
            'ok' => true,
            'collection' => $collectionSlug,
            'currency' => [
                'id' => $currency->id,
                'whmcs_currency_id' => $currency->whmcs_currency_id,
                'code' => $currency->code,
                'name' => $currency->name,
                'symbol' => $currency->symbol,
                'decimal_places' => $currency->decimal_places,
                'exchange_rate' => $currency->exchange_rate,
            ],
            'billing_cycles' => $result['billing_cycles'],
            'default_billing_cycle' => $result['default_billing_cycle'],
            'starting_price' => $result['starting_price'],
            'plans' => $result['plans'],
            'offer_catalog' => $this->seo->catalog(
                $collectionSlug,
                $result,
                $this->seo->pageUrl($request, $collectionSlug)
            ),
        ]);
    }
}
