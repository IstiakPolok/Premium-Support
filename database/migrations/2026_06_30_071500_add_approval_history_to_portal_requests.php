<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portal_requests') || Schema::hasColumn('portal_requests', 'approval_history')) {
            return;
        }

        Schema::table('portal_requests', function (Blueprint $table) {
            $table->json('approval_history')->nullable()->after('admin_note');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('portal_requests') || !Schema::hasColumn('portal_requests', 'approval_history')) {
            return;
        }

        Schema::table('portal_requests', function (Blueprint $table) {
            $table->dropColumn('approval_history');
        });
    }
};
