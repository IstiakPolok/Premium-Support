<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorRegistration extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SPAM = 'spam';

    protected $guarded = [];

    protected $casts = [
        'submitted_context' => 'array',
        'years_experience' => 'integer',
        'team_size' => 'integer',
        'review_checklist' => 'array',
        'validation_flags' => 'array',
        'activity_history' => 'array',
        'follow_up_date' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public static function statusLabels(): array
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_UNDER_REVIEW => 'Under Review',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_SPAM => 'Spam',
        ];
    }

    public static function badgeClass(?string $status): string
    {
        return match ($status) {
            self::STATUS_NEW => 'bg-warning text-dark',
            self::STATUS_UNDER_REVIEW => 'bg-info text-dark',
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            self::STATUS_SPAM => 'bg-dark',
            default => 'bg-light text-dark',
        };
    }

    public static function supplierCategories(): array
    {
        return [
            'Facility Management Support',
            'Manpower / Recruitment Supplier',
            'Cleaning / Housekeeping Supplier',
            'MEP / HVAC / Electrical / Plumbing',
            'Civil Works / Contracting',
            'Materials / Consumables',
            'Uniform / Workwear Supplier',
            'Equipment / Tools Supplier',
            'Logistics / Warehouse Support',
            'Other Supplier Category',
        ];
    }

    public static function fileFields(): array
    {
        return [
            'company_profile_file' => 'Company Profile',
            'cr_certificate_file' => 'CR Certificate',
            'bank_account_file' => 'Bank Account / IBAN Letter',
            'saudization_certificate_file' => 'Saudization Certificate',
            'owner_id_file' => 'Owner ID',
            'vat_certificate_file' => 'VAT Certificate',
        ];
    }

    public static function reviewChecklistLabels(): array
    {
        return [
            'category_fit' => 'Category fit is clear',
            'service_scope_quality' => 'Service scope is useful',
            'saudi_coverage' => 'Saudi coverage/cities are clear',
            'company_profile' => 'Company profile reviewed',
            'cr_certificate' => 'CR certificate reviewed',
            'bank_account' => 'Bank account / IBAN letter reviewed',
            'saudization_certificate' => 'Saudization certificate reviewed',
            'owner_id' => 'Owner ID reviewed',
            'vat_certificate' => 'VAT certificate reviewed',
            'duplicate_risk_checked' => 'Duplicate risk checked',
        ];
    }

    public static function supplierScoreBadge(?int $score): string
    {
        if ($score === null) {
            return 'bg-light text-dark';
        }

        return match (true) {
            $score >= 80 => 'bg-success',
            $score >= 60 => 'bg-primary',
            $score >= 40 => 'bg-warning text-dark',
            default => 'bg-danger',
        };
    }

    public function assignedReviewer()
    {
        return $this->belongsTo(Admin::class, 'assigned_reviewer_id');
    }

    public function erpVendor()
    {
        return $this->belongsTo(PsfmVendor::class, 'psfm_vendor_id');
    }

    public function appendActivity(string $type, string $title, ?string $description = null, array $metadata = [], ?int $adminId = null): void
    {
        $history = $this->activity_history ?: [];
        $history[] = [
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'metadata' => $metadata,
            'admin_id' => $adminId,
            'created_at' => now()->toDateTimeString(),
        ];

        $this->forceFill(['activity_history' => array_slice($history, -30)])->save();
    }
}
