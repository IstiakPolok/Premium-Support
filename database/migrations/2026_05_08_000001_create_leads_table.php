<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('leads')) {
            return;
        }

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('domain_source')->nullable()->index();
            $table->text('page_url')->nullable();
            $table->text('referrer_url')->nullable();
            $table->string('lead_type')->index();
            $table->string('form_type')->nullable()->index();
            $table->string('source_event')->nullable()->index();
            $table->string('service_requested')->nullable();
            $table->string('service_slug')->nullable()->index();
            $table->string('city')->nullable()->index();
            $table->string('district_site_location')->nullable();
            $table->string('facility_property_type')->nullable();
            $table->string('company_name')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('mobile_whatsapp')->nullable()->index();
            $table->string('email')->nullable()->index();
            $table->string('urgency')->nullable()->index();
            $table->string('preferred_visit_time')->nullable();
            $table->string('contract_duration')->nullable();
            $table->unsignedInteger('manpower_quantity')->nullable();
            $table->json('uploaded_files')->nullable();
            $table->longText('message')->nullable();
            $table->string('status')->default('New')->index();
            $table->foreignId('assigned_staff_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->longText('internal_notes')->nullable();
            $table->timestamp('follow_up_date')->nullable()->index();
            $table->string('source_model_type')->nullable();
            $table->unsignedBigInteger('source_model_id')->nullable();
            $table->string('dedupe_key')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->string('ip_address', 80)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['source_model_type', 'source_model_id'], 'leads_source_model_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
