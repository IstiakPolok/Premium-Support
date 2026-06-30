<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portal_requests')) {
            return;
        }

        Schema::table('portal_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('portal_requests', 'request_amount')) {
                $table->decimal('request_amount', 12, 2)->nullable()->after('document_type');
            }

            if (!Schema::hasColumn('portal_requests', 'currency')) {
                $table->string('currency', 3)->default('SAR')->after('request_amount');
            }

            if (!Schema::hasColumn('portal_requests', 'approval_stage')) {
                $table->string('approval_stage', 40)->default('submitted')->after('status');
            }

            if (!Schema::hasColumn('portal_requests', 'approval_role')) {
                $table->string('approval_role', 40)->nullable()->after('approval_stage');
            }

            if (!Schema::hasColumn('portal_requests', 'reviewed_by_admin_id')) {
                $table->unsignedBigInteger('reviewed_by_admin_id')->nullable()->after('approval_role');
            }

            if (!Schema::hasColumn('portal_requests', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by_admin_id');
            }

            if (!Schema::hasColumn('portal_requests', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('reviewed_at');
            }

            if (!Schema::hasColumn('portal_requests', 'workflow_context')) {
                $table->json('workflow_context')->nullable()->after('admin_note');
            }

            if (!Schema::hasColumn('portal_requests', 'priority')) {
                $table->string('priority', 20)->default('normal')->after('workflow_context');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('portal_requests')) {
            return;
        }

        Schema::table('portal_requests', function (Blueprint $table) {
            foreach ([
                'priority',
                'workflow_context',
                'admin_note',
                'reviewed_at',
                'reviewed_by_admin_id',
                'approval_role',
                'approval_stage',
                'currency',
                'request_amount',
            ] as $column) {
                if (Schema::hasColumn('portal_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
