<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\AdminController;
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

Route::get(
    '/hosting-prices',
    [\App\Http\Controllers\HostingController::class, 'hostingPrices']
);

/*
 * WHMCS currency catalogue synchronization.
 * Uses SYSTEM_API_ID / SYSTEM_API_SECRET.
 */
Route::post(
    '/admin/whmcs/sync-currencies',
    [AdminController::class, 'syncCurrencies']
)->middleware(['web', 'auth'])->name('admin.whmcs.sync-currencies');

/*
 * WHMCS product/catalog synchronization.
 * This also refreshes the currency catalogue first.
 */
Route::post(
    '/admin/whmcs/sync-plans',
    [AdminController::class, 'syncPlans']
)->middleware(['web', 'auth'])->name('admin.whmcs.sync-plans');

/*
 * WHMCS domain TLD pricing synchronization.
 */
Route::post(
    '/admin/whmcs/sync-domain-tld-pricing',
    [AdminController::class, 'syncDomainTldPricing']
)->middleware(['web', 'auth'])->name('admin.whmcs.sync-domain-tld-pricing');
