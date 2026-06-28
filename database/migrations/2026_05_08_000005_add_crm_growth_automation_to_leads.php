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
            if (!Schema::hasColumn('leads', 'opportunity_score')) {
                $table->unsignedSmallInteger('opportunity_score')->nullable()->index();
            }

            if (!Schema::hasColumn('leads', 'opportunity_score_reasons')) {
                $table->json('opportunity_score_reasons')->nullable();
            }

            if (!Schema::hasColumn('leads', 'quotation_draft')) {
                $table->longText('quotation_draft')->nullable();
            }

            if (!Schema::hasColumn('leads', 'last_follow_up_reminder_at')) {
                $table->timestamp('last_follow_up_reminder_at')->nullable()->index();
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
                'last_follow_up_reminder_at',
                'quotation_draft',
                'opportunity_score_reasons',
                'opportunity_score',
            ] as $column) {
                if (Schema::hasColumn('leads', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
