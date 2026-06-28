<?php

namespace App\Support;

use App\Models\ApplyJob;
use App\Models\Contact;
use App\Models\ServiceBooking;
use Illuminate\Database\Eloquent\Builder;

class LeadFollowUp
{
    public static function cutoff()
    {
        return now()->subHours(24);
    }

    public static function contactQuery(): Builder
    {
        return Contact::query()
            ->where(function ($query) {
                $query->whereNull('status')->orWhere('status', LeadStatus::CONTACT_PENDING);
            })
            ->where(function ($query) {
                $query->whereNull('spam_status')->orWhere('spam_status', 'clean');
            })
            ->where('created_at', '<=', self::cutoff());
    }

    public static function serviceBookingQuery(): Builder
    {
        return ServiceBooking::query()
            ->where('status', 2)
            ->where('created_at', '<=', self::cutoff());
    }

    public static function jobApplicationQuery(): Builder
    {
        return ApplyJob::query()
            ->where('status', 2)
            ->where('created_at', '<=', self::cutoff());
    }

    public static function isContact($lead): bool
    {
        return ($lead->created_at && $lead->created_at->lte(self::cutoff()))
            && in_array($lead->status ?? LeadStatus::CONTACT_PENDING, [LeadStatus::CONTACT_PENDING, null], true)
            && in_array($lead->spam_status ?? 'clean', ['clean', null], true);
    }

    public static function isPendingLead($lead): bool
    {
        return (string) ($lead->status ?? '') === '2'
            && $lead->created_at
            && $lead->created_at->lte(self::cutoff());
    }

    public static function counts(): array
    {
        return [
            'contacts' => self::contactQuery()->count(),
            'service_bookings' => self::serviceBookingQuery()->count(),
            'job_applications' => self::jobApplicationQuery()->count(),
        ];
    }

    public static function dashboardStats(): array
    {
        $total = Contact::count() + ServiceBooking::count() + ApplyJob::count();
        $pending = Contact::where(function ($query) {
                $query->whereNull('status')->orWhere('status', LeadStatus::CONTACT_PENDING);
            })
            ->where(function ($query) {
                $query->whereNull('spam_status')->orWhere('spam_status', 'clean');
            })
            ->count()
            + ServiceBooking::where('status', LeadStatus::STATUS_PENDING)->count()
            + ApplyJob::where('status', LeadStatus::STATUS_PENDING)->count();
        $converted = Contact::whereIn('status', LeadStatus::convertedContactStatuses())->count()
            + ServiceBooking::whereIn('status', LeadStatus::convertedNumericStatuses())->count()
            + ApplyJob::whereIn('status', LeadStatus::convertedNumericStatuses())->count();
        $spam = Contact::where(function ($query) {
                $query->where('status', LeadStatus::CONTACT_SPAM)->orWhere('spam_status', 'spam');
            })->count()
            + ServiceBooking::where('status', LeadStatus::STATUS_SPAM)->count()
            + ApplyJob::where('status', LeadStatus::STATUS_SPAM)->count();

        return compact('total', 'pending', 'converted', 'spam');
    }
}
