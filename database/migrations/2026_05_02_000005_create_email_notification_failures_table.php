<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_notification_failures', function (Blueprint $table) {
            $table->id();
            $table->string('form_type', 80)->index();
            $table->unsignedBigInteger('record_id')->nullable()->index();
            $table->string('recipient')->nullable();
            $table->string('subject')->nullable();
            $table->text('error_message');
            $table->string('mailer')->nullable();
            $table->string('smtp_host')->nullable();
            $table->string('from_address')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_notification_failures');
    }
};
