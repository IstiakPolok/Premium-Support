<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seo_topic_queues')) {
            return;
        }

        Schema::create('seo_topic_queues', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('slug')->unique();
            $table->string('focus_keyword')->nullable();
            $table->text('secondary_keywords')->nullable();
            $table->string('target_service_slug')->nullable();
            $table->string('target_city')->nullable();
            $table->string('category')->nullable();
            $table->string('status')->default('queued');
            $table->string('source')->default('seed');
            $table->unsignedBigInteger('generated_blog_id')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'used_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_topic_queues');
    }
};
