<?php

namespace App\Support;

use App\Models\Lead;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LeadQualityClassifier
{
    public function enrich(array $data, ?Lead $ignoreLead = null): array
    {
        $phone = $this->normalizeSaudiPhone($data['mobile_whatsapp'] ?? $data['phone'] ?? $data['mobile'] ?? null);
        $email = $this->normalizeEmail($data['email'] ?? null);
        $phoneValid = $phone !== null && $this->isValidSaudiPhone($phone);
        $emailValid = $email !== null && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        $disposableEmail = $email !== null && $this->isDisposableEmail($email);
        $duplicate = $this->findDuplicate($phone, $email, $ignoreLead);
        $reasons = [];

        $bucket = Lead::BUCKET_CLIENT;
        $status = $data['status'] ?? Lead::STATUS_NEW;
        $status = in_array($status, Lead::statusOptions(), true) ? $status : Lead::STATUS_NEW;

        if ($this->isSpam($data)) {
            $spamScore = (int) ($data['lead_score'] ?? 0);
            $security = Str::lower((string) ($data['security_status'] ?? ''));
            $bucket = $spamScore >= 85 || in_array($security, ['blocked', 'hold', 'failed'], true)
                ? Lead::BUCKET_SPAM
                : Lead::BUCKET_REVIEW;
            $status = $bucket === Lead::BUCKET_SPAM ? Lead::STATUS_QUARANTINED : Lead::STATUS_SPAM_RISK;
            $reasons[] = 'Spam, bot, CAPTCHA, honeypot, rate-limit, or security hold signal detected.';
        } elseif ($duplicate) {
            $bucket = Lead::BUCKET_DUPLICATE;
            $status = Lead::STATUS_DUPLICATE;
            $reasons[] = 'Duplicate phone or email matched an existing CRM lead.';
        } elseif ($disposableEmail) {
            $bucket = Lead::BUCKET_REVIEW;
            $status = Lead::STATUS_SPAM_RISK;
            $reasons[] = 'Disposable or temporary email provider detected.';
        } elseif ($this->isCareer($data)) {
            $bucket = Lead::BUCKET_JOB;
            $reasons[] = 'Career or job application enquiry separated from client pipeline.';
        } elseif ($this->isVendor($data)) {
            $bucket = Lead::BUCKET_VENDOR;
            $reasons[] = 'Vendor or supplier enquiry separated from client pipeline.';
        } elseif (!$phoneValid && !$emailValid) {
            $bucket = Lead::BUCKET_REVIEW;
            $reasons[] = 'No valid Saudi phone or valid email was provided.';
        } elseif ($phone !== null && !$phoneValid) {
            $bucket = Lead::BUCKET_REVIEW;
            $reasons[] = 'Phone number does not match Saudi mobile or landline format.';
        } elseif ($email !== null && !$emailValid) {
            $bucket = Lead::BUCKET_REVIEW;
            $reasons[] = 'Email format is invalid.';
        }

        $priority = $this->priority($data, $bucket);
        $qualityScore = $this->score($data, $bucket, $phoneValid, $emailValid, $duplicate);

        return array_merge($data, [
            'status' => $status,
            'pipeline_stage' => $data['pipeline_stage'] ?? Lead::stageFromStatus($status),
            'quality_score' => $qualityScore,
            'priority' => $data['priority'] ?? $priority,
            'review_bucket' => $data['review_bucket'] ?? $bucket,
            'duplicate_of_lead_id' => $duplicate?->id,
            'duplicate_key' => $this->duplicateKey($phone, $email),
            'normalized_phone' => $phone,
            'normalized_email' => $email,
            'phone_valid' => $phone !== null ? $phoneValid : null,
            'email_valid' => $email !== null ? $emailValid && !$disposableEmail : null,
            'classification_reasons' => array_values(array_unique(array_merge(
                Arr::wrap($data['classification_reasons'] ?? []),
                $reasons
            ))),
            'classified_at' => now(),
        ]);
    }

    public function classify(Lead $lead): Lead
    {
        $lead->fill($this->enrich($lead->getAttributes(), $lead));
        $lead->save();

        return $lead;
    }

    public function normalizeSaudiPhone(mixed $value): ?string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', (string) $value);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '00966')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '966')) {
            return '+' . $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+966' . substr($digits, 1);
        }

        if (strlen($digits) === 9) {
            return '+966' . $digits;
        }

        return '+' . $digits;
    }

    public function normalizeEmail(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $email = Str::lower(trim($value));

        return $email !== '' ? $email : null;
    }

    public function isValidSaudiPhone(string $phone): bool
    {
        return preg_match('/^\+966(?:5\d{8}|1[1-9]\d{7}|[2-9]\d{8})$/', $phone) === 1;
    }

    protected function findDuplicate(?string $phone, ?string $email, ?Lead $ignoreLead): ?Lead
    {
        if ((!$phone && !$email) || !Schema::hasTable('leads')) {
            return null;
        }

        $query = Lead::query()->withoutTrashed();

        $query->where(function ($inner) use ($phone, $email) {
            if ($phone) {
                $inner->orWhere('normalized_phone', $phone)
                    ->orWhere('mobile_whatsapp', $phone);
            }

            if ($email) {
                $inner->orWhere('normalized_email', $email)
                    ->orWhere('email', $email);
            }
        });

        if ($ignoreLead?->exists) {
            $query->whereKeyNot($ignoreLead->getKey());
        }

        return $query->oldest()->first();
    }

    protected function isSpam(array $data): bool
    {
        $status = (string) ($data['status'] ?? '');
        $security = Str::lower((string) ($data['security_status'] ?? ''));
        $score = (int) ($data['lead_score'] ?? 0);

        return in_array($status, [Lead::STATUS_SPAM, Lead::STATUS_SPAM_RISK, Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_INVALID], true)
            || in_array($security, ['spam', 'blocked', 'hold', 'failed'], true)
            || $score >= 70;
    }

    protected function isDisposableEmail(string $email): bool
    {
        $domain = Str::lower(Str::after($email, '@'));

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

    protected function isCareer(array $data): bool
    {
        return $this->containsAny($data, ['career', 'application', 'job', 'candidate', 'resume', 'cv']);
    }

    protected function isVendor(array $data): bool
    {
        return $this->containsAny($data, ['vendor', 'supplier', 'subcontractor', 'registration']);
    }

    protected function containsAny(array $data, array $needles): bool
    {
        $haystack = Str::lower(implode(' ', array_filter([
            $data['lead_type'] ?? null,
            $data['form_type'] ?? null,
            $data['source_event'] ?? null,
            $data['service_requested'] ?? null,
        ])));

        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    protected function priority(array $data, string $bucket): string
    {
        if ($bucket !== Lead::BUCKET_CLIENT) {
            return Lead::PRIORITY_LOW;
        }

        $opportunityScore = (int) ($data['opportunity_score'] ?? 0);
        $urgency = Str::lower((string) ($data['urgency'] ?? ''));
        $message = Str::lower((string) ($data['message'] ?? ''));

        if ($opportunityScore >= 70 || str_contains($urgency, 'urgent') || str_contains($urgency, 'emergency') || str_contains($message, 'quotation')) {
            return Lead::PRIORITY_HIGH;
        }

        if ($opportunityScore > 0 && $opportunityScore < 35) {
            return Lead::PRIORITY_LOW;
        }

        return Lead::PRIORITY_MEDIUM;
    }

    protected function score(array $data, string $bucket, bool $phoneValid, bool $emailValid, ?Lead $duplicate): int
    {
        if ($bucket === Lead::BUCKET_SPAM) {
            return min(100, max(70, (int) ($data['lead_score'] ?? 85)));
        }

        if ($duplicate) {
            return max(45, (int) ($data['lead_score'] ?? 45));
        }

        $score = 35;
        $score += $phoneValid ? 20 : -15;
        $score += $emailValid ? 15 : 0;
        $score += filled($data['company_name'] ?? null) ? 10 : 0;
        $score += filled($data['service_requested'] ?? null) ? 10 : 0;
        $score += filled($data['message'] ?? null) ? 10 : 0;

        if (($data['priority'] ?? null) === Lead::PRIORITY_HIGH) {
            $score += 10;
        }

        if (in_array($bucket, [Lead::BUCKET_JOB, Lead::BUCKET_VENDOR, Lead::BUCKET_REVIEW], true)) {
            $score = min($score, 55);
        }

        return max(0, min(100, $score));
    }

    protected function duplicateKey(?string $phone, ?string $email): ?string
    {
        if (!$phone && !$email) {
            return null;
        }

        return sha1(($phone ?: '') . '|' . ($email ?: ''));
    }
}
