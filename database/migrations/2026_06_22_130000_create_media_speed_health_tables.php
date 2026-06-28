<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psfm_media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('file_path')->unique();
            $table->string('disk')->default('local');
            $table->string('file_name');
            $table->string('extension', 20)->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->string('sha256', 80)->nullable()->index();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('asset_type', 80)->default('image');
            $table->string('service_category', 160)->nullable();
            $table->string('upload_source', 160)->nullable();
            $table->string('optimization_status', 80)->default('not_reviewed');
            $table->string('duplicate_status', 80)->default('unique');
            $table->unsignedBigInteger('duplicate_of_id')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->foreign('duplicate_of_id')
                ->references('id')
                ->on('psfm_media_assets')
                ->nullOnDelete();
        });

        Schema::create('psfm_media_asset_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psfm_media_asset_id')->nullable()
                ->constrained('psfm_media_assets')
                ->nullOnDelete();
            $table->string('source_type', 160);
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('source_field', 160)->nullable();
            $table->string('page_url')->nullable();
            $table->string('section_label')->nullable();
            $table->string('referenced_path')->nullable();
            $table->string('alt_text')->nullable();
            $table->boolean('exists')->default(false);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->index(['source_type', 'source_id']);
            $table->index('exists');
        });

        Schema::create('psfm_media_audit_runs', function (Blueprint $table) {
            $table->id();
            $table->string('scan_type', 80)->default('full');
            $table->string('status', 80)->default('completed');
            $table->unsignedInteger('pages_checked')->default(0);
            $table->unsignedInteger('assets_checked')->default(0);
            $table->unsignedInteger('issues_found')->default(0);
            $table->unsignedInteger('issues_fixed')->default(0);
            $table->unsignedInteger('duplicates_found')->default(0);
            $table->unsignedInteger('missing_images_found')->default(0);
            $table->unsignedInteger('large_assets_found')->default(0);
            $table->json('summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('psfm_media_audit_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psfm_media_audit_run_id')->nullable()
                ->constrained('psfm_media_audit_runs')
                ->nullOnDelete();
            $table->foreignId('psfm_media_asset_id')->nullable()
                ->constrained('psfm_media_assets')
                ->nullOnDelete();
            $table->string('page_url')->nullable();
            $table->string('issue_type', 80);
            $table->string('affected_section')->nullable();
            $table->text('current_problem')->nullable();
            $table->text('business_impact')->nullable();
            $table->text('seo_impact')->nullable();
            $table->text('recommended_fix')->nullable();
            $table->string('existing_asset_to_reuse')->nullable();
            $table->boolean('new_asset_needed')->default(false);
            $table->string('duplicate_risk', 40)->default('Low');
            $table->boolean('approval_required')->default(false);
            $table->string('assigned_agent')->nullable();
            $table->string('priority', 40)->default('Medium');
            $table->string('recheck_status', 80)->default('New');
            $table->string('status', 80)->default('New');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['issue_type', 'status']);
            $table->index(['priority', 'recheck_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psfm_media_audit_issues');
        Schema::dropIfExists('psfm_media_audit_runs');
        Schema::dropIfExists('psfm_media_asset_usages');
        Schema::dropIfExists('psfm_media_assets');
    }
};
