<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CurrencyController extends Controller
{
    /**
     * Return the currently active currencies from our local database.
     *
     * WHMCS is synchronized separately by WhmcsSyncController.
     * No currency list is hardcoded here.
     */
    public function index()
    {
        $currencies = DB::table('currencies')
            ->where('is_active', 1)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->get([
                'id',
                'code',
                'name',
                'symbol',
                'suffix',
                'whmcs_format',
                'decimal_places',
                'is_default',
            ]);

        return response()->json($currencies);
    }

    /**
     * Store a manually selected currency in the Laravel session.
     *
     * localStorage remains the frontend preference store; the session
     * is kept only for compatibility with the older server-rendered pages.
     */
    public function setCurrency(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:3'],
        ]);

        $code = strtoupper(trim($request->code));

        $currency = DB::table('currencies')
            ->where('code', $code)
            ->where('is_active', 1)
            ->first([
                'code',
                'symbol',
            ]);

        if (!$currency) {
            return response()->json([
                'success' => false,
                'message' => 'Currency is not supported.',
            ], 400);
        }

        session([
            'currency' => $currency->code,
        ]);

        return response()->json([
            'success' => true,
            'currency' => [
                'code' => $currency->code,
                'symbol' => $currency->symbol,
            ],
        ]);
    }

    /**
     * Return the session currency when valid; otherwise use the DB default.
     */
    public function getCurrent()
    {
        $sessionCode = strtoupper(
            trim((string) session('currency', ''))
        );

        $currency = null;

        if ($sessionCode !== '') {
            $currency = DB::table('currencies')
                ->where('code', $sessionCode)
                ->where('is_active', 1)
                ->first([
                    'id',
                    'code',
                    'name',
                    'symbol',
                    'decimal_places',
                    'is_default',
                ]);
        }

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
                    'is_default',
                ]);
        }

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
                    'is_default',
                ]);
        }

        if (!$currency) {
            return response()->json([
                'success' => false,
                'message' => 'No active currencies configured.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'code' => $currency->code,
            'symbol' => $currency->symbol,
            'name' => $currency->name,
            'decimal_places' => $currency->decimal_places,
            'is_default' => (bool) $currency->is_default,
        ]);
    }
}
