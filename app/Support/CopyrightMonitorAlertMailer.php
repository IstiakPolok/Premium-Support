<?php

namespace App\Support;

use App\Models\CopyrightMonitorResult;
use Illuminate\Support\Str;

class CopyrightMonitorAlertMailer
{
    public static function sendHighRiskAlert(CopyrightMonitorResult $result): bool
    {
        if ($result->similarity_score < 75 || !in_array($result->risk_level, ['high_similarity', 'likely_copy'], true)) {
            return false;
        }

        $recipient = (string) config('copyright_monitor.admin_email');

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $matched = collect($result->matched_content ?? [])
            ->map(function ($item) {
                if (is_array($item)) {
                    return '- Source: ' . Str::limit((string) ($item['source'] ?? ''), 220, '') . "\n  Target: " . Str::limit((string) ($item['target'] ?? ''), 220, '');
                }

                return '- ' . Str::limit((string) $item, 220, '');
            })
            ->take(8)
            ->implode("\n");

        $body = implode("\n", [
            'Website Similarity Signal Detected',
            '----------------------------------',
            'Review URL: ' . $result->target_url,
            'Source URL: ' . $result->source_url,
            'Similarity Score: ' . $result->similarity_score . '%',
            'Similarity Signal: ' . str_replace('_', ' ', $result->risk_level),
            '',
            'Matched Content Preview:',
            $matched !== '' ? $matched : 'No direct text preview stored.',
            '',
            'Layout Notes:',
            $result->matched_layout_notes ?: 'No layout notes stored.',
            '',
            'Recommended Action:',
            $result->recommended_action ?: 'Review the result in the PSFM admin panel.',
            '',
            'Important: This is an operational monitoring alert only. Treat the page as potentially copied or similar until management review confirms the next action.',
        ]);

        $sent = PsfmNotificationMailer::sendWithFallback(
            'copyright_monitor',
            $result->id,
            $recipient,
            'Website Similarity Signal Detected',
            $body
        );

        if ($sent) {
            $result->forceFill(['alert_sent_at' => now()])->save();
        }

        return $sent;
    }
}
