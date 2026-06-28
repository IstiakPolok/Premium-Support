<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('career_openings')) {
            return;
        }

        Schema::table('career_openings', function (Blueprint $table) {
            if (!Schema::hasColumn('career_openings', 'image')) {
                $table->string('image')->nullable()->after('slug');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('career_openings') || !Schema::hasColumn('career_openings', 'image')) {
            return;
        }

        Schema::table('career_openings', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
