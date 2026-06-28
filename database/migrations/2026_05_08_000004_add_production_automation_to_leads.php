<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('leads') && (
            !Schema::hasColumn('leads', 'pipeline_stage')
            || !Schema::hasColumn('leads', 'lead_score')
            || !Schema::hasColumn('leads', 'security_status')
        )) {
            Schema::table('leads', function (Blueprint $table) {
                if (!Schema::hasColumn('leads', 'pipeline_stage')) {
                    $table->string('pipeline_stage')->default('New Lead')->after('status')->index();
                }

                if (!Schema::hasColumn('leads', 'lead_score')) {
                    $table->decimal('lead_score', 5, 2)->nullable()->after('pipeline_stage')->index();
                }

                if (!Schema::hasColumn('leads', 'security_status')) {
                    $table->string('security_status')->default('clean')->after('lead_score')->index();
                }
            });
        }

        if (Schema::hasTable('apply_jobs') && !Schema::hasColumn('apply_jobs', 'submitted_context')) {
            Schema::table('apply_jobs', function (Blueprint $table) {
                $table->json('submitted_context')->nullable()->after('spam_status');
            });
        }

        if (!Schema::hasTable('lead_activities')) {
            Schema::create('lead_activities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
                $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
                $table->string('type')->index();
                $table->string('title');
                $table->text('description')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blocked_ips')) {
            Schema::create('blocked_ips', function (Blueprint $table) {
                $table->id();
                $table->string('ip_address', 80)->unique();
                $table->string('reason')->nullable();
                $table->string('source')->default('manual')->index();
                $table->timestamp('blocked_until')->nullable()->index();
                $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lead_security_events')) {
            Schema::create('lead_security_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lead_id')->nullable()->constrained('leads')->nullOnDelete();
                $table->string('ip_address', 80)->nullable()->index();
                $table->string('event_type')->index();
                $table->unsignedSmallInteger('score')->default(0)->index();
                $table->string('action')->default('logged')->index();
                $table->json('reasons')->nullable();
                $table->json('metadata')->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_security_events');
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('lead_activities');

        if (Schema::hasTable('leads')) {
            Schema::table('leads', function (Blueprint $table) {
                foreach (['security_status', 'lead_score', 'pipeline_stage'] as $column) {
                    if (Schema::hasColumn('leads', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('apply_jobs') && Schema::hasColumn('apply_jobs', 'submitted_context')) {
            Schema::table('apply_jobs', function (Blueprint $table) {
                $table->dropColumn('submitted_context');
            });
        }
    }
};
