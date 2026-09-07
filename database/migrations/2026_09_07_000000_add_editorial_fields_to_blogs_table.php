<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addColumn = static function (string $tableName, string $column, callable $definition): void {
            if (! Schema::hasColumn($tableName, $column)) {
                Schema::table($tableName, fn (Blueprint $table) => $definition($table));
            }
        };

        $addColumn('blogs', 'quick_answer', fn (Blueprint $table) => $table->text('quick_answer')->nullable()->after('excerpt'));
        $addColumn('blogs', 'content_type', fn (Blueprint $table) => $table->string('content_type', 40)->default('article')->after('type'));
        $addColumn('blogs', 'difficulty', fn (Blueprint $table) => $table->string('difficulty', 20)->nullable()->after('content_type'));
        $addColumn('blogs', 'estimated_minutes', fn (Blueprint $table) => $table->unsignedSmallInteger('estimated_minutes')->nullable()->after('difficulty'));
        $addColumn('blogs', 'prerequisites', fn (Blueprint $table) => $table->text('prerequisites')->nullable()->after('estimated_minutes'));
        $addColumn('blogs', 'reading_time', fn (Blueprint $table) => $table->unsignedSmallInteger('reading_time')->default(1)->after('prerequisites'));
        $addColumn('blogs', 'content_updated_at', fn (Blueprint $table) => $table->timestamp('content_updated_at')->nullable()->after('published_at'));
        $addColumn('blogs', 'reviewed_at', fn (Blueprint $table) => $table->timestamp('reviewed_at')->nullable()->after('content_updated_at'));
        $addColumn('blogs', 'reviewed_by', fn (Blueprint $table) => $table->foreignId('reviewed_by')->nullable()->after('reviewed_at')->constrained('users')->nullOnDelete());
        $addColumn('blogs', 'canonical_url', fn (Blueprint $table) => $table->string('canonical_url', 2048)->nullable()->after('meta_description'));
        $addColumn('blogs', 'og_title', fn (Blueprint $table) => $table->string('og_title')->nullable()->after('canonical_url'));
        $addColumn('blogs', 'og_description', fn (Blueprint $table) => $table->text('og_description')->nullable()->after('og_title'));
        $addColumn('blogs', 'og_image', fn (Blueprint $table) => $table->string('og_image', 2048)->nullable()->after('og_description'));
        $addColumn('blogs', 'view_count', fn (Blueprint $table) => $table->unsignedBigInteger('view_count')->default(0)->after('og_image'));

        if (! Schema::hasIndex('blogs', ['type', 'published_at'])) {
            Schema::table('blogs', fn (Blueprint $table) => $table->index(['type', 'published_at']));
        }
        if (! Schema::hasIndex('blogs', ['type', 'content_updated_at'])) {
            Schema::table('blogs', fn (Blueprint $table) => $table->index(['type', 'content_updated_at']));
        }

        $addColumn('categories', 'description', fn (Blueprint $table) => $table->text('description')->nullable()->after('name'));
        $addColumn('categories', 'icon', fn (Blueprint $table) => $table->string('icon')->nullable()->after('description'));
        $addColumn('categories', 'sort_order', fn (Blueprint $table) => $table->unsignedInteger('sort_order')->default(0)->after('icon'));
        $addColumn('categories', 'is_featured', fn (Blueprint $table) => $table->boolean('is_featured')->default(false)->after('sort_order'));

        $addColumn('content_media', 'width', fn (Blueprint $table) => $table->unsignedInteger('width')->nullable()->after('size'));
        $addColumn('content_media', 'height', fn (Blueprint $table) => $table->unsignedInteger('height')->nullable()->after('width'));
    }

    public function down(): void
    {
        Schema::table('content_media', fn (Blueprint $table) => $table->dropColumn(['width', 'height']));
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn(['description', 'icon', 'sort_order', 'is_featured']));
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropIndex(['type', 'published_at']);
            $table->dropIndex(['type', 'content_updated_at']);
            $table->dropColumn([
                'quick_answer', 'content_type', 'difficulty', 'estimated_minutes', 'prerequisites',
                'reading_time', 'content_updated_at', 'reviewed_at', 'reviewed_by', 'canonical_url',
                'og_title', 'og_description', 'og_image',
            ]);
        });
    }
};
