<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_group_billing_cycle_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_group_id')->constrained('plan_groups')->cascadeOnDelete();
            $table->foreignId('billing_cycle_id')->constrained('billing_cycles')->cascadeOnDelete();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
            $table->unique(['plan_group_id', 'billing_cycle_id'], 'plan_group_billing_cycle_unique');
        });

        $now = now();
        $rows = DB::table('plan_prices as prices')
            ->join('plans as plans', 'plans.id', '=', 'prices.plan_id')
            ->select('plans.plan_group_id', 'prices.billing_cycle_id')
            ->distinct()
            ->get()
            ->map(fn ($row) => [
                'plan_group_id' => $row->plan_group_id,
                'billing_cycle_id' => $row->billing_cycle_id,
                'is_enabled' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        if ($rows) {
            DB::table('plan_group_billing_cycle_settings')->insertOrIgnore($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_group_billing_cycle_settings');
    }
};
