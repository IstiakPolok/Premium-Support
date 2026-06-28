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
            if (!Schema::hasColumn('seo_automation_settings', 'auto_optimization_enabled')) {
                $table->boolean('auto_optimization_enabled')->default(false)->after('auto_publish_enabled');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'auto_optimization_scope')) {
                $table->string('auto_optimization_scope', 80)->default('arabic_safe_fields')->after('auto_optimization_enabled');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'arabic_seo_health')) {
                $table->json('arabic_seo_health')->nullable()->after('keyword_list');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_arabic_seo_audit_at')) {
                $table->timestamp('last_arabic_seo_audit_at')->nullable()->after('arabic_seo_health');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_arabic_seo_audit_status')) {
                $table->string('last_arabic_seo_audit_status')->nullable()->after('last_arabic_seo_audit_at');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_arabic_seo_audit_message')) {
                $table->text('last_arabic_seo_audit_message')->nullable()->after('last_arabic_seo_audit_status');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_auto_optimization_at')) {
                $table->timestamp('last_auto_optimization_at')->nullable()->after('last_arabic_seo_audit_message');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_auto_optimization_status')) {
                $table->string('last_auto_optimization_status')->nullable()->after('last_auto_optimization_at');
            }

            if (!Schema::hasColumn('seo_automation_settings', 'last_auto_optimization_message')) {
                $table->text('last_auto_optimization_message')->nullable()->after('last_auto_optimization_status');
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
                'auto_optimization_enabled',
                'auto_optimization_scope',
                'arabic_seo_health',
                'last_arabic_seo_audit_at',
                'last_arabic_seo_audit_status',
                'last_arabic_seo_audit_message',
                'last_auto_optimization_at',
                'last_auto_optimization_status',
                'last_auto_optimization_message',
            ] as $column) {
                if (Schema::hasColumn('seo_automation_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
