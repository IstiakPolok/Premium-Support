<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('seo_generation_logs')) {
            return;
        }

        Schema::create('seo_generation_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->string('status');
            $table->text('message')->nullable();
            $table->json('context')->nullable();
            $table->timestamps();

            $table->index(['action', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_generation_logs');
    }
};
