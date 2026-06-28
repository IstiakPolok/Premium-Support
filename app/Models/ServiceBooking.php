<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceBooking extends Model
{
    public const STAGE_NEW = 'new';
    public const STAGE_REVIEWED = 'reviewed';
    public const STAGE_SITE_VISIT_REQUIRED = 'site_visit_required';
    public const STAGE_QUOTATION_REQUIRED = 'quotation_required';
    public const STAGE_QUOTATION_SENT = 'quotation_sent';
    public const STAGE_SCHEDULED = 'scheduled';
    public const STAGE_IN_PROGRESS = 'in_progress';
    public const STAGE_COMPLETED = 'completed';
    public const STAGE_CANCELLED = 'cancelled';
    public const STAGE_SPAM = 'spam';

    protected $guarded = [];

    protected $casts = [
        'submitted_context' => 'array',
        'validation_flags' => 'array',
        'activity_history' => 'array',
        'follow_up_date' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public static function pipelineStageLabels(): array
    {
        return [
            self::STAGE_NEW => 'New',
            self::STAGE_REVIEWED => 'Reviewed',
            self::STAGE_SITE_VISIT_REQUIRED => 'Site Visit Required',
            self::STAGE_QUOTATION_REQUIRED => 'Quotation Required',
            self::STAGE_QUOTATION_SENT => 'Quotation Sent',
            self::STAGE_SCHEDULED => 'Scheduled',
            self::STAGE_IN_PROGRESS => 'In Progress',
            self::STAGE_COMPLETED => 'Completed',
            self::STAGE_CANCELLED => 'Cancelled',
            self::STAGE_SPAM => 'Spam',
        ];
    }

    public static function pipelineBadgeClass(?string $stage): string
    {
        return match ($stage) {
            self::STAGE_NEW => 'bg-warning text-dark',
            self::STAGE_REVIEWED => 'bg-info text-dark',
            self::STAGE_SITE_VISIT_REQUIRED, self::STAGE_QUOTATION_REQUIRED => 'bg-primary',
            self::STAGE_QUOTATION_SENT, self::STAGE_SCHEDULED => 'bg-secondary',
            self::STAGE_IN_PROGRESS => 'bg-dark',
            self::STAGE_COMPLETED => 'bg-success',
            self::STAGE_CANCELLED => 'bg-danger',
            self::STAGE_SPAM => 'bg-dark',
            default => 'bg-light text-dark',
        };
    }

    public static function stageFromStatus(?string $status): string
    {
        return match ((string) $status) {
            '5' => self::STAGE_COMPLETED,
            '6' => self::STAGE_CANCELLED,
            '8' => self::STAGE_QUOTATION_SENT,
            '9' => self::STAGE_SPAM,
            '3', '4' => self::STAGE_REVIEWED,
            default => self::STAGE_NEW,
        };
    }

    public function assignedStaff()
    {
        return $this->belongsTo(Admin::class, 'assigned_staff_id');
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
