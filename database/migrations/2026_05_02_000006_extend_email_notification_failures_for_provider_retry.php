<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_notification_failures')) {
            return;
        }

        Schema::table('email_notification_failures', function (Blueprint $table) {
            if (!Schema::hasColumn('email_notification_failures', 'provider')) {
                $table->string('provider', 40)->nullable()->after('subject')->index();
            }
            if (!Schema::hasColumn('email_notification_failures', 'retry_attempts')) {
                $table->unsignedInteger('retry_attempts')->default(0)->after('from_address');
            }
            if (!Schema::hasColumn('email_notification_failures', 'last_retry_at')) {
                $table->timestamp('last_retry_at')->nullable()->after('retry_attempts');
            }
            if (!Schema::hasColumn('email_notification_failures', 'resolved_by_provider')) {
                $table->string('resolved_by_provider', 40)->nullable()->after('resolved_at');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('email_notification_failures')) {
            return;
        }

        Schema::table('email_notification_failures', function (Blueprint $table) {
            foreach (['resolved_by_provider', 'last_retry_at', 'retry_attempts', 'provider'] as $column) {
                if (Schema::hasColumn('email_notification_failures', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
