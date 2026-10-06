<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('content_audiences')) {
            Schema::create('content_audiences', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            });
        }

        if (! Schema::hasTable('blog_content_audience')) {
            Schema::create('blog_content_audience', function (Blueprint $table) {
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->foreignId('content_audience_id')->constrained('content_audiences')->cascadeOnDelete();
            $table->primary(['blog_id', 'content_audience_id']);
            });
        }

        if (! Schema::hasTable('content_placements')) {
            Schema::create('content_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('surface', 60)->default('blog_home');
            $table->string('slot', 40)->default('primary');
            $table->unsignedSmallInteger('position')->default(1);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['blog_id', 'surface', 'slot']);
            $table->index(['surface', 'slot', 'is_active', 'starts_at', 'ends_at'], 'content_placements_active_index');
            });
        }

        if (! Schema::hasTable('content_view_events')) {
            Schema::create('content_view_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('visitor_hash', 64);
            $table->date('viewed_on');
            $table->timestamp('viewed_at');
            $table->timestamps();
            $table->unique(['blog_id', 'visitor_hash', 'viewed_on']);
            $table->index(['blog_id', 'viewed_at']);
            });
        }

        if (! Schema::hasTable('content_slug_redirects')) {
            Schema::create('content_slug_redirects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('type', 10);
            $table->string('old_slug');
            $table->timestamps();
            $table->unique(['type', 'old_slug']);
            });
        }

        if (! Schema::hasTable('newsletter_subscribers')) {
            Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('source', 80)->default('website');
            $table->string('status', 20)->default('subscribed');
            $table->timestamp('subscribed_at');
            $table->timestamp('unsubscribed_at')->nullable();
            $table->string('unsubscribe_token', 64)->unique();
            $table->timestamps();
            });
        }

        if (! Schema::hasTable('content_feedback')) {
            Schema::create('content_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_id')->constrained('blogs')->cascadeOnDelete();
            $table->string('visitor_hash', 64);
            $table->boolean('is_helpful');
            $table->string('reason', 500)->nullable();
            $table->timestamps();
            $table->unique(['blog_id', 'visitor_hash']);
            });
        }

        DB::table('content_audiences')->upsert([
            ['name' => 'Beginners', 'slug' => 'beginners', 'sort_order' => 10, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Website Owners', 'slug' => 'website-owners', 'sort_order' => 20, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Developers', 'slug' => 'developers', 'sort_order' => 30, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Businesses', 'slug' => 'businesses', 'sort_order' => 40, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Agencies', 'slug' => 'agencies', 'sort_order' => 50, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ], ['slug'], ['name', 'sort_order', 'is_active', 'updated_at']);
    }

    public function down(): void
    {
        Schema::dropIfExists('content_feedback');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('content_slug_redirects');
        Schema::dropIfExists('content_view_events');
        Schema::dropIfExists('content_placements');
        Schema::dropIfExists('blog_content_audience');
        Schema::dropIfExists('content_audiences');
    }
};
