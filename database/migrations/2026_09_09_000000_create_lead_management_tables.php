<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->string('lead_code', 32)->unique();
                $table->string('name', 150);
                $table->string('company_name', 150)->nullable();
                $table->string('email', 255)->nullable();
                $table->string('email_normalized', 255)->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('phone_normalized', 32)->nullable();
                $table->string('whatsapp_number', 32)->nullable();
                $table->string('alternate_phone', 50)->nullable();
                $table->string('alternate_email', 255)->nullable();
                $table->string('website_url', 2048)->nullable();
                $table->string('linkedin_url', 2048)->nullable();
                $table->string('instagram_url', 2048)->nullable();
                $table->string('facebook_url', 2048)->nullable();
                $table->string('country_code', 2)->nullable();
                $table->string('timezone', 64)->nullable();
                $table->string('preferred_contact_method', 20)->nullable();
                $table->string('preferred_contact_time', 100)->nullable();
                $table->string('source', 50)->default('manual');
                $table->string('source_detail', 255)->nullable();
                $table->string('utm_source', 120)->nullable();
                $table->string('utm_medium', 120)->nullable();
                $table->string('utm_campaign', 180)->nullable();
                $table->string('landing_page', 2048)->nullable();
                $table->string('status', 30)->default('new');
                $table->string('priority', 20)->default('warm');
                $table->unsignedTinyInteger('score')->default(0);
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->decimal('estimated_value', 14, 2)->nullable();
                $table->string('currency_code', 3)->nullable();
                $table->date('expected_close_date')->nullable();
                $table->text('development_requirements')->nullable();
                $table->text('internal_notes')->nullable();
                $table->boolean('marketing_consent')->default(false);
                $table->timestamp('marketing_consent_at')->nullable();
                $table->boolean('do_not_contact')->default(false);
                $table->string('lost_reason', 100)->nullable();
                $table->text('lost_notes')->nullable();
                $table->unsignedBigInteger('whmcs_client_id')->nullable();
                $table->timestamp('last_contacted_at')->nullable();
                $table->timestamp('last_followed_up_at')->nullable();
                $table->timestamp('next_follow_up_at')->nullable();
                $table->timestamp('converted_at')->nullable();
                $table->timestamp('lost_at')->nullable();
                $table->timestamps();

                $table->index(['status', 'assigned_to', 'next_follow_up_at'], 'leads_followup_index');
                $table->index(['source', 'status', 'created_at'], 'leads_source_status_index');
                $table->index(['email_normalized'], 'leads_email_lookup_index');
                $table->index(['phone_normalized'], 'leads_phone_lookup_index');
                $table->index(['priority', 'score'], 'leads_priority_score_index');
            });
        }

        if (! Schema::hasTable('lead_interests')) {
            Schema::create('lead_interests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->string('service_type', 40);
                // Intentionally not a foreign key: the synced WHMCS plan can be
                // removed without destroying historical sales requirements.
                $table->unsignedBigInteger('plan_id')->nullable();
                $table->string('service_name', 150)->nullable();
                $table->string('domain_name', 255)->nullable();
                $table->unsignedSmallInteger('billing_cycle_months')->nullable();
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('estimated_value', 14, 2)->nullable();
                $table->string('currency_code', 3)->nullable();
                $table->text('requirements')->nullable();
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['lead_id', 'service_type'], 'lead_interests_lookup_index');
                $table->index(['plan_id'], 'lead_interests_plan_index');
            });
        }

        if (! Schema::hasTable('lead_activities')) {
            Schema::create('lead_activities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('activity_type', 30);
                $table->string('channel', 30)->nullable();
                $table->string('subject', 255)->nullable();
                $table->longText('body')->nullable();
                $table->string('outcome', 100)->nullable();
                $table->timestamp('occurred_at');
                $table->timestamp('next_follow_up_at')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['lead_id', 'occurred_at'], 'lead_activities_timeline_index');
                $table->index(['activity_type', 'occurred_at'], 'lead_activities_type_index');
            });
        }

        if (! Schema::hasTable('lead_follow_ups')) {
            Schema::create('lead_follow_ups', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('channel', 30)->nullable();
                $table->string('status', 20)->default('pending');
                $table->timestamp('due_at');
                $table->timestamp('completed_at')->nullable();
                $table->text('note')->nullable();
                $table->string('outcome', 100)->nullable();
                $table->timestamps();

                $table->index(['status', 'due_at', 'assigned_to'], 'lead_followups_due_index');
                $table->index(['lead_id', 'status'], 'lead_followups_lead_index');
            });
        }

        if (! Schema::hasTable('lead_messages')) {
            Schema::create('lead_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('channel', 20);
                $table->string('direction', 10)->default('outbound');
                $table->string('recipient', 255)->nullable();
                $table->string('subject', 255)->nullable();
                $table->longText('body')->nullable();
                $table->string('status', 20)->default('draft');
                $table->timestamp('scheduled_at')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('failed_at')->nullable();
                $table->text('failure_reason')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['status', 'scheduled_at'], 'lead_messages_queue_index');
                $table->index(['lead_id', 'created_at'], 'lead_messages_timeline_index');
            });
        }

        if (! Schema::hasTable('lead_attachments')) {
            Schema::create('lead_attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->foreignId('lead_activity_id')->nullable()->constrained('lead_activities')->nullOnDelete();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('disk', 40)->default('private');
                $table->string('path', 1024);
                $table->string('original_name', 255);
                $table->string('mime_type', 100);
                $table->unsignedBigInteger('size');
                $table->timestamps();

                $table->index(['lead_id', 'created_at'], 'lead_attachments_lookup_index');
            });
        }

        if (! Schema::hasTable('lead_status_histories')) {
            Schema::create('lead_status_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('from_status', 30)->nullable();
                $table->string('to_status', 30);
                $table->string('reason', 100)->nullable();
                $table->text('note')->nullable();
                $table->timestamp('changed_at');
                $table->timestamps();

                $table->index(['lead_id', 'changed_at'], 'lead_status_history_index');
                $table->index(['to_status', 'changed_at'], 'lead_status_report_index');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_status_histories');
        Schema::dropIfExists('lead_attachments');
        Schema::dropIfExists('lead_messages');
        Schema::dropIfExists('lead_follow_ups');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('lead_interests');
        Schema::dropIfExists('leads');
    }
};
