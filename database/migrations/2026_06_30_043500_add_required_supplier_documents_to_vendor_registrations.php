<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_registrations', 'bank_account_file')) {
                $table->string('bank_account_file')->nullable();
            }

            if (!Schema::hasColumn('vendor_registrations', 'saudization_certificate_file')) {
                $table->string('saudization_certificate_file')->nullable();
            }

            if (!Schema::hasColumn('vendor_registrations', 'owner_id_file')) {
                $table->string('owner_id_file')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendor_registrations', function (Blueprint $table) {
            foreach (['bank_account_file', 'saudization_certificate_file', 'owner_id_file'] as $column) {
                if (Schema::hasColumn('vendor_registrations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
