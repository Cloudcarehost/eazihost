<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lead_follow_ups') && ! Schema::hasColumn('lead_follow_ups', 'reminded_at')) {
            Schema::table('lead_follow_ups', function (Blueprint $table) {
                $table->timestamp('reminded_at')->nullable()->after('completed_at');
                $table->index(['status', 'reminded_at', 'due_at'], 'lead_followups_reminder_index');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lead_follow_ups') && Schema::hasColumn('lead_follow_ups', 'reminded_at')) {
            Schema::table('lead_follow_ups', function (Blueprint $table) {
                $table->dropIndex('lead_followups_reminder_index');
                $table->dropColumn('reminded_at');
            });
        }
    }
};
