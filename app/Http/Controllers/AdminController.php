<?php

namespace App\Http\Controllers;

use App\Services\DomainTldPricingService;
use App\Services\PlanCollectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the dashboard, content-management area, or plans placeholder.
     */
    public function index(
        Request $request,
        BlogController $blogController,
        PlanCollectionService $planCollections
    ): View
    {
        if (in_array($request->query('type'), ['blog', 'kb', 'categories', 'tags'], true)) {
            return $blogController->index();
        }

        if ($request->query('type') === 'plans') {
            $plans = DB::table('plans as p')
                ->join('plan_groups as pg', 'pg.id', '=', 'p.plan_group_id')
                ->select(
                    'p.id',
                    'p.name',
                    'p.whmcs_pid',
                    'p.product_url',
                    'p.is_active',
                    'p.plan_group_id',
                    'pg.id as group_id',
                    'pg.slug as group_slug',
                    'pg.name as group_name'
                )
                ->orderBy('pg.sort_order')
                ->orderBy('pg.name')
                ->orderBy('p.id')
                ->get();

            $collections = DB::table('plan_collections')
                ->where('is_active', 1)
                ->orderBy('id')
                ->get();

            $collectionItems = DB::table('plan_collection_items as pci')
                ->join('plans as p', 'p.id', '=', 'pci.plan_id')
                ->join('plan_groups as pg', 'pg.id', '=', 'p.plan_group_id')
                ->whereIn('pci.plan_collection_id', $collections->pluck('id'))
                ->select(
                    'pci.id',
                    'pci.plan_collection_id',
                    'pci.plan_id',
                    'pci.is_visible',
                    'pci.is_featured',
                    'pci.badge_text',
                    'pci.sort_order',
                    'p.name',
                    'p.whmcs_pid',
                    'p.product_url',
                    'p.is_active',
                    'pg.name as group_name'
                )
                ->orderBy('pci.plan_collection_id')
                ->orderBy('pci.sort_order')
                ->orderBy('p.id')
                ->get()
                ->groupBy('plan_collection_id');

            $billingGroups = DB::table('plan_groups')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);

            $billingCycles = DB::table('billing_cycles')
                ->where('is_active', 1)
                ->whereExists(function ($query): void {
                    $query->selectRaw('1')
                        ->from('plan_prices as available_prices')
                        ->whereColumn('available_prices.billing_cycle_id', 'billing_cycles.id')
                        ->where('available_prices.is_available', 1)
                        ->whereNotNull('available_prices.price');
                })
                ->orderBy('sort_order')
                ->orderBy('months')
                ->get(['id', 'code', 'name', 'months']);

            $billingSettings = DB::table('plan_group_billing_cycle_settings')
                ->get(['id', 'plan_group_id', 'billing_cycle_id', 'is_enabled'])
                ->keyBy(fn ($setting) => $setting->plan_group_id.':'.$setting->billing_cycle_id);

            $pricedCycleKeys = DB::table('plan_prices as prices')
                ->join('plans as plans', 'plans.id', '=', 'prices.plan_id')
                ->where('prices.is_available', 1)
                ->whereNotNull('prices.price')
                ->select('plans.plan_group_id', 'prices.billing_cycle_id')
                ->distinct()
                ->get()
                ->mapWithKeys(fn ($price) => [$price->plan_group_id.':'.$price->billing_cycle_id => true]);

            $collectionBillingCycles = $collections->mapWithKeys(
                fn ($collection) => [
                    $collection->id => $planCollections
                        ->get($collection->slug)['billing_cycles']
                        ->values(),
                ]
            );

            return view('admin.plans', compact(
                'plans',
                'collections',
                'collectionItems',
                'billingGroups',
                'billingCycles',
                'billingSettings',
                'pricedCycleKeys',
                'collectionBillingCycles'
            ));
        }

        return view('admin.dashboard');
    }

    /**
     * Update local, admin-owned plan presentation settings.
     */
    public function updatePlans(Request $request, PlanCollectionService $planCollections)
    {
        $validated = $request->validate([
            'plans' => ['required', 'array'],
            'plans.*.id' => ['required', 'integer', 'distinct', 'exists:plans,id'],
            'plans.*.is_active' => ['required', 'boolean'],
            'collections' => ['required', 'array'],
            'collections.*.id' => ['required', 'integer', 'distinct', 'exists:plan_collections,id'],
            'collections.*.default_billing_cycle_id' => ['sometimes', 'nullable', 'integer', 'exists:billing_cycles,id'],
            'collections.*.items' => ['required', 'array'],
            'collections.*.items.*.id' => ['required', 'integer', 'distinct', 'exists:plan_collection_items,id'],
            'collections.*.items.*.plan_id' => ['required', 'integer', 'exists:plans,id'],
            'collections.*.items.*.is_visible' => ['required', 'boolean'],
            'collections.*.items.*.badge_text' => ['nullable', 'string', 'max:100'],
            'collections.*.items.*.sort_order' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'collections.*.featured_item_id' => ['nullable', 'integer', 'exists:plan_collection_items,id'],
            'group_billing_settings' => ['required', 'array'],
            'group_billing_settings.*' => ['required', 'boolean'],
        ]);

        $plans = collect($validated['plans'])->keyBy(
            static fn (array $plan): int => (int) $plan['id']
        );
        $collections = collect($validated['collections']);
        $billingSettings = collect($validated['group_billing_settings'])
            ->mapWithKeys(fn ($enabled, $id) => [(int) $id => (bool) $enabled]);

        foreach ($collections as $collection) {
            $collectionId = (int) $collection['id'];
            $items = collect($collection['items'])->keyBy(
                static fn (array $item): int => (int) $item['id']
            );

            $storedItems = DB::table('plan_collection_items')
                ->where('plan_collection_id', $collectionId)
                ->whereIn('id', $items->keys())
                ->pluck('plan_id', 'id');

            if ($storedItems->count() !== $items->count()) {
                throw ValidationException::withMessages([
                    'collections' => 'One or more plans do not belong to the selected collection.',
                ]);
            }

            foreach ($items as $itemId => $item) {
                if ((int) $storedItems[$itemId] !== (int) $item['plan_id']) {
                    throw ValidationException::withMessages([
                        'collections' => 'A collection plan does not match its stored plan.',
                    ]);
                }
            }

            $featuredItemId = isset($collection['featured_item_id'])
                ? (int) $collection['featured_item_id']
                : null;

            if ($featuredItemId !== null) {
                $featuredItem = $items->get($featuredItemId);

                if (!$featuredItem || !(bool) $featuredItem['is_visible']) {
                    throw ValidationException::withMessages([
                        'collections' => 'Each Most Popular plan must be visible in its collection.',
                    ]);
                }

                if (!(bool) ($plans[(int) $featuredItem['plan_id']]['is_active'] ?? false)) {
                    throw ValidationException::withMessages([
                        'collections' => 'Each Most Popular plan must also be globally active.',
                    ]);
                }
            }
        }

        $storedBillingSettings = DB::table('plan_group_billing_cycle_settings')
            ->whereIn('id', $billingSettings->keys())
            ->pluck('id');

        if ($storedBillingSettings->count() !== $billingSettings->count()) {
            throw ValidationException::withMessages([
                'group_billing_settings' => 'One or more WHMCS group billing-cycle settings are invalid.',
            ]);
        }

        DB::transaction(function () use ($plans, $collections, $billingSettings, $planCollections): void {

            foreach ($plans as $plan) {
                DB::table('plans')
                    ->where('id', (int) $plan['id'])
                    ->update([
                        'is_active' => (bool) $plan['is_active'],
                        'updated_at' => now(),
                    ]);
            }

            foreach ($collections as $collection) {
                $collectionId = (int) $collection['id'];
                $featuredItemId = isset($collection['featured_item_id'])
                    ? (int) $collection['featured_item_id']
                    : null;

                DB::table('plan_collection_items')
                    ->where('plan_collection_id', $collectionId)
                    ->lockForUpdate()
                    ->get(['id']);

                DB::table('plan_collection_items')
                    ->where('plan_collection_id', $collectionId)
                    ->update(['is_featured' => false]);

                foreach ($collection['items'] as $item) {
                    $badgeText = trim((string) ($item['badge_text'] ?? ''));

                    DB::table('plan_collection_items')
                        ->where('id', (int) $item['id'])
                        ->where('plan_collection_id', $collectionId)
                        ->update([
                            'is_visible' => (bool) $item['is_visible'],
                            'is_featured' => $featuredItemId === (int) $item['id'],
                            'badge_text' => $badgeText !== '' ? $badgeText : null,
                            'sort_order' => (int) $item['sort_order'],
                            'updated_at' => now(),
                        ]);
                }
            }

            foreach ($billingSettings as $settingId => $isEnabled) {
                DB::table('plan_group_billing_cycle_settings')
                    ->where('id', $settingId)
                    ->update([
                        'is_enabled' => $isEnabled,
                        'updated_at' => now(),
                    ]);
            }

            foreach ($collections as $collection) {
                if (!array_key_exists('default_billing_cycle_id', $collection)) {
                    continue;
                }

                $collectionId = (int) $collection['id'];
                $selectedCycleId = $collection['default_billing_cycle_id'] !== null
                    ? (int) $collection['default_billing_cycle_id']
                    : null;

                if ($selectedCycleId !== null) {
                    $slug = DB::table('plan_collections')
                        ->where('id', $collectionId)
                        ->value('slug');
                    $availableCycleIds = $planCollections
                        ->get((string) $slug)['billing_cycles']
                        ->pluck('id')
                        ->map(static fn ($id): int => (int) $id);

                    if (!$availableCycleIds->contains($selectedCycleId)) {
                        throw ValidationException::withMessages([
                            'collections' => 'A default billing cycle is not available for its selected page.',
                        ]);
                    }
                }

                DB::table('plan_collections')
                    ->where('id', $collectionId)
                    ->update([
                        'default_billing_cycle_id' => $selectedCycleId,
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('dashboard', ['type' => 'plans'])
            ->with('success', 'Plan settings updated successfully.');
    }

    /**
     * Start a WHMCS-to-local-database plan synchronization.
     */
    public function syncPlans(
        Request $request,
        WhmcsSyncController $whmcsSyncController
    ): JsonResponse {
        return $whmcsSyncController->syncPlans($request);
    }

    /**
     * Start a WHMCS-to-local-database currency synchronization.
     */
    public function syncCurrencies(
        Request $request,
        WhmcsSyncController $whmcsSyncController
    ): JsonResponse {
        return $whmcsSyncController->syncCurrencies($request);
    }

    /**
     * Start a WHMCS-to-local-database domain TLD pricing synchronization.
     */
    public function syncDomainTldPricing(
        Request $request,
        WhmcsSyncController $whmcsSyncController,
        DomainTldPricingService $pricingService
    ): JsonResponse {
        return $whmcsSyncController->syncDomainTldPricing($request, $pricingService);
    }
}
