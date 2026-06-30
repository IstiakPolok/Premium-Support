<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('psfm_digital_growth_audit_runs')) {
            Schema::create('psfm_digital_growth_audit_runs', function (Blueprint $table) {
                $table->id();
                $table->uuid('run_uuid')->unique();
                $table->string('status', 40)->default('pending')->index();
                $table->string('source', 40)->default('dreamhost_laravel');
                $table->unsignedBigInteger('triggered_by_admin_id')->nullable()->index();
                $table->json('sites')->nullable();
                $table->json('dashboard_scores')->nullable();
                $table->json('report_sections')->nullable();
                $table->json('developer_tasks')->nullable();
                $table->json('approval_items')->nullable();
                $table->json('access_needed')->nullable();
                $table->json('request_payload')->nullable();
                $table->json('response_payload')->nullable();
                $table->text('executive_summary')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('psfm_digital_growth_findings')) {
            Schema::create('psfm_digital_growth_findings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('audit_run_id')
                    ->constrained('psfm_digital_growth_audit_runs')
                    ->cascadeOnDelete();
                $table->string('site', 120)->nullable()->index();
                $table->string('url', 500)->nullable();
                $table->string('category', 80)->index();
                $table->string('severity', 20)->default('P3')->index();
                $table->string('status', 40)->default('open')->index();
                $table->string('owner', 120)->nullable();
                $table->string('title', 220);
                $table->text('evidence')->nullable();
                $table->text('business_impact')->nullable();
                $table->text('recommended_fix')->nullable();
                $table->longText('codex_prompt')->nullable();
                $table->boolean('approval_required')->default(true);
                $table->timestamp('last_checked_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('psfm_digital_growth_findings');
        Schema::dropIfExists('psfm_digital_growth_audit_runs');
    }
};
