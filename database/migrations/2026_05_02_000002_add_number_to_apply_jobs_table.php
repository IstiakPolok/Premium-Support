<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('apply_jobs') || Schema::hasColumn('apply_jobs', 'number')) {
            return;
        }

        Schema::table('apply_jobs', function (Blueprint $table) {
            $table->string('number')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('apply_jobs') || !Schema::hasColumn('apply_jobs', 'number')) {
            return;
        }

        Schema::table('apply_jobs', function (Blueprint $table) {
            $table->dropColumn('number');
        });
    }
};
