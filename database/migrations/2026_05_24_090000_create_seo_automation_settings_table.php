<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seo_automation_settings')) {
            return;
        }

        Schema::create('seo_automation_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('daily_generation_enabled')->default(false);
            $table->boolean('auto_publish_enabled')->default(false);
            $table->string('default_generation_time', 8)->default('09:00');
            $table->string('target_country')->default('Saudi Arabia');
            $table->json('target_cities')->nullable();
            $table->json('target_services')->nullable();
            $table->json('keyword_list')->nullable();
            $table->timestamp('last_run_at')->nullable();
            $table->string('last_run_status')->nullable();
            $table->text('last_run_message')->nullable();
            $table->string('sitemap_status')->nullable();
            $table->string('robots_status')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_automation_settings');
    }
};
