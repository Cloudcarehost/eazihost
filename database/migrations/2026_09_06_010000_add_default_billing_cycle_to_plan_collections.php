<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plan_collections', function (Blueprint $table): void {
            $table->foreignId('default_billing_cycle_id')
                ->nullable()
                ->after('plan_group_id')
                ->constrained('billing_cycles')
                ->nullOnDelete();
        });

        $monthlyId = DB::table('billing_cycles')->where('code', 'monthly')->value('id');
        $annualId = DB::table('billing_cycles')->where('code', 'annually')->value('id');

        if ($monthlyId !== null) {
            DB::table('plan_collections')
                ->where('slug', '!=', 'ssl')
                ->update([
                    'default_billing_cycle_id' => $monthlyId,
                    'updated_at' => now(),
                ]);
        }

        if ($annualId !== null) {
            DB::table('plan_collections')
                ->where('slug', 'ssl')
                ->update([
                    'default_billing_cycle_id' => $annualId,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('plan_collections', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('default_billing_cycle_id');
        });
    }
};
