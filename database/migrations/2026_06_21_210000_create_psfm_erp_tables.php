<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psfm_employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique();
            $table->string('full_name');
            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->decimal('salary', 12, 2)->nullable();
            $table->string('salary_currency', 3)->default('SAR');
            $table->string('attendance_status')->default('not_marked');
            $table->decimal('leave_balance', 8, 2)->default(0);
            $table->string('contract_status')->default('active');
            $table->date('joining_date')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('location')->nullable();
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['department', 'status']);
            $table->index('contract_status');
        });

        Schema::create('psfm_vendors', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code')->unique();
            $table->string('company_name');
            $table->string('category')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('cr_number')->nullable();
            $table->date('cr_expiry_date')->nullable();
            $table->string('vat_number')->nullable();
            $table->string('verification_status')->default('pending');
            $table->json('documents')->nullable();
            $table->decimal('performance_rating', 3, 2)->nullable();
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['verification_status', 'status']);
            $table->index('cr_expiry_date');
        });

        Schema::create('psfm_erp_clients', function (Blueprint $table) {
            $table->id();
            $table->string('client_code')->unique();
            $table->string('company_name');
            $table->string('sector')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('contract_title')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->decimal('contract_value', 14, 2)->nullable();
            $table->string('contract_status')->default('active');
            $table->string('service_request_status')->default('open');
            $table->unsignedInteger('open_service_requests')->default(0);
            $table->unsignedInteger('open_work_orders')->default(0);
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['contract_status', 'status']);
            $table->index('contract_end_date');
        });

        Schema::create('psfm_payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_reference')->unique();
            $table->foreignId('employee_id')->nullable()->constrained('psfm_employees')->nullOnDelete();
            $table->string('employee_code')->nullable();
            $table->string('employee_name');
            $table->string('department')->nullable();
            $table->date('period_month');
            $table->decimal('basic_salary', 12, 2)->default(0);
            $table->decimal('allowances', 12, 2)->default(0);
            $table->decimal('deductions', 12, 2)->default(0);
            $table->decimal('net_salary', 12, 2)->default(0);
            $table->string('payment_status')->default('pending');
            $table->timestamp('processed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['period_month', 'payment_status']);
        });

        Schema::create('psfm_attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('psfm_employees')->nullOnDelete();
            $table->string('employee_code')->nullable();
            $table->string('employee_name');
            $table->date('work_date');
            $table->string('shift')->nullable();
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('attendance_status')->default('present');
            $table->decimal('overtime_hours', 8, 2)->default(0);
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['work_date', 'attendance_status']);
            $table->index('employee_code');
        });

        Schema::create('psfm_compliance_documents', function (Blueprint $table) {
            $table->id();
            $table->string('owner_type')->default('employee');
            $table->string('owner_name');
            $table->string('document_type');
            $table->string('document_number')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status')->default('valid');
            $table->unsignedInteger('reminder_days')->default(30);
            $table->string('file_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['owner_type', 'document_type']);
            $table->index(['expiry_date', 'status']);
        });

        Schema::create('psfm_operations_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('audience_role')->default('admin');
            $table->string('priority')->default('normal');
            $table->string('category')->default('operations');
            $table->text('message');
            $table->date('due_date')->nullable();
            $table->string('status')->default('open');
            $table->string('source_route')->nullable();
            $table->timestamps();

            $table->index(['audience_role', 'status']);
            $table->index(['due_date', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psfm_operations_notifications');
        Schema::dropIfExists('psfm_compliance_documents');
        Schema::dropIfExists('psfm_attendance_records');
        Schema::dropIfExists('psfm_payroll_runs');
        Schema::dropIfExists('psfm_erp_clients');
        Schema::dropIfExists('psfm_vendors');
        Schema::dropIfExists('psfm_employees');
    }
};
