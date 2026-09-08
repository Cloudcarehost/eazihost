<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('lead_quotations')) {
            Schema::create('lead_quotations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->string('quote_number', 40)->unique();
                $table->string('public_token', 80)->unique();
                $table->string('status', 20)->default('draft');
                $table->string('currency_code', 3);
                $table->decimal('subtotal', 14, 2)->default(0);
                $table->decimal('discount_amount', 14, 2)->default(0);
                $table->decimal('tax_amount', 14, 2)->default(0);
                $table->decimal('total', 14, 2)->default(0);
                $table->date('valid_until')->nullable();
                $table->longText('terms')->nullable();
                $table->longText('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->unsignedBigInteger('whmcs_order_id')->nullable();
                $table->timestamp('issued_at')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('viewed_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('expired_at')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->index(['lead_id', 'status', 'created_at'], 'lead_quotes_listing_index');
                $table->index(['status', 'valid_until'], 'lead_quotes_expiry_index');
            });
        }

        if (! Schema::hasTable('lead_quotation_items')) {
            Schema::create('lead_quotation_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_quotation_id')->constrained('lead_quotations')->cascadeOnDelete();
                $table->unsignedBigInteger('plan_id')->nullable();
                $table->string('item_type', 30)->default('service');
                $table->string('name', 255);
                $table->text('description')->nullable();
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('unit_price', 14, 2);
                $table->decimal('line_total', 14, 2);
                $table->unsignedSmallInteger('billing_cycle_months')->nullable();
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->index(['lead_quotation_id', 'sort_order'], 'lead_quote_items_index');
            });
        }

        if (! Schema::hasTable('lead_quotation_events')) {
            Schema::create('lead_quotation_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_quotation_id')->constrained('lead_quotations')->cascadeOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('event_type', 30);
                $table->text('note')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('occurred_at');
                $table->timestamps();
                $table->index(['lead_quotation_id', 'occurred_at'], 'lead_quote_events_index');
            });
        }

        if (! Schema::hasTable('lead_workflow_rules')) {
            Schema::create('lead_workflow_rules', function (Blueprint $table) {
                $table->id();
                $table->string('code', 80)->unique();
                $table->string('name', 150);
                $table->string('trigger_type', 50);
                $table->json('conditions')->nullable();
                $table->json('actions');
                $table->boolean('is_active')->default(true);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();
                $table->index(['trigger_type', 'is_active'], 'lead_workflows_trigger_index');
            });
        }

        if (! Schema::hasTable('lead_workflow_runs')) {
            Schema::create('lead_workflow_runs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_workflow_rule_id')->constrained('lead_workflow_rules')->cascadeOnDelete();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->string('run_key', 120);
                $table->string('status', 20)->default('completed');
                $table->json('result')->nullable();
                $table->timestamp('ran_at');
                $table->timestamps();
                $table->unique(['lead_workflow_rule_id', 'lead_id', 'run_key'], 'lead_workflow_run_unique');
                $table->index(['lead_id', 'ran_at'], 'lead_workflow_runs_lead_index');
            });
        }

        if (Schema::hasTable('lead_messages') && ! Schema::hasColumn('lead_messages', 'provider')) {
            Schema::table('lead_messages', function (Blueprint $table) {
                $table->string('provider', 30)->nullable()->after('channel');
                $table->string('provider_message_id', 255)->nullable()->after('status');
                $table->timestamp('delivered_at')->nullable()->after('sent_at');
                $table->timestamp('read_at')->nullable()->after('delivered_at');
                $table->index(['provider', 'provider_message_id'], 'lead_messages_provider_index');
            });
        }

        if (Schema::hasTable('leads') && ! Schema::hasColumn('leads', 'whmcs_synced_at')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->timestamp('whmcs_synced_at')->nullable()->after('whmcs_client_id');
            });
        }

        DB::table('lead_workflow_rules')->upsert([
            ['code' => 'new-lead-first-contact', 'name' => 'New lead first-contact reminder', 'trigger_type' => 'new_lead_uncontacted', 'conditions' => json_encode(['age_minutes' => 120]), 'actions' => json_encode(['create_follow_up' => ['channel' => 'phone', 'note' => 'First contact is due.']]), 'is_active' => true, 'sort_order' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'inactive-lead-follow-up', 'name' => 'Inactive lead follow-up reminder', 'trigger_type' => 'inactive_lead', 'conditions' => json_encode(['inactive_days' => 7]), 'actions' => json_encode(['create_follow_up' => ['channel' => 'email', 'note' => 'No recent activity; follow up with this lead.']]), 'is_active' => true, 'sort_order' => 20, 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'trigger_type', 'conditions', 'actions', 'is_active', 'sort_order', 'updated_at']);
    }

    public function down(): void
    {
        if (Schema::hasTable('leads') && Schema::hasColumn('leads', 'whmcs_synced_at')) Schema::table('leads', fn (Blueprint $table) => $table->dropColumn('whmcs_synced_at'));
        if (Schema::hasTable('lead_messages') && Schema::hasColumn('lead_messages', 'provider')) Schema::table('lead_messages', function (Blueprint $table) { $table->dropIndex('lead_messages_provider_index'); $table->dropColumn(['provider', 'provider_message_id', 'delivered_at', 'read_at']); });
        Schema::dropIfExists('lead_workflow_runs');
        Schema::dropIfExists('lead_workflow_rules');
        Schema::dropIfExists('lead_quotation_events');
        Schema::dropIfExists('lead_quotation_items');
        Schema::dropIfExists('lead_quotations');
    }
};
