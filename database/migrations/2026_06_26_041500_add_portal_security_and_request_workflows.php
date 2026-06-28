<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'force_password_reset')) {
                $table->boolean('force_password_reset')->default(false)->after('last_login_at');
            }
            if (!Schema::hasColumn('users', 'password_changed_at')) {
                $table->timestamp('password_changed_at')->nullable()->after('force_password_reset');
            }
            if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('password_changed_at');
            }
            if (!Schema::hasColumn('users', 'two_factor_code')) {
                $table->string('two_factor_code', 255)->nullable()->after('two_factor_enabled');
            }
            if (!Schema::hasColumn('users', 'two_factor_expires_at')) {
                $table->timestamp('two_factor_expires_at')->nullable()->after('two_factor_code');
            }
            if (!Schema::hasColumn('users', 'two_factor_verified_at')) {
                $table->timestamp('two_factor_verified_at')->nullable()->after('two_factor_expires_at');
            }
            if (!Schema::hasColumn('users', 'last_portal_invite_sent_at')) {
                $table->timestamp('last_portal_invite_sent_at')->nullable()->after('two_factor_verified_at');
            }
        });

        if (!Schema::hasTable('portal_login_activities')) {
            Schema::create('portal_login_activities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('portal_type', 40)->nullable();
                $table->string('login_identifier')->nullable();
                $table->string('status', 40)->default('success');
                $table->string('message')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();

                $table->index(['portal_type', 'status']);
                $table->index('created_at');
            });
        }

        if (!Schema::hasTable('portal_invites')) {
            Schema::create('portal_invites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('portal_type', 40);
                $table->string('token_hash', 128)->unique();
                $table->string('email');
                $table->timestamp('expires_at');
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('accepted_at')->nullable();
                $table->unsignedBigInteger('created_by_admin_id')->nullable();
                $table->timestamps();

                $table->index(['portal_type', 'expires_at']);
            });
        }

        if (!Schema::hasTable('portal_requests')) {
            Schema::create('portal_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('portal_type', 40);
                $table->string('request_type', 60);
                $table->string('subject');
                $table->text('message')->nullable();
                $table->string('status', 40)->default('submitted');
                $table->string('document_type')->nullable();
                $table->string('file_path')->nullable();
                $table->date('date_from')->nullable();
                $table->date('date_to')->nullable();
                $table->timestamps();

                $table->index(['portal_type', 'request_type', 'status']);
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_requests');
        Schema::dropIfExists('portal_invites');
        Schema::dropIfExists('portal_login_activities');

        Schema::table('users', function (Blueprint $table) {
            foreach ([
                'last_portal_invite_sent_at',
                'two_factor_verified_at',
                'two_factor_expires_at',
                'two_factor_code',
                'two_factor_enabled',
                'password_changed_at',
                'force_password_reset',
            ] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
