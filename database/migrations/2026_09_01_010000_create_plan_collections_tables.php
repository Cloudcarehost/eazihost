<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('plan_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_group_id')
                ->nullable()
                ->constrained('plan_groups')
                ->nullOnDelete();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('plan_collection_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_collection_id')
                ->constrained('plan_collections')
                ->cascadeOnDelete();
            $table->foreignId('plan_id')
                ->constrained('plans')
                ->cascadeOnDelete();
            $table->boolean('is_visible')->default(true)->index();
            $table->boolean('is_featured')->default(false);
            $table->string('badge_text', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(
                ['plan_collection_id', 'plan_id'],
                'plan_collection_plan_unique'
            );
            $table->index(
                ['plan_collection_id', 'is_visible', 'sort_order'],
                'plan_collection_display_index'
            );
        });

        $now = now();
        $groupIds = DB::table('plan_groups')
            ->whereIn('slug', ['shared-hosting', 'vps-hosting'])
            ->pluck('id', 'slug');

        $homepageCollectionId = DB::table('plan_collections')->insertGetId([
            'plan_group_id' => null,
            'name' => 'Homepage',
            'slug' => 'homepage',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $sharedCollectionId = DB::table('plan_collections')->insertGetId([
            'plan_group_id' => $groupIds['shared-hosting'] ?? null,
            'name' => 'Shared Hosting',
            'slug' => 'shared-hosting',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $vpsCollectionId = DB::table('plan_collections')->insertGetId([
            'plan_group_id' => $groupIds['vps-hosting'] ?? null,
            'name' => 'VPS Hosting',
            'slug' => 'vps-hosting',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $plans = DB::table('plans')
            ->orderBy('whmcs_pid')
            ->get([
                'id',
                'whmcs_pid',
                'plan_group_id',
                'show_on_homepage',
                'is_featured',
                'badge_text',
                'sort_order',
            ]);

        $this->seedHomepage($homepageCollectionId, $plans, $now);
        $this->seedGroupCollection(
            $sharedCollectionId,
            $groupIds['shared-hosting'] ?? null,
            $plans,
            $now
        );
        $this->seedGroupCollection(
            $vpsCollectionId,
            $groupIds['vps-hosting'] ?? null,
            $plans,
            $now
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_collection_items');
        Schema::dropIfExists('plan_collections');
    }

    private function seedHomepage(int $collectionId, Collection $plans, $now): void
    {
        $homepageOrder = [
            1 => 1,
            6 => 2,
            5 => 3,
            8 => 4,
        ];

        $rows = $plans->map(function ($plan) use ($collectionId, $homepageOrder, $now) {
            $productId = (int) $plan->whmcs_pid;
            $isVisible = isset($homepageOrder[$productId]);
            $isFeatured = $productId === 6;

            return [
                'plan_collection_id' => $collectionId,
                'plan_id' => $plan->id,
                'is_visible' => $isVisible,
                'is_featured' => $isFeatured,
                'badge_text' => $isFeatured ? 'Most Popular' : null,
                'sort_order' => $homepageOrder[$productId] ?? $productId,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->all();

        if (!empty($rows)) {
            DB::table('plan_collection_items')->insert($rows);
        }
    }

    private function seedGroupCollection(
        int $collectionId,
        $groupId,
        Collection $plans,
        $now
    ): void {
        if (!$groupId) {
            return;
        }

        $groupPlans = $plans
            ->where('plan_group_id', $groupId)
            ->sortBy('whmcs_pid')
            ->values();
        $featuredPlanId = $groupPlans->get(1)?->id;

        $rows = $groupPlans->map(function ($plan, $index) use (
            $collectionId,
            $featuredPlanId,
            $now
        ) {
            $isFeatured = (int) $plan->id === (int) $featuredPlanId;

            return [
                'plan_collection_id' => $collectionId,
                'plan_id' => $plan->id,
                'is_visible' => true,
                'is_featured' => $isFeatured,
                'badge_text' => $isFeatured ? 'Most Popular' : null,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->all();

        if (!empty($rows)) {
            DB::table('plan_collection_items')->insert($rows);
        }
    }
};
