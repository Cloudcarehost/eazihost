<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domain_tld_prices', function (Blueprint $table) {
            $table->id();
            $table->string('tld', 100)->unique();
            $table->string('currency_code', 10)->default('USD');
            $table->decimal('register_price', 14, 4)->nullable();
            $table->json('pricing_json')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domain_tld_prices');
    }
};
