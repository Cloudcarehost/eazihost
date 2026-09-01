<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('plan_billing_cycle_settings')) {
            Schema::create('plan_billing_cycle_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('plan_id')->constrained('plans')->cascadeOnDelete();
                $table->foreignId('billing_cycle_id')->constrained('billing_cycles')->cascadeOnDelete();
                $table->boolean('is_enabled')->default(true);
                $table->decimal('save_percentage_override', 5, 2)->nullable();
                $table->string('save_label_override', 100)->nullable();
                $table->timestamps();
                $table->unique(['plan_id', 'billing_cycle_id'], 'plan_billing_cycle_unique');
            });
        }

        $now = now();
        $rows = DB::table('plan_prices')
            ->select('plan_id', 'billing_cycle_id')
            ->distinct()
            ->get()
            ->map(fn ($price) => [
                'plan_id' => $price->plan_id,
                'billing_cycle_id' => $price->billing_cycle_id,
                'is_enabled' => true,
                'save_percentage_override' => null,
                'save_label_override' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        if ($rows) {
            DB::table('plan_billing_cycle_settings')->insertOrIgnore($rows);
        }
    }

    public function down(): void
    {
        // Preserve admin settings because this table may predate this migration.
    }
};
