<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('apply_jobs')) {
            return;
        }

        Schema::table('apply_jobs', function (Blueprint $table) {
            if (!Schema::hasColumn('apply_jobs', 'source_page')) {
                $table->string('source_page')->nullable()->after('ip');
            }

            if (!Schema::hasColumn('apply_jobs', 'user_agent')) {
                $table->string('user_agent', 500)->nullable()->after('source_page');
            }

            if (!Schema::hasColumn('apply_jobs', 'spam_status')) {
                $table->string('spam_status')->default('clean')->after('user_agent');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('apply_jobs')) {
            return;
        }

        Schema::table('apply_jobs', function (Blueprint $table) {
            foreach (['spam_status', 'user_agent', 'source_page'] as $column) {
                if (Schema::hasColumn('apply_jobs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
