<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $timestamp = now();
        $cycles = [
            ['code' => 'monthly', 'name' => '1 Month', 'months' => 1, 'sort_order' => 1],
            ['code' => 'quarterly', 'name' => '3 Months', 'months' => 3, 'sort_order' => 2],
            ['code' => 'semiannually', 'name' => '6 Months', 'months' => 6, 'sort_order' => 3],
            ['code' => 'annually', 'name' => '12 Months', 'months' => 12, 'sort_order' => 4],
            ['code' => 'biennially', 'name' => '24 Months', 'months' => 24, 'sort_order' => 5],
            ['code' => 'triennially', 'name' => '36 Months', 'months' => 36, 'sort_order' => 6],
        ];

        $rows = array_map(static fn (array $cycle): array => [
            ...$cycle,
            'is_active' => 1,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ], $cycles);

        DB::table('billing_cycles')->upsert(
            $rows,
            ['code'],
            ['name', 'months', 'sort_order', 'is_active', 'updated_at']
        );
    }

    public function down(): void
    {
        $timestamp = now();
        $previousNames = [
            'monthly' => 'Monthly',
            'quarterly' => 'Quarterly',
            'semiannually' => 'Semi-Annually',
            'annually' => 'Annually',
            'biennially' => 'Biennially',
            'triennially' => 'Triennially',
        ];

        foreach ($previousNames as $code => $name) {
            DB::table('billing_cycles')
                ->where('code', $code)
                ->update(['name' => $name, 'updated_at' => $timestamp]);
        }
    }
};
