<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('content_search_events')) {
            Schema::create('content_search_events', function (Blueprint $table) {
            $table->id();
            $table->string('content_type', 10);
            $table->string('query', 255);
            $table->unsignedInteger('results_count')->default(0);
            $table->string('visitor_hash', 64);
            $table->timestamps();
            $table->index(['content_type', 'created_at']);
            $table->index(['query', 'content_type']);
            });
        }

        if (! Schema::hasTable('promotion_events')) {
            Schema::create('promotion_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_placement_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 20);
            $table->string('visitor_hash', 64)->nullable();
            $table->foreignId('blog_id')->nullable()->constrained('blogs')->nullOnDelete();
            $table->timestamps();
            });
        }

        if (! Schema::hasIndex('promotion_events', ['promotion_placement_id', 'event_type', 'created_at'])) {
            Schema::table('promotion_events', function (Blueprint $table) {
                $table->index(
                    ['promotion_placement_id', 'event_type', 'created_at'],
                    'promo_events_lookup_idx'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_events');
        Schema::dropIfExists('content_search_events');
    }
};
