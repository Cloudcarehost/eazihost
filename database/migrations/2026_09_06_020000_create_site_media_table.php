<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_media', function (Blueprint $table): void {
            $table->id();
            $table->string('media_key', 160)->unique();
            $table->string('page_key', 100)->index();
            $table->string('section_key', 100)->index();
            $table->string('slot_key', 100)->default('primary');
            $table->string('label', 160);
            $table->string('asset_type', 30)->default('image');
            $table->string('disk', 50)->default('public');
            $table->string('path')->nullable()->unique();
            $table->string('fallback_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(
                ['page_key', 'section_key', 'slot_key'],
                'site_media_page_section_slot_unique'
            );
        });

        $now = now();
        $heroSlots = [
            ['homepage', 'Homepage', 'images/vectors/homepage-hero.svg'],
            ['shared-hosting', 'Shared Hosting', 'images/vectors/shared-hosting.svg'],
            ['wordpress-hosting', 'WordPress Hosting', 'images/vectors/wordpress-hosting.svg'],
            ['woocommerce-hosting', 'WooCommerce Hosting', 'images/vectors/woocommerce-hosting.svg'],
            ['vps-hosting', 'VPS Hosting', 'images/vectors/vps-hosting.svg'],
            ['dedicated-server', 'Dedicated Server', 'images/vectors/dedicated-hero.svg'],
            ['reseller-hosting', 'Reseller Hosting', 'images/vectors/reseller-hosting.svg'],
            ['nodejs-hosting', 'Node.js Hosting', 'images/vectors/nodejs-hosting.svg'],
            ['ssl', 'SSL', 'images/vectors/ssl-hero.svg'],
        ];

        DB::table('site_media')->insert(array_map(
            static fn (array $slot, int $index): array => [
                'media_key' => $slot[0].'.hero.primary',
                'page_key' => $slot[0],
                'section_key' => 'hero',
                'slot_key' => 'primary',
                'label' => $slot[1].' Hero Image',
                'asset_type' => 'image',
                'disk' => 'public',
                'path' => null,
                'fallback_path' => $slot[2],
                'alt_text' => $slot[1].' illustration',
                'is_active' => true,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $heroSlots,
            array_keys($heroSlots)
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('site_media');
    }
};
