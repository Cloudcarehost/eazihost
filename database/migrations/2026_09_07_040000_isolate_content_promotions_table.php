<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('content_promotions')) {
            Schema::create('content_promotions', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('image_path')->nullable();
                $table->string('cta_text')->nullable();
                $table->string('cta_url', 2048)->nullable();
                $table->timestamp('starts_at')->nullable();
                $table->timestamp('ends_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('priority')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('promotion_placements')) {
            return;
        }

        $referencedTable = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'promotion_placements')
            ->where('COLUMN_NAME', 'promotion_id')
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->value('REFERENCED_TABLE_NAME');

        if ($referencedTable !== 'content_promotions') {
            Schema::table('promotion_placements', function (Blueprint $table) use ($referencedTable) {
                if ($referencedTable !== null) {
                    $table->dropForeign(['promotion_id']);
                }

                $table->foreign('promotion_id')
                    ->references('id')
                    ->on('content_promotions')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('promotion_placements')) {
            Schema::table('promotion_placements', function (Blueprint $table) {
                $table->dropForeign(['promotion_id']);
            });
        }

        Schema::dropIfExists('content_promotions');
    }
};
