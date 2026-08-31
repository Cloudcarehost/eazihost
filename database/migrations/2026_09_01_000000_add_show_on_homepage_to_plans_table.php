<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->boolean('show_on_homepage')
                ->default(false)
                ->index()
                ->after('is_active');
        });

        $homepagePlanOrder = [
            1 => 1,
            5 => 2,
            6 => 3,
            8 => 4,
        ];

        foreach ($homepagePlanOrder as $whmcsProductId => $sortOrder) {
            DB::table('plans')
                ->where('whmcs_pid', $whmcsProductId)
                ->update([
                    'show_on_homepage' => true,
                    'sort_order' => $sortOrder,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn('show_on_homepage');
        });
    }
};
