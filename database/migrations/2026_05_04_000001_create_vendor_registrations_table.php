<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('phone');
            $table->string('city');
            $table->string('supplier_category');
            $table->text('service_scope');
            $table->text('message');
            $table->string('cr_number')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('website')->nullable();
            $table->unsignedSmallInteger('years_experience')->nullable();
            $table->unsignedInteger('team_size')->nullable();
            $table->text('coverage_cities')->nullable();
            $table->string('company_profile_file')->nullable();
            $table->string('cr_certificate_file')->nullable();
            $table->string('vat_certificate_file')->nullable();
            $table->string('status')->default('new')->index();
            $table->string('source_page')->nullable();
            $table->string('ip_address', 64)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->json('submitted_context')->nullable();
            $table->timestamps();

            $table->index(['email', 'created_at']);
            $table->index(['phone', 'created_at']);
            $table->index('supplier_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_registrations');
    }
};
