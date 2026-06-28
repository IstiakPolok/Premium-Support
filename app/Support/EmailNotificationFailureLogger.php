<?php

namespace App\Support;

use App\Models\EmailNotificationFailure;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EmailNotificationFailureLogger
{
    public static function record(
        string $formType,
        ?int $recordId,
        string $recipient,
        string $subject,
        \Throwable $exception,
        string $provider = 'primary',
        ?array $providerConfig = null
    ): void
    {
        $providerConfig ??= self::providerConfig($provider);

        $payload = [
            'form_type' => $formType,
            'record_id' => $recordId,
            'recipient' => $recipient,
            'subject' => Str::limit($subject, 255, ''),
            'error_message' => Str::limit($exception->getMessage(), 5000, ''),
            'mailer' => $providerConfig['mailer'] ?? (string) config('mail.default'),
            'smtp_host' => $providerConfig['host'] ?? (string) config('mail.mailers.smtp.host'),
            'from_address' => $providerConfig['from_address'] ?? (string) config('mail.from.address'),
        ];

        try {
            if (Schema::hasColumn('email_notification_failures', 'provider')) {
                $payload['provider'] = $provider;
            }

            EmailNotificationFailure::create($payload);
        } catch (\Throwable $databaseException) {
            Log::warning('PSFM email notification failure could not be persisted.', [
                'form_type' => $formType,
                'record_id' => $recordId,
                'provider' => $provider,
                'error' => $databaseException->getMessage(),
            ]);
        }

        Log::warning('PSFM email notification could not be sent.', $payload);
    }

    protected static function providerConfig(string $provider): array
    {
        if ($provider === 'backup') {
            return [
                'mailer' => 'backup_smtp',
                'host' => (string) config('mail.mailers.backup_smtp.host'),
                'from_address' => (string) config('mail.backup_from.address'),
            ];
        }

        return [
            'mailer' => 'smtp',
            'host' => (string) config('mail.mailers.smtp.host'),
            'from_address' => (string) config('mail.from.address'),
        ];
    }
}
