<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PortalRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date_from' => 'date',
        'date_to' => 'date',
        'request_amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
        'workflow_context' => 'array',
        'approval_history' => 'array',
    ];

    public const EMPLOYEE_TYPES = [
        'employee_leave' => 'Leave Request',
        'food_allowance' => 'Food Allowance Request',
        'salary_advance' => 'Salary Advance Request',
        'expense_claim' => 'Expense / Reimbursement Request',
        'employee_document' => 'Employee Document Update',
    ];

    public const SUPPLIER_TYPES = [
        'supplier_document' => 'Supplier Document Submission',
        'supplier_quotation' => 'Supplier Quotation / Request Visibility',
    ];

    public const STATUS_OPTIONS = [
        'submitted' => 'Submitted',
        'in_review' => 'In Review',
        'needs_information' => 'Needs Information',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'closed' => 'Closed',
    ];

    public const APPROVAL_ROLES = [
        'hr' => 'HR',
        'operations' => 'Operations',
        'finance' => 'Finance',
        'procurement' => 'Procurement',
        'management' => 'Management',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by_admin_id');
    }

    public function typeLabel(): string
    {
        return self::typeOptions()[$this->request_type] ?? Str::headline((string) $this->request_type);
    }

    public function statusLabel(): string
    {
        return self::STATUS_OPTIONS[$this->status] ?? Str::headline((string) $this->status);
    }

    public function approvalRoleLabel(): string
    {
        return self::APPROVAL_ROLES[$this->approval_role] ?? Str::headline((string) ($this->approval_role ?: 'Review'));
    }

    public function amountLabel(): string
    {
        if ($this->request_amount === null || $this->request_amount === '') {
            return 'N/A';
        }

        return trim(($this->currency ?: 'SAR') . ' ' . number_format((float) $this->request_amount, 2));
    }

    public function appendApprovalHistory(array $entry): void
    {
        $history = collect($this->approval_history ?: [])
            ->filter(fn ($item) => is_array($item))
            ->values();

        $history->push($entry);

        $this->approval_history = $history->take(-20)->values()->all();
    }

    public static function typeOptions(): array
    {
        return self::EMPLOYEE_TYPES + self::SUPPLIER_TYPES;
    }

    public static function approvalRoleFor(string $requestType, string $portalType): string
    {
        if ($portalType === 'vendor') {
            return $requestType === 'supplier_quotation' ? 'procurement' : 'operations';
        }

        return match ($requestType) {
            'employee_leave', 'employee_document' => 'hr',
            'food_allowance' => 'operations',
            'salary_advance', 'expense_claim' => 'finance',
            default => 'management',
        };
    }
}
