<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'opportunity_grade')) {
                $table->string('opportunity_grade', 40)->nullable()->after('opportunity_score')->index();
            }

            if (!Schema::hasColumn('leads', 'recommended_next_action')) {
                $table->string('recommended_next_action')->nullable()->after('opportunity_score_reasons');
            }

            if (!Schema::hasColumn('leads', 'follow_up_draft')) {
                $table->longText('follow_up_draft')->nullable()->after('quotation_draft');
            }

            if (!Schema::hasColumn('leads', 'sales_ai_mode')) {
                $table->string('sales_ai_mode', 80)->nullable()->after('follow_up_draft');
            }

            if (!Schema::hasColumn('leads', 'sales_ai_generated_at')) {
                $table->timestamp('sales_ai_generated_at')->nullable()->after('sales_ai_mode')->index();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            foreach ([
                'sales_ai_generated_at',
                'sales_ai_mode',
                'follow_up_draft',
                'recommended_next_action',
                'opportunity_grade',
            ] as $column) {
                if (Schema::hasColumn('leads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
