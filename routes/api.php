<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\WhmcsSyncController;
use App\Http\Controllers\PlanController;

Route::middleware('web')->group(function () {

    Route::get(
        '/currencies',
        [CurrencyController::class, 'index']
    );

    Route::post(
        '/currency/set',
        [CurrencyController::class, 'setCurrency']
    );

    Route::get(
        '/currency/current',
        [CurrencyController::class, 'getCurrent']
    );
});

/*
 * Landing-page plan data.
 * Currency is supplied by the frontend from localStorage.
 * PlanController reads only our local database.
 */
Route::get(
    '/plans',
    [PlanController::class, 'getPlansData']
);

/*
 * WHMCS currency catalogue synchronization.
 * Uses SYSTEM_API_ID / SYSTEM_API_SECRET.
 */
Route::post(
    '/admin/whmcs/sync-currencies',
    [WhmcsSyncController::class, 'syncCurrencies']
);

/*
 * WHMCS product/catalog synchronization.
 * This also refreshes the currency catalogue first.
 */
Route::post(
    '/admin/whmcs/sync-plans',
    [WhmcsSyncController::class, 'syncPlans']
);
