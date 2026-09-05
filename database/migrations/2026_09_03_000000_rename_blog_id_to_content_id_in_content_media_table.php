<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('content_media')
            || ! Schema::hasColumn('content_media', 'blog_id')
            || Schema::hasColumn('content_media', 'content_id')) {
            return;
        }

        Schema::table('content_media', function (Blueprint $table) {
            $table->dropForeign(['blog_id']);
            $table->dropIndex(['blog_id', 'created_at']);
        });

        Schema::table('content_media', function (Blueprint $table) {
            $table->renameColumn('blog_id', 'content_id');
        });

        Schema::table('content_media', function (Blueprint $table) {
            $table->foreign('content_id')->references('id')->on('blogs')->cascadeOnDelete();
            $table->index(['content_id', 'created_at']);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('content_media')
            || ! Schema::hasColumn('content_media', 'content_id')
            || Schema::hasColumn('content_media', 'blog_id')) {
            return;
        }

        Schema::table('content_media', function (Blueprint $table) {
            $table->dropForeign(['content_id']);
            $table->dropIndex(['content_id', 'created_at']);
        });

        Schema::table('content_media', function (Blueprint $table) {
            $table->renameColumn('content_id', 'blog_id');
        });

        Schema::table('content_media', function (Blueprint $table) {
            $table->foreign('blog_id')->references('id')->on('blogs')->cascadeOnDelete();
            $table->index(['blog_id', 'created_at']);
        });
    }
};
