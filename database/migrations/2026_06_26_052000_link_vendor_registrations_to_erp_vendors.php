<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_registrations', 'psfm_vendor_id')) {
                $table->foreignId('psfm_vendor_id')
                    ->nullable()
                    ->after('status')
                    ->constrained('psfm_vendors')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('vendor_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('vendor_registrations', 'psfm_vendor_id')) {
                $table->dropConstrainedForeignId('psfm_vendor_id');
            }
        });
    }
};
