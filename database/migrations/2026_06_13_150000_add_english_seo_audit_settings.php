<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('seo_automation_settings')) {
            return;
        }

        Schema::table('seo_automation_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('seo_automation_settings', 'english_seo_health')) {
                $table->json('english_seo_health')->nullable()->after('keyword_list');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_english_seo_audit_at')) {
                $table->timestamp('last_english_seo_audit_at')->nullable()->after('english_seo_health');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_english_seo_audit_status')) {
                $table->string('last_english_seo_audit_status')->nullable()->after('last_english_seo_audit_at');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_english_seo_audit_message')) {
                $table->text('last_english_seo_audit_message')->nullable()->after('last_english_seo_audit_status');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('seo_automation_settings')) {
            return;
        }

        Schema::table('seo_automation_settings', function (Blueprint $table) {
            foreach ([
                'english_seo_health',
                'last_english_seo_audit_at',
                'last_english_seo_audit_status',
                'last_english_seo_audit_message',
            ] as $column) {
                if (Schema::hasColumn('seo_automation_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
