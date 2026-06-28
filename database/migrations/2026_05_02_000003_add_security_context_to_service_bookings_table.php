<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_bookings')) {
            return;
        }

        Schema::table('service_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('service_bookings', 'source_page')) {
                $table->string('source_page')->nullable()->after('website_url');
            }

            if (!Schema::hasColumn('service_bookings', 'ip_address')) {
                $table->string('ip_address', 64)->nullable()->after('source_page');
            }

            if (!Schema::hasColumn('service_bookings', 'user_agent')) {
                $table->string('user_agent', 500)->nullable()->after('ip_address');
            }

            if (!Schema::hasColumn('service_bookings', 'submitted_context')) {
                $table->json('submitted_context')->nullable()->after('user_agent');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('service_bookings')) {
            return;
        }

        Schema::table('service_bookings', function (Blueprint $table) {
            foreach (['submitted_context', 'user_agent', 'ip_address', 'source_page'] as $column) {
                if (Schema::hasColumn('service_bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
