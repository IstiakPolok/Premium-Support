<?php

namespace App\Support;

use App\Models\VendorRegistration;
use Illuminate\Support\Str;

class PsfmSubmissionQuality
{
    public static function serviceBooking(array $payload, array $leadAssessment = []): array
    {
        $flags = [];
        $score = 40;

        $message = trim((string) ($payload['description'] ?? $payload['project_scope'] ?? ''));
        $location = trim((string) ($payload['address'] ?? $payload['location'] ?? ''));
        $service = trim((string) ($payload['service_name'] ?? $payload['service_required'] ?? ''));

        if (!empty($leadAssessment['hold'])) {
            $flags[] = 'Security hold suggested by lead screening';
            $score -= 30;
        }

        foreach ((array) ($leadAssessment['reasons'] ?? []) as $reason) {
            $flags[] = $reason;
        }

        if ($message === '' || mb_strlen($message) < 40) {
            $flags[] = 'Requirement details are short';
            $score -= 10;
        } else {
            $score += 15;
        }

        if ($location === '' || mb_strlen($location) < 6) {
            $flags[] = 'Site location needs review';
            $score -= 10;
        } else {
            $score += 10;
        }

        if ($service === '') {
            $flags[] = 'Requested service is unclear';
            $score -= 10;
        } else {
            $score += 10;
        }

        if (self::matchesSaudiCity($location . ' ' . $message)) {
            $score += 10;
        } else {
            $flags[] = 'Saudi city/service area not obvious';
        }

        if (PublicFormSecurity::containsUrl($message . ' ' . $location)) {
            $flags[] = 'External URL detected';
            $score -= 15;
        }

        return [
            'score' => self::clampScore($score),
            'flags' => array_values(array_unique(array_filter($flags))),
        ];
    }

    public static function vendorRegistration(array $payload, array $uploadedFiles = [], array $leadAssessment = []): array
    {
        $flags = [];
        $score = 35;
        $checklist = [
            'category_fit' => filled($payload['supplier_category'] ?? null),
            'service_scope_quality' => mb_strlen(trim((string) ($payload['service_scope'] ?? ''))) >= 50,
            'saudi_coverage' => self::matchesSaudiCity((string) ($payload['city'] ?? '') . ' ' . (string) ($payload['coverage_cities'] ?? '')),
            'company_profile' => !empty($uploadedFiles['company_profile_file']),
            'cr_certificate' => !empty($uploadedFiles['cr_certificate_file']),
            'bank_account' => !empty($uploadedFiles['bank_account_file']),
            'saudization_certificate' => !empty($uploadedFiles['saudization_certificate_file']),
            'owner_id' => !empty($uploadedFiles['owner_id_file']),
            'vat_certificate' => !empty($uploadedFiles['vat_certificate_file']),
            'duplicate_risk_checked' => true,
        ];
        $requiredChecklist = [
            'category_fit',
            'service_scope_quality',
            'saudi_coverage',
            'company_profile',
            'cr_certificate',
            'bank_account',
            'saudization_certificate',
            'owner_id',
            'duplicate_risk_checked',
        ];

        foreach ((array) ($leadAssessment['reasons'] ?? []) as $reason) {
            $flags[] = $reason;
        }

        if (!empty($leadAssessment['hold'])) {
            $flags[] = 'Security hold suggested by supplier screening';
            $score -= 25;
        }

        foreach ($checklist as $key => $passed) {
            if ($passed) {
                $score += match ($key) {
                    'service_scope_quality' => 15,
                    'saudi_coverage' => 10,
                    'company_profile', 'cr_certificate', 'bank_account', 'saudization_certificate', 'owner_id' => 8,
                    'vat_certificate' => 4,
                    default => 6,
                };
            } elseif (in_array($key, $requiredChecklist, true)) {
                $flags[] = (VendorRegistration::reviewChecklistLabels()[$key] ?? Str::headline($key)) . ' missing';
            }
        }

        if (PublicFormSecurity::containsUrl(implode(' ', [
            $payload['service_scope'] ?? '',
            $payload['message'] ?? '',
        ]))) {
            $flags[] = 'External URL detected in supplier details';
            $score -= 10;
        }

        return [
            'score' => self::clampScore($score),
            'flags' => array_values(array_unique(array_filter($flags))),
            'checklist' => $checklist,
        ];
    }

    private static function matchesSaudiCity(string $value): bool
    {
        return (bool) preg_match('/jeddah|riyadh|makkah|mecca|madinah|medina|dammam|khobar|ksa|saudi|جدة|الرياض|مكة|المدينة|الدمام|الخبر|السعودية/ui', $value);
    }

    private static function clampScore(int $score): int
    {
        return max(0, min(100, $score));
    }
}
