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
        $homepageCollectionId = DB::table('plan_collections')
            ->where('slug', 'homepage')
            ->value('id');

        if (!$homepageCollectionId) {
            return;
        }

        DB::table('plan_collection_items')
            ->where('plan_collection_id', $homepageCollectionId)
            ->update([
                'is_visible' => false,
                'is_featured' => false,
                'badge_text' => null,
                'updated_at' => now(),
            ]);

        $homepageOrder = [
            1 => 1,
            6 => 2,
            5 => 3,
            8 => 4,
        ];

        foreach ($homepageOrder as $whmcsProductId => $sortOrder) {
            $planId = DB::table('plans')
                ->where('whmcs_pid', $whmcsProductId)
                ->value('id');

            if (!$planId) {
                continue;
            }

            DB::table('plan_collection_items')
                ->where('plan_collection_id', $homepageCollectionId)
                ->where('plan_id', $planId)
                ->update([
                    'is_visible' => true,
                    'is_featured' => $whmcsProductId === 6,
                    'badge_text' => $whmcsProductId === 6 ? 'Most Popular' : null,
                    'sort_order' => $sortOrder,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration only corrects one-time seed data.
    }
};
