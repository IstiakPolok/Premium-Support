<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Lead extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'uploaded_files' => 'array',
        'metadata' => 'array',
        'opportunity_score_reasons' => 'array',
        'classification_reasons' => 'array',
        'ai_missing_information' => 'array',
        'quality_score' => 'integer',
        'ai_lead_score' => 'integer',
        'ai_risk_score' => 'integer',
        'phone_valid' => 'boolean',
        'email_valid' => 'boolean',
        'follow_up_date' => 'datetime',
        'classified_at' => 'datetime',
        'ai_reviewed_at' => 'datetime',
        'last_action_at' => 'datetime',
        'last_follow_up_reminder_at' => 'datetime',
        'sales_ai_generated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Lead $lead) {
            $lead->uuid ??= (string) Str::uuid();
            $lead->status ??= self::STATUS_NEW;
            $lead->pipeline_stage ??= self::stageFromStatus($lead->status);
            $lead->security_status ??= 'clean';
        });
    }

    public const STATUS_NEW = 'New';
    public const STATUS_NEW_WEBSITE_ENQUIRY = 'New Website Enquiry';
    public const STATUS_VALIDATED = 'Validated';
    public const STATUS_CONTACTED = 'Contacted';
    public const STATUS_QUALIFIED = 'Qualified';
    public const STATUS_REVIEW = 'Review';
    public const STATUS_QUOTATION_REQUIRED = 'Quotation Required';
    public const STATUS_QUOTATION_SENT = 'Quotation Sent';
    public const STATUS_TECHNICIAN_ASSIGNED = 'Technician Assigned';
    public const STATUS_ON_THE_WAY = 'On the Way';
    public const STATUS_WORK_STARTED = 'Work Started';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_INVOICE_SENT = 'Invoice Sent';
    public const STATUS_WON = 'Won';
    public const STATUS_LOST = 'Lost';
    public const STATUS_FOLLOW_UP = 'Follow-up';
    public const STATUS_SPAM_RISK = 'Spam Risk';
    public const STATUS_QUARANTINED = 'Quarantined';
    public const STATUS_CONVERTED = 'Converted';
    public const STATUS_CLOSED = 'Closed';
    public const STATUS_SPAM = 'Spam';
    public const STATUS_DUPLICATE = 'Duplicate';
    public const STATUS_ARCHIVED = 'Archived';
    public const STATUS_SPAM_INVALID = 'Spam / Invalid';
    public const STATUS_CANCELLED = 'Cancelled';

    public const PRIORITY_LOW = 'Low';
    public const PRIORITY_MEDIUM = 'Medium';
    public const PRIORITY_HIGH = 'High';

    public const BUCKET_CLIENT = 'client';
    public const BUCKET_REVIEW = 'review';
    public const BUCKET_SPAM = 'spam';
    public const BUCKET_DUPLICATE = 'duplicate';
    public const BUCKET_JOB = 'job';
    public const BUCKET_VENDOR = 'vendor';
    public const BUCKET_ARCHIVED = 'archived';

    public const STAGE_NEW = 'New Lead';
    public const STAGE_QUALIFIED = 'Qualified';
    public const STAGE_CONTACTED = 'Contacted';
    public const STAGE_SITE_VISIT_SCHEDULED = 'Site Visit Scheduled';
    public const STAGE_QUOTATION_SENT = 'Quotation Sent';
    public const STAGE_NEGOTIATION = 'Negotiation';
    public const STAGE_OPERATIONS_STARTED = 'Operations Started';
    public const STAGE_FOLLOW_UP = 'Follow-up';
    public const STAGE_WON = 'Won';
    public const STAGE_LOST = 'Lost';
    public const STAGE_SPAM_FAKE = 'Spam/Fake';

    public static function statusOptions(): array
    {
        return [
            self::STATUS_NEW,
            self::STATUS_NEW_WEBSITE_ENQUIRY,
            self::STATUS_VALIDATED,
            self::STATUS_CONTACTED,
            self::STATUS_QUALIFIED,
            self::STATUS_REVIEW,
            self::STATUS_FOLLOW_UP,
            self::STATUS_QUOTATION_REQUIRED,
            self::STATUS_QUOTATION_SENT,
            self::STATUS_TECHNICIAN_ASSIGNED,
            self::STATUS_ON_THE_WAY,
            self::STATUS_WORK_STARTED,
            self::STATUS_COMPLETED,
            self::STATUS_INVOICE_SENT,
            self::STATUS_WON,
            self::STATUS_LOST,
            self::STATUS_SPAM_RISK,
            self::STATUS_QUARANTINED,
            self::STATUS_CONVERTED,
            self::STATUS_CLOSED,
            self::STATUS_SPAM,
            self::STATUS_DUPLICATE,
            self::STATUS_ARCHIVED,
            self::STATUS_SPAM_INVALID,
            self::STATUS_CANCELLED,
        ];
    }

    public static function badgeClass(?string $status): string
    {
        return match ($status) {
            self::STATUS_NEW => 'bg-warning text-dark',
            self::STATUS_NEW_WEBSITE_ENQUIRY => 'bg-warning text-dark',
            self::STATUS_VALIDATED, self::STATUS_CONTACTED, self::STATUS_QUALIFIED => 'bg-info text-dark',
            self::STATUS_REVIEW, self::STATUS_FOLLOW_UP => 'bg-secondary',
            self::STATUS_QUOTATION_REQUIRED, self::STATUS_QUOTATION_SENT => 'bg-primary',
            self::STATUS_TECHNICIAN_ASSIGNED, self::STATUS_ON_THE_WAY, self::STATUS_WORK_STARTED => 'bg-secondary',
            self::STATUS_COMPLETED, self::STATUS_WON, self::STATUS_CONVERTED, self::STATUS_CLOSED => 'bg-success',
            self::STATUS_LOST, self::STATUS_CANCELLED => 'bg-danger',
            self::STATUS_SPAM_RISK, self::STATUS_QUARANTINED => 'bg-danger',
            self::STATUS_SPAM, self::STATUS_SPAM_INVALID, self::STATUS_DUPLICATE, self::STATUS_ARCHIVED => 'bg-dark',
            self::STATUS_INVOICE_SENT => 'bg-light text-dark border',
            default => 'bg-light text-dark',
        };
    }

    public static function priorityOptions(): array
    {
        return [
            self::PRIORITY_LOW,
            self::PRIORITY_MEDIUM,
            self::PRIORITY_HIGH,
        ];
    }

    public static function priorityBadgeClass(?string $priority): string
    {
        return match ($priority) {
            self::PRIORITY_HIGH => 'bg-danger',
            self::PRIORITY_MEDIUM => 'bg-warning text-dark',
            self::PRIORITY_LOW => 'bg-light text-dark border',
            default => 'bg-light text-dark border',
        };
    }

    public static function reviewBuckets(): array
    {
        return [
            self::BUCKET_CLIENT => 'Main Clients',
            self::BUCKET_REVIEW => 'Review',
            self::BUCKET_SPAM => 'Spam',
            self::BUCKET_DUPLICATE => 'Duplicates',
            self::BUCKET_JOB => 'Job Applicants',
            self::BUCKET_VENDOR => 'Vendors',
            self::BUCKET_ARCHIVED => 'Archived',
        ];
    }

    public static function bucketBadgeClass(?string $bucket): string
    {
        return match ($bucket) {
            self::BUCKET_CLIENT => 'bg-success',
            self::BUCKET_REVIEW => 'bg-warning text-dark',
            self::BUCKET_SPAM => 'bg-dark',
            self::BUCKET_DUPLICATE => 'bg-secondary',
            self::BUCKET_JOB => 'bg-info text-dark',
            self::BUCKET_VENDOR => 'bg-primary',
            self::BUCKET_ARCHIVED => 'bg-light text-dark border',
            default => 'bg-light text-dark border',
        };
    }

    public static function stageOptions(): array
    {
        return [
            self::STAGE_NEW,
            self::STAGE_QUALIFIED,
            self::STAGE_CONTACTED,
            self::STAGE_SITE_VISIT_SCHEDULED,
            self::STAGE_QUOTATION_SENT,
            self::STAGE_NEGOTIATION,
            self::STAGE_WON,
            self::STAGE_OPERATIONS_STARTED,
            self::STAGE_FOLLOW_UP,
            self::STAGE_LOST,
            self::STAGE_SPAM_FAKE,
        ];
    }

    public static function stageFromStatus(?string $status): string
    {
        return match ($status) {
            self::STATUS_VALIDATED, self::STATUS_QUALIFIED => self::STAGE_QUALIFIED,
            self::STATUS_NEW_WEBSITE_ENQUIRY => self::STAGE_NEW,
            self::STATUS_CONTACTED => self::STAGE_CONTACTED,
            self::STATUS_REVIEW, self::STATUS_FOLLOW_UP => self::STAGE_FOLLOW_UP,
            self::STATUS_TECHNICIAN_ASSIGNED, self::STATUS_ON_THE_WAY => self::STAGE_SITE_VISIT_SCHEDULED,
            self::STATUS_QUOTATION_REQUIRED, self::STATUS_QUOTATION_SENT, self::STATUS_INVOICE_SENT => self::STAGE_QUOTATION_SENT,
            self::STATUS_WORK_STARTED => self::STAGE_OPERATIONS_STARTED,
            self::STATUS_WON, self::STATUS_COMPLETED, self::STATUS_CONVERTED, self::STATUS_CLOSED => self::STAGE_WON,
            self::STATUS_LOST, self::STATUS_CANCELLED => self::STAGE_LOST,
            self::STATUS_SPAM, self::STATUS_SPAM_RISK, self::STATUS_QUARANTINED, self::STATUS_DUPLICATE, self::STATUS_ARCHIVED, self::STATUS_SPAM_INVALID => self::STAGE_SPAM_FAKE,
            default => self::STAGE_NEW,
        };
    }

    public static function stageBadgeClass(?string $stage): string
    {
        return match ($stage) {
            self::STAGE_NEW => 'bg-warning text-dark',
            self::STAGE_QUALIFIED => 'bg-info text-dark',
            self::STAGE_CONTACTED => 'bg-info text-dark',
            self::STAGE_SITE_VISIT_SCHEDULED => 'bg-secondary',
            self::STAGE_QUOTATION_SENT => 'bg-primary',
            self::STAGE_NEGOTIATION => 'bg-primary',
            self::STAGE_FOLLOW_UP => 'bg-secondary',
            self::STAGE_WON => 'bg-success',
            self::STAGE_OPERATIONS_STARTED => 'bg-success',
            self::STAGE_LOST => 'bg-danger',
            self::STAGE_SPAM_FAKE => 'bg-dark',
            default => 'bg-light text-dark',
        };
    }

    public function deliveryAttempts(): HasMany
    {
        return $this->hasMany(LeadDeliveryAttempt::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->latest();
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'assigned_staff_id');
    }

    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'duplicate_of_lead_id');
    }

    public function mergedInto(): BelongsTo
    {
        return $this->belongsTo(self::class, 'merged_into_lead_id');
    }

    public function recordActivity(string $type, string $title, ?string $description = null, array $metadata = [], ?int $adminId = null): ?LeadActivity
    {
        if (!Schema::hasTable('lead_activities')) {
            return null;
        }

        return $this->activities()->create([
            'admin_id' => $adminId,
            'type' => $type,
            'title' => $title,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
}
