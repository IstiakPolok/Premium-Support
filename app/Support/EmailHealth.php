<?php

namespace App\Support;

use App\Models\EmailNotificationFailure;

class EmailHealth
{
    public static function summary(): array
    {
        $lastFailure = EmailNotificationFailure::latest('created_at')->first();
        $failedToday = EmailNotificationFailure::whereDate('created_at', today())->count();
        $primaryFailuresToday = EmailNotificationFailure::whereDate('created_at', today())
            ->where(function ($query) {
                $query->where('provider', 'primary')->orWhereNull('provider');
            })
            ->count();
        $backupFailuresToday = EmailNotificationFailure::whereDate('created_at', today())
            ->where('provider', 'backup')
            ->count();

        return [
            'primary' => [
                'configured' => PsfmNotificationMailer::providerIsConfigured('primary'),
                'host' => config('mail.mailers.smtp.host'),
                'username' => config('mail.mailers.smtp.username'),
                'failures_today' => $primaryFailuresToday,
            ],
            'backup' => [
                'configured' => PsfmNotificationMailer::providerIsConfigured('backup'),
                'host' => config('mail.mailers.backup_smtp.host'),
                'username' => config('mail.mailers.backup_smtp.username'),
                'failures_today' => $backupFailuresToday,
            ],
            'last_failure' => $lastFailure,
            'failed_today' => $failedToday,
            'both_failed_today' => $primaryFailuresToday > 0 && $backupFailuresToday > 0,
        ];
    }
}
