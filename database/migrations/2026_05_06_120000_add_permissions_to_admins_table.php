<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'role_preset')) {
                $table->string('role_preset')->nullable()->after('type');
            }

            if (!Schema::hasColumn('admins', 'permissions')) {
                $table->json('permissions')->nullable()->after('role_preset');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (Schema::hasColumn('admins', 'permissions')) {
                $table->dropColumn('permissions');
            }

            if (Schema::hasColumn('admins', 'role_preset')) {
                $table->dropColumn('role_preset');
            }
        });
    }
};
