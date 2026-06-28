<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psfm_qa_cycles', function (Blueprint $table): void {
            $table->id();
            $table->string('cycle_uid', 80)->unique();
            $table->string('task_title');
            $table->string('subsystem', 120)->default('Admin QA Hub');
            $table->string('status', 80)->default('Draft');
            $table->string('first_check_result', 80)->nullable();
            $table->string('second_check_result', 80)->nullable();
            $table->text('completed_fixes')->nullable();
            $table->text('double_check_results')->nullable();
            $table->text('issues_found')->nullable();
            $table->text('duplicate_summary')->nullable();
            $table->text('speed_media_summary')->nullable();
            $table->text('missing_images_summary')->nullable();
            $table->text('export_summary')->nullable();
            $table->text('crm_seo_campaign_status')->nullable();
            $table->text('connector_sync_status')->nullable();
            $table->text('particl_notes')->nullable();
            $table->text('remaining_risks')->nullable();
            $table->text('approval_requirements')->nullable();
            $table->text('next_safe_step')->nullable();
            $table->text('daily_assistant_summary')->nullable();
            $table->json('safe_improvement_list')->nullable();
            $table->json('risk_flags')->nullable();
            $table->unsignedBigInteger('created_by_admin_id')->nullable();
            $table->timestamp('first_checked_at')->nullable();
            $table->timestamp('second_checked_at')->nullable();
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'subsystem']);
            $table->index('last_checked_at');
        });

        Schema::create('psfm_qa_cycle_checks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('psfm_qa_cycle_id')
                ->constrained('psfm_qa_cycles')
                ->cascadeOnDelete();
            $table->string('check_stage', 80);
            $table->string('result', 80)->default('Needs Review');
            $table->text('summary')->nullable();
            $table->text('issues_found')->nullable();
            $table->text('duplicates_detected')->nullable();
            $table->json('safe_improvements')->nullable();
            $table->json('risky_actions')->nullable();
            $table->boolean('approval_required')->default(false);
            $table->unsignedBigInteger('checked_by_admin_id')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();

            $table->index(['check_stage', 'result']);
            $table->index('approval_required');
        });

        Schema::create('psfm_qa_export_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('psfm_qa_cycle_id')->nullable()
                ->constrained('psfm_qa_cycles')
                ->nullOnDelete();
            $table->string('format', 20);
            $table->string('scope', 80)->default('single_cycle');
            $table->string('file_name');
            $table->unsignedInteger('row_count')->default(0);
            $table->json('filters')->nullable();
            $table->unsignedBigInteger('exported_by_admin_id')->nullable();
            $table->string('permission_key', 80)->default('qa_hub.export');
            $table->timestamp('exported_at')->nullable();
            $table->timestamps();

            $table->index(['format', 'scope']);
            $table->index('exported_at');
        });

        Schema::create('psfm_qa_external_syncs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('psfm_qa_cycle_id')
                ->constrained('psfm_qa_cycles')
                ->cascadeOnDelete();
            $table->string('connector', 80);
            $table->string('external_key');
            $table->string('external_id')->nullable();
            $table->string('status', 80)->default('pending_approval');
            $table->string('action', 120)->default('sync_preview');
            $table->boolean('dedupe_checked')->default(false);
            $table->boolean('duplicate_found')->default(false);
            $table->text('request_summary')->nullable();
            $table->text('response_summary')->nullable();
            $table->string('approval_phrase')->nullable();
            $table->unsignedBigInteger('approved_by_admin_id')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['connector', 'external_key']);
            $table->index(['connector', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psfm_qa_external_syncs');
        Schema::dropIfExists('psfm_qa_export_logs');
        Schema::dropIfExists('psfm_qa_cycle_checks');
        Schema::dropIfExists('psfm_qa_cycles');
    }
};
