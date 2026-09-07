<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            Schema::create('promotion_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained('content_promotions')->cascadeOnDelete();
            $table->string('slot_key', 80);
            $table->string('content_type', 10)->nullable();
            $table->foreignId('blog_id')->nullable()->constrained('blogs')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('content_audience_id')->nullable()->constrained('content_audiences')->cascadeOnDelete();
            $table->timestamps();
            $table->index(['slot_key', 'content_type']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_placements');
        Schema::dropIfExists('content_promotions');
    }
};
