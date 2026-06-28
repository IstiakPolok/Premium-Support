<?php

namespace App\Support;

use App\Models\BlockedIp;
use App\Models\Lead;
use App\Models\LeadSecurityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LeadSecurityService
{
    public function ensureRequestAllowed(Request $request, string $eventType): void
    {
        if (BlockedIp::isBlocked($this->clientIp($request))) {
            $this->recordEvent($request, null, $eventType, [
                'score' => 100,
                'reasons' => ['IP address is blocked'],
                'action' => 'blocked',
            ]);

            throw ValidationException::withMessages([
                'security' => 'Unable to submit this request. Please contact PSFM directly.',
            ]);
        }
    }

    public function verifyRecaptcha(Request $request, string $action): array
    {
        $result = app(RecaptchaVerifier::class)->verify($request, $action);

        if (!($result['success'] ?? false)) {
            $this->recordEvent($request, null, 'recaptcha_failed', [
                'score' => (int) round(((float) ($result['score'] ?? 0)) * 100),
                'reasons' => ['reCAPTCHA verification failed: ' . ($result['reason'] ?? 'low_score')],
                'action' => 'blocked',
                'metadata' => $result,
            ]);

            throw ValidationException::withMessages([
                'recaptcha' => 'Unable to verify this request. Please refresh the page and try again.',
            ]);
        }

        return $result;
    }

    public function assess(Request $request, array $fields, ?Lead $lead = null, string $eventType = 'lead_assessment', ?array $recaptcha = null): array
    {
        $assessment = PublicFormSecurity::assessLead($fields);
        $score = (int) ($assessment['score'] ?? 0);
        $reasons = (array) ($assessment['reasons'] ?? []);

        foreach (['honeypot', '_psfm_company_website', '_psfm_booking_website', '_psfm_vendor_website', '_psfm_job_website'] as $honeypotField) {
            if (filled($fields[$honeypotField] ?? null)) {
                $score = max($score, 100);
                $reasons[] = 'Honeypot field was filled';
                break;
            }
        }

        if ($recaptcha && isset($recaptcha['score']) && $recaptcha['score'] !== null) {
            $captchaScore = (float) $recaptcha['score'];
            if ($captchaScore < (float) config('psfm.crm.recaptcha.min_score', 0.5)) {
                $score += 50;
                $reasons[] = 'Low reCAPTCHA score';
            }
        }

        if (BlockedIp::isBlocked($this->clientIp($request))) {
            $score = max($score, 100);
            $reasons[] = 'Blocked IP address';
        }

        if ($this->hasDisposableEmail($fields)) {
            $score += 25;
            $reasons[] = 'Disposable email provider';
        }

        if ($this->hasSuspiciousContent($fields)) {
            $score += 35;
            $reasons[] = 'Suspicious links or spam keywords';
        }

        $repeatReason = $this->repeatedSubmissionReason($request, $fields);
        if ($repeatReason !== null) {
            $score += 30;
            $reasons[] = $repeatReason;
        }

        $attachmentIssue = $this->attachmentIssue($request);
        if ($attachmentIssue !== null) {
            $score += 35;
            $reasons[] = $attachmentIssue;
        }

        $hold = $score >= 50;
        $normalized = [
            'score' => min($score, 100),
            'hold' => $hold,
            'spam_status' => $hold ? 'spam' : 'clean',
            'reasons' => array_values(array_unique($reasons)),
            'recaptcha' => $recaptcha,
        ];

        if ($lead && Schema::hasColumn('leads', 'lead_score')) {
            $lead->forceFill([
                'lead_score' => $normalized['score'],
                'security_status' => $normalized['spam_status'],
            ])->save();
        }

        $this->recordEvent($request, $lead, $eventType, [
            'score' => $normalized['score'],
            'reasons' => $normalized['reasons'],
            'action' => $hold ? 'held' : 'logged',
            'metadata' => [
                'recaptcha' => $recaptcha,
            ],
        ]);

        return $normalized;
    }

    public function recordEvent(Request $request, ?Lead $lead, string $eventType, array $data): void
    {
        if (!Schema::hasTable('lead_security_events')) {
            return;
        }

        LeadSecurityEvent::create([
            'lead_id' => $lead?->id,
            'ip_address' => $this->clientIp($request),
            'event_type' => $eventType,
            'score' => (int) ($data['score'] ?? 0),
            'action' => $data['action'] ?? 'logged',
            'reasons' => $data['reasons'] ?? [],
            'metadata' => $data['metadata'] ?? [],
            'user_agent' => $request->userAgent(),
        ]);
    }

    protected function clientIp(Request $request): ?string
    {
        return $request->input('client_ip') ?: $request->input('ip_address') ?: $request->ip();
    }

    protected function hasDisposableEmail(array $fields): bool
    {
        $email = Str::lower(trim((string) ($fields['email'] ?? '')));

        if ($email === '' || !str_contains($email, '@')) {
            return false;
        }

        $domain = Str::after($email, '@');

        return in_array($domain, [
            '10minutemail.com',
            'mailinator.com',
            'tempmail.com',
            'temp-mail.org',
            'guerrillamail.com',
            'yopmail.com',
            'trashmail.com',
        ], true);
    }

    protected function hasSuspiciousContent(array $fields): bool
    {
        $text = Str::lower(implode(' ', array_filter(array_map(
            fn ($value) => is_scalar($value) ? (string) $value : '',
            $fields
        ))));

        if (preg_match_all('/https?:\/\//i', $text) >= 2) {
            return true;
        }

        return Str::contains($text, [
            'casino',
            'crypto',
            'viagra',
            'adult',
            'seo backlink',
            'telegram',
            'free money',
            'loan approval',
        ]);
    }

    protected function repeatedSubmissionReason(Request $request, array $fields): ?string
    {
        if (!Schema::hasTable('leads')) {
            return null;
        }

        $ip = $this->clientIp($request);
        if ($ip && Lead::where('ip_address', $ip)->where('created_at', '>=', now()->subMinutes(30))->count() >= 5) {
            return 'Repeated submissions from same IP';
        }

        $email = Str::lower(trim((string) ($fields['email'] ?? '')));
        if ($email !== '' && Lead::where('email', $email)->where('created_at', '>=', now()->subDay())->count() >= 3) {
            return 'Repeated submissions from same email';
        }

        $phone = preg_replace('/\D+/', '', (string) ($fields['mobile_whatsapp'] ?? $fields['phone'] ?? $fields['mobile'] ?? ''));
        if ($phone !== '' && Lead::where('mobile_whatsapp', 'like', '%' . $phone . '%')->where('created_at', '>=', now()->subDay())->count() >= 3) {
            return 'Repeated submissions from same phone';
        }

        return null;
    }

    protected function attachmentIssue(Request $request): ?string
    {
        foreach ($request->allFiles() as $file) {
            $issue = $this->inspectAttachment($file);
            if ($issue !== null) {
                return $issue;
            }
        }

        return null;
    }

    protected function inspectAttachment(mixed $file): ?string
    {
        if (is_array($file)) {
            foreach ($file as $item) {
                $issue = $this->inspectAttachment($item);
                if ($issue !== null) {
                    return $issue;
                }
            }

            return null;
        }

        if (!is_object($file) || !method_exists($file, 'getClientOriginalExtension')) {
            return null;
        }

        $extension = Str::lower((string) $file->getClientOriginalExtension());
        if (!in_array($extension, ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'], true)) {
            return 'Unsupported attachment type';
        }

        if (method_exists($file, 'getSize') && (int) $file->getSize() > 5 * 1024 * 1024) {
            return 'Attachment exceeds secure size limit';
        }

        return null;
    }
}
