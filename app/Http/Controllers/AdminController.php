<?php

namespace App\Http\Controllers;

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
    public function index(Request $request, BlogController $blogController): View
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
                    'p.show_on_homepage',
                    'p.is_featured',
                    'p.badge_text',
                    'p.sort_order',
                    'pg.name as group_name'
                )
                ->orderBy('pg.sort_order')
                ->orderBy('p.sort_order')
                ->orderBy('p.id')
                ->get();

            return view('admin.plans', compact('plans'));
        }

        return view('admin.dashboard');
    }

    /**
     * Update local, admin-owned plan presentation settings.
     */
    public function updatePlans(Request $request)
    {
        $validated = $request->validate([
            'plans' => ['required', 'array'],
            'plans.*.id' => ['required', 'integer', 'distinct', 'exists:plans,id'],
            'plans.*.is_active' => ['required', 'boolean'],
            'plans.*.show_on_homepage' => ['required', 'boolean'],
            'plans.*.badge_text' => ['nullable', 'string', 'max:100'],
            'plans.*.sort_order' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'featured_plan_id' => ['nullable', 'integer', 'exists:plans,id'],
        ]);

        $plans = collect($validated['plans'])->keyBy(
            static fn (array $plan): int => (int) $plan['id']
        );
        $featuredPlanId = isset($validated['featured_plan_id'])
            ? (int) $validated['featured_plan_id']
            : null;

        if ($featuredPlanId !== null) {
            $featuredPlan = $plans->get($featuredPlanId);

            if (!$featuredPlan) {
                throw ValidationException::withMessages([
                    'featured_plan_id' => 'The Most Popular plan must be included in this update.',
                ]);
            }

            if (!(bool) $featuredPlan['is_active'] || !(bool) $featuredPlan['show_on_homepage']) {
                throw ValidationException::withMessages([
                    'featured_plan_id' => 'The Most Popular plan must be active and visible on the homepage.',
                ]);
            }
        }

        DB::transaction(function () use ($plans, $featuredPlanId): void {
            DB::table('plans')->update(['is_featured' => false]);

            foreach ($plans as $plan) {
                $badgeText = trim((string) ($plan['badge_text'] ?? ''));

                DB::table('plans')
                    ->where('id', (int) $plan['id'])
                    ->update([
                        'is_active' => (bool) $plan['is_active'],
                        'show_on_homepage' => (bool) $plan['show_on_homepage'],
                        'is_featured' => $featuredPlanId === (int) $plan['id'],
                        'badge_text' => $badgeText !== '' ? $badgeText : null,
                        'sort_order' => (int) $plan['sort_order'],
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
}
