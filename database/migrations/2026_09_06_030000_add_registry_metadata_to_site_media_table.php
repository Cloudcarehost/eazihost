<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_media', function (Blueprint $table): void {
            $table->string('page_label', 160)->nullable()->after('page_key');
            $table->string('section_label', 160)->nullable()->after('section_key');
            $table->text('description')->nullable()->after('label');
            $table->string('page_url')->nullable()->after('fallback_path');
            $table->string('anchor', 120)->nullable()->after('page_url');
            $table->unsignedInteger('recommended_width')->nullable()->after('height');
            $table->unsignedInteger('recommended_height')->nullable()->after('recommended_width');
        });
    }

    public function down(): void
    {
        Schema::table('site_media', function (Blueprint $table): void {
            $table->dropColumn([
                'page_label',
                'section_label',
                'description',
                'page_url',
                'anchor',
                'recommended_width',
                'recommended_height',
            ]);
        });
    }
};
