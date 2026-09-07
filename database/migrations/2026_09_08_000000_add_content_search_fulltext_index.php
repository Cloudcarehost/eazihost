<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql' && ! Schema::hasIndex('blogs', 'blogs_content_search_fulltext')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->fullText(['title', 'excerpt', 'quick_answer', 'content'], 'blogs_content_search_fulltext');
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql' && Schema::hasIndex('blogs', 'blogs_content_search_fulltext')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropFullText('blogs_content_search_fulltext');
            });
        }
    }
};
