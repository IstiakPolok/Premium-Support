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
            if (!Schema::hasColumn('leads', 'ai_summary')) {
                $table->text('ai_summary')->nullable()->after('classification_reasons');
            }

            if (!Schema::hasColumn('leads', 'ai_detected_intent')) {
                $table->string('ai_detected_intent')->nullable()->after('ai_summary')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_service_classification')) {
                $table->string('ai_service_classification')->nullable()->after('ai_detected_intent')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_language')) {
                $table->string('ai_language', 40)->nullable()->after('ai_service_classification')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_urgency')) {
                $table->string('ai_urgency', 40)->nullable()->after('ai_language')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_missing_information')) {
                $table->json('ai_missing_information')->nullable()->after('ai_urgency');
            }

            if (!Schema::hasColumn('leads', 'ai_lead_score')) {
                $table->unsignedTinyInteger('ai_lead_score')->nullable()->after('ai_missing_information')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_risk_score')) {
                $table->unsignedTinyInteger('ai_risk_score')->nullable()->after('ai_lead_score')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_recommended_next_action')) {
                $table->string('ai_recommended_next_action')->nullable()->after('ai_risk_score');
            }

            if (!Schema::hasColumn('leads', 'ai_reply_draft')) {
                $table->longText('ai_reply_draft')->nullable()->after('ai_recommended_next_action');
            }

            if (!Schema::hasColumn('leads', 'ai_mode')) {
                $table->string('ai_mode', 80)->nullable()->after('ai_reply_draft')->index();
            }

            if (!Schema::hasColumn('leads', 'ai_reviewed_at')) {
                $table->timestamp('ai_reviewed_at')->nullable()->after('ai_mode')->index();
            }

            if (!Schema::hasColumn('leads', 'quarantine_reason')) {
                $table->text('quarantine_reason')->nullable()->after('ai_reviewed_at');
            }

            if (!Schema::hasColumn('leads', 'merged_into_lead_id')) {
                $table->foreignId('merged_into_lead_id')->nullable()->after('quarantine_reason')->constrained('leads')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('leads')) {
            return;
        }

        Schema::table('leads', function (Blueprint $table) {
            if (Schema::hasColumn('leads', 'merged_into_lead_id')) {
                $table->dropConstrainedForeignId('merged_into_lead_id');
            }

            foreach ([
                'quarantine_reason',
                'ai_reviewed_at',
                'ai_mode',
                'ai_reply_draft',
                'ai_recommended_next_action',
                'ai_risk_score',
                'ai_lead_score',
                'ai_missing_information',
                'ai_urgency',
                'ai_language',
                'ai_service_classification',
                'ai_detected_intent',
                'ai_summary',
            ] as $column) {
                if (Schema::hasColumn('leads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
