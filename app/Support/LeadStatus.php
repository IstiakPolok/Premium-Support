<?php

namespace App\Support;

class LeadStatus
{
    public const CONTACT_PENDING = 'pending';
    public const CONTACT_CONTACTED = 'contacted';
    public const CONTACT_QUOTED = 'quoted';
    public const CONTACT_CONFIRMED = 'confirmed';
    public const CONTACT_COMPLETED = 'completed';
    public const CONTACT_CANCELLED = 'cancelled';
    public const CONTACT_SPAM = 'spam';

    public const STATUS_PENDING = '2';
    public const STATUS_CONTACTED = '3';
    public const STATUS_QUOTED = '8';
    public const STATUS_CONFIRMED = '4';
    public const STATUS_COMPLETED = '5';
    public const STATUS_CANCELLED = '6';
    public const STATUS_SPAM = '9';

    public static function contactLabels(): array
    {
        return [
            self::CONTACT_PENDING => 'Pending',
            self::CONTACT_CONTACTED => 'Contacted',
            self::CONTACT_QUOTED => 'Quoted',
            self::CONTACT_CONFIRMED => 'Confirmed',
            self::CONTACT_COMPLETED => 'Completed',
            self::CONTACT_CANCELLED => 'Cancelled',
            self::CONTACT_SPAM => 'Spam',
        ];
    }

    public static function numericLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_CONTACTED => 'Contacted',
            self::STATUS_QUOTED => 'Quoted',
            self::STATUS_CONFIRMED => 'Confirmed',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_SPAM => 'Spam',
        ];
    }

    public static function legacyNumericLabels(): array
    {
        return [
            '0' => 'Draft',
            '1' => 'Active',
        ] + self::numericLabels();
    }

    public static function badgeClass(string $status): string
    {
        return match ($status) {
            self::CONTACT_PENDING, self::STATUS_PENDING => 'bg-warning text-dark',
            self::CONTACT_CONTACTED, self::STATUS_CONTACTED => 'bg-info text-dark',
            self::CONTACT_QUOTED, self::STATUS_QUOTED => 'bg-primary',
            self::CONTACT_CONFIRMED, self::STATUS_CONFIRMED => 'bg-secondary',
            self::CONTACT_COMPLETED, self::STATUS_COMPLETED => 'bg-success',
            self::CONTACT_CANCELLED, self::STATUS_CANCELLED => 'bg-danger',
            self::CONTACT_SPAM, self::STATUS_SPAM => 'bg-dark',
            default => 'bg-light text-dark',
        };
    }

    public static function convertedContactStatuses(): array
    {
        return [self::CONTACT_CONFIRMED, self::CONTACT_COMPLETED];
    }

    public static function convertedNumericStatuses(): array
    {
        return [self::STATUS_CONFIRMED, self::STATUS_COMPLETED];
    }
}
