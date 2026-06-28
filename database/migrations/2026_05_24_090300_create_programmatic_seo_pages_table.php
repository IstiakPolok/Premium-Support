<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('programmatic_seo_pages')) {
            return;
        }

        Schema::create('programmatic_seo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('city')->nullable();
            $table->string('service')->nullable();
            $table->string('slug')->unique();
            $table->string('url_path')->unique();
            $table->string('status')->default('draft');
            $table->string('index_status')->default('noindex,follow');
            $table->text('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('h1')->nullable();
            $table->longText('intro_content')->nullable();
            $table->longText('service_details')->nullable();
            $table->json('benefits')->nullable();
            $table->json('industries_served')->nullable();
            $table->json('faqs')->nullable();
            $table->string('cta_text')->nullable();
            $table->json('related_services')->nullable();
            $table->text('canonical_url')->nullable();
            $table->string('schema_type')->default('Service');
            $table->longText('schema_json')->nullable();
            $table->timestamps();

            $table->index(['status', 'index_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programmatic_seo_pages');
    }
};
