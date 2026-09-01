<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();
        $groups = DB::table('plan_groups')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'name',
                'slug',
                'is_active',
            ]);

        foreach ($groups as $group) {
            $collection = DB::table('plan_collections')
                ->where('slug', $group->slug)
                ->first(['id', 'plan_group_id']);
            $isNewCollection = !$collection;

            if ($isNewCollection) {
                $collectionId = DB::table('plan_collections')->insertGetId([
                    'plan_group_id' => $group->id,
                    'name' => $group->name,
                    'slug' => $group->slug,
                    'is_active' => $group->is_active,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } else {
                $collectionId = $collection->id;

                if ($collection->plan_group_id === null) {
                    DB::table('plan_collections')
                        ->where('id', $collectionId)
                        ->update([
                            'plan_group_id' => $group->id,
                            'updated_at' => $now,
                        ]);
                }
            }

            $plans = DB::table('plans')
                ->where('plan_group_id', $group->id)
                ->orderBy('whmcs_pid')
                ->get(['id']);
            $featuredPlanId = $isNewCollection ? $plans->get(1)?->id : null;

            foreach ($plans as $index => $plan) {
                DB::table('plan_collection_items')->insertOrIgnore([
                    'plan_collection_id' => $collectionId,
                    'plan_id' => $plan->id,
                    'is_visible' => true,
                    'is_featured' => (int) $plan->id === (int) $featuredPlanId,
                    'badge_text' => (int) $plan->id === (int) $featuredPlanId
                        ? 'Most Popular'
                        : null,
                    'sort_order' => $index + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Preserve collection data because existing collections may be in use.
    }
};
