<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin_permission_audit_logs')) {
            return;
        }

        Schema::create('admin_permission_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_admin_id')->nullable()->index();
            $table->unsignedBigInteger('target_admin_id')->nullable()->index();
            $table->string('action', 80)->default('updated');
            $table->string('old_role_preset')->nullable();
            $table->string('new_role_preset')->nullable();
            $table->json('old_permissions')->nullable();
            $table->json('new_permissions')->nullable();
            $table->string('ip_address', 80)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_permission_audit_logs');
    }
};
