<?php

namespace App\Support;

use App\Models\Lead;
use App\Services\OpenAiResponsesClient;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LeadAiReviewService
{
    public function __construct(private readonly OpenAiResponsesClient $openAi)
    {
    }

    public function review(Lead $lead, ?int $adminId = null): Lead
    {
        if (!Schema::hasColumn('leads', 'ai_summary')) {
            return $lead;
        }

        $review = $this->aiReview($lead) ?? $this->rulesReview($lead);
        $review = $this->normalizeReview($review);

        $updates = [
            'ai_summary' => $review['summary'],
            'ai_detected_intent' => $review['intent'],
            'ai_service_classification' => $review['service_classification'],
            'ai_language' => $review['language'],
            'ai_urgency' => $review['urgency'],
            'ai_missing_information' => $review['missing_information'],
            'ai_lead_score' => $review['lead_score'],
            'ai_risk_score' => $review['risk_score'],
            'ai_recommended_next_action' => $review['recommended_next_action'],
            'ai_reply_draft' => $review['reply_draft'],
            'ai_mode' => $review['mode'],
            'ai_reviewed_at' => now(),
        ];

        if ($review['risk_score'] >= 85 && !in_array($lead->status, [Lead::STATUS_DUPLICATE, Lead::STATUS_ARCHIVED], true)) {
            $updates['status'] = Lead::STATUS_QUARANTINED;
            $updates['pipeline_stage'] = Lead::STAGE_SPAM_FAKE;
            $updates['review_bucket'] = Lead::BUCKET_SPAM;
            $updates['priority'] = Lead::PRIORITY_LOW;
            $updates['quarantine_reason'] = $review['risk_reason'] ?: 'High AI/security risk score.';
        } elseif ($review['risk_score'] >= 60 && !in_array($lead->status, [Lead::STATUS_DUPLICATE, Lead::STATUS_ARCHIVED], true)) {
            $updates['status'] = Lead::STATUS_SPAM_RISK;
            $updates['pipeline_stage'] = Lead::STAGE_FOLLOW_UP;
            $updates['review_bucket'] = Lead::BUCKET_REVIEW;
            $updates['priority'] = Lead::PRIORITY_LOW;
            $updates['quarantine_reason'] = $review['risk_reason'] ?: 'Spam risk signals require admin review.';
        } elseif (!empty($review['missing_information']) && ($lead->review_bucket ?: Lead::BUCKET_CLIENT) === Lead::BUCKET_CLIENT) {
            $updates['status'] = in_array($lead->status, [Lead::STATUS_NEW, Lead::STATUS_REVIEW], true) ? Lead::STATUS_REVIEW : $lead->status;
            $updates['review_bucket'] = Lead::BUCKET_REVIEW;
        }

        $changed = [];
        foreach ($updates as $column => $value) {
            if (!Schema::hasColumn('leads', $column)) {
                unset($updates[$column]);
                continue;
            }

            if ($this->changed($lead->getAttribute($column), $value)) {
                $changed[] = $column;
            }
        }

        if (!empty($updates)) {
            $lead->forceFill($updates)->saveQuietly();
        }

        $lead->recordActivity('ai_review_generated', 'AI-assisted CRM review prepared', 'Draft is internal only. Human approval is required before any client reply.', [
            'mode' => $review['mode'],
            'lead_score' => $review['lead_score'],
            'risk_score' => $review['risk_score'],
            'changed_fields' => $changed,
            'missing_information' => $review['missing_information'],
        ], $adminId);

        return $lead->refresh();
    }

    public function rulesReview(Lead $lead): array
    {
        $service = $this->serviceClassification($lead);
        $intent = $this->intent($lead);
        $language = $this->language($lead);
        $urgency = $this->urgency($lead);
        $missing = $this->missingInformation($lead);
        $risk = $this->riskScore($lead);
        $score = $this->leadScore($lead, $risk, $missing);
        $client = $lead->company_name ?: $lead->contact_person ?: 'Client';
        $city = $lead->city ?: $lead->district_site_location ?: 'Saudi Arabia';

        return [
            'summary' => trim(($client ?: 'Client') . ' requested ' . ($lead->service_requested ?: $service) . ' support in ' . $city . '. ' . Str::limit((string) $lead->message, 180, '')),
            'intent' => $intent,
            'service_classification' => $service,
            'language' => $language,
            'urgency' => $urgency,
            'missing_information' => $missing,
            'lead_score' => $score,
            'risk_score' => $risk['score'],
            'risk_reason' => implode('; ', $risk['reasons']),
            'recommended_next_action' => $this->nextAction($lead, $score, $risk['score'], $missing, $urgency),
            'reply_draft' => $this->replyDraft($lead, $missing),
            'mode' => 'rules',
        ];
    }

    protected function aiReview(Lead $lead): ?array
    {
        if (!config('psfm_ai.sales_crm.enabled') || blank(config('psfm_ai.api_key'))) {
            return null;
        }

        try {
            $payload = $this->openAi->create([
                'model' => config('psfm_ai.models.crm', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
                'max_output_tokens' => (int) config('psfm_ai.max_output_tokens', 420),
                'instructions' => 'You are an internal PSFM Saudi CRM assistant. Return only safe JSON. Never promise service availability, pricing, dispatch, or send a client message. Replies are drafts requiring human approval.',
                'input' => [[
                    'role' => 'user',
                    'content' => json_encode([
                        'lead_id' => $lead->uuid,
                        'domain_source' => $lead->domain_source,
                        'lead_type' => $lead->lead_type,
                        'form_type' => $lead->form_type,
                        'service_requested' => $lead->service_requested,
                        'city' => $lead->city ?: $lead->district_site_location,
                        'company_name' => $lead->company_name,
                        'contact_person' => $lead->contact_person,
                        'phone_present' => filled($lead->mobile_whatsapp),
                        'email_present' => filled($lead->email),
                        'phone_valid' => $lead->phone_valid,
                        'email_valid' => $lead->email_valid,
                        'security_status' => $lead->security_status,
                        'security_score' => $lead->lead_score,
                        'message' => $lead->message,
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ]],
                'text' => $this->openAi->jsonSchemaTextFormat('psfm_crm_ai_review', $this->schema()),
            ], (string) config('psfm_ai.sales_crm.reasoning_effort', 'medium'), [
                'workflow' => 'crm_ai_review',
                'timeout' => config('psfm_ai.sales_crm.timeout', config('psfm_ai.structured.timeout', 10)),
                'max_retries' => 0,
            ]);

            $review = $payload ? $this->openAi->structuredOutput($payload) : null;

            if (!is_array($review)) {
                return null;
            }

            $review['mode'] = 'rules_optional_ai';

            return $review;
        } catch (\Throwable) {
            return null;
        }
    }

    protected function schema(): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'required' => ['summary', 'intent', 'service_classification', 'language', 'urgency', 'missing_information', 'lead_score', 'risk_score', 'risk_reason', 'recommended_next_action', 'reply_draft'],
            'properties' => [
                'summary' => ['type' => 'string'],
                'intent' => ['type' => 'string'],
                'service_classification' => ['type' => 'string'],
                'language' => ['type' => 'string'],
                'urgency' => ['type' => 'string'],
                'missing_information' => ['type' => 'array', 'items' => ['type' => 'string'], 'maxItems' => 8],
                'lead_score' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 100],
                'risk_score' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 100],
                'risk_reason' => ['type' => 'string'],
                'recommended_next_action' => ['type' => 'string'],
                'reply_draft' => ['type' => 'string'],
            ],
        ];
    }

    protected function normalizeReview(array $review): array
    {
        return [
            'summary' => Str::limit(trim((string) ($review['summary'] ?? 'CRM lead requires review.')), 1000, ''),
            'intent' => Str::limit(trim((string) ($review['intent'] ?? 'General enquiry')), 120, ''),
            'service_classification' => Str::limit(trim((string) ($review['service_classification'] ?? 'Facility Management')), 120, ''),
            'language' => Str::limit(trim((string) ($review['language'] ?? 'English')), 40, ''),
            'urgency' => Str::limit(trim((string) ($review['urgency'] ?? 'Standard')), 40, ''),
            'missing_information' => array_values(array_filter(array_map(fn ($item) => Str::limit(trim((string) $item), 120, ''), (array) ($review['missing_information'] ?? [])))),
            'lead_score' => max(0, min(100, (int) ($review['lead_score'] ?? 50))),
            'risk_score' => max(0, min(100, (int) ($review['risk_score'] ?? 20))),
            'risk_reason' => Str::limit(trim((string) ($review['risk_reason'] ?? '')), 500, ''),
            'recommended_next_action' => Str::limit(trim((string) ($review['recommended_next_action'] ?? 'Review lead and confirm missing details.')), 500, ''),
            'reply_draft' => trim((string) ($review['reply_draft'] ?? '')),
            'mode' => in_array(($review['mode'] ?? 'rules'), ['rules', 'rules_optional_ai'], true) ? $review['mode'] : 'rules',
        ];
    }

    protected function serviceClassification(Lead $lead): string
    {
        $text = $this->text($lead);

        return match (true) {
            Str::contains($text, ['facility management', 'facilities management', 'fm support', 'hard fm', 'soft fm']) => 'Facility Management',
            Str::contains($text, ['hvac', 'a/c', ' ac ', 'air condition']) => 'AC/HVAC Maintenance',
            Str::contains($text, ['plumbing', 'water leak', 'drain']) => 'Plumbing Services',
            Str::contains($text, ['electrical', 'electric', 'power']) => 'Electrical Services',
            Str::contains($text, ['cleaning', 'housekeeping', 'deep clean']) => 'Cleaning Services',
            Str::contains($text, ['manpower', 'worker', 'staff', 'labor', 'labour']) => 'Manpower Supply',
            Str::contains($text, ['vendor', 'supplier', 'subcontractor']) => 'Vendor Registration',
            Str::contains($text, ['career', 'cv', 'resume', 'job']) => 'Career Application',
            default => 'Facility Management',
        };
    }

    protected function intent(Lead $lead): string
    {
        $text = $this->text($lead);

        return match (true) {
            Str::contains($text, ['quote', 'quotation', 'proposal', 'price']) => 'Quotation request',
            Str::contains($text, ['emergency', 'urgent', 'asap', 'today']) => 'Urgent service request',
            Str::contains($text, ['vendor', 'supplier', 'registration']) => 'Vendor enquiry',
            Str::contains($text, ['career', 'job', 'cv', 'resume']) => 'Job application',
            Str::contains($text, ['whatsapp', 'call']) => 'Direct contact request',
            default => 'General service enquiry',
        };
    }

    protected function language(Lead $lead): string
    {
        $message = (string) $lead->message;

        if (preg_match('/\p{Arabic}/u', $message)) {
            return 'Arabic';
        }

        if (preg_match('/[\x{0980}-\x{09FF}]/u', $message)) {
            return 'Bangla';
        }

        return 'English';
    }

    protected function urgency(Lead $lead): string
    {
        $text = $this->text($lead);

        return match (true) {
            Str::contains($text, ['emergency', 'urgent', 'asap', 'same day', 'today', '24/7']) => 'Emergency',
            Str::contains($text, ['tomorrow', 'this week', 'soon']) => 'High',
            Str::contains($text, ['this month', 'next week']) => 'Medium',
            default => 'Standard',
        };
    }

    protected function missingInformation(Lead $lead): array
    {
        $missing = [];

        if (blank($lead->mobile_whatsapp)) {
            $missing[] = 'Phone or WhatsApp number';
        }

        if (blank($lead->email)) {
            $missing[] = 'Email address';
        }

        if (blank($lead->service_requested)) {
            $missing[] = 'Requested service';
        }

        if (blank($lead->city) && blank($lead->district_site_location)) {
            $missing[] = 'City or site location';
        }

        if (blank($lead->message) || Str::length((string) $lead->message) < 20) {
            $missing[] = 'Scope details';
        }

        return $missing;
    }

    protected function riskScore(Lead $lead): array
    {
        $score = (int) min(100, max(0, (float) ($lead->lead_score ?? 0)));
        $reasons = [];
        $text = $this->text($lead);

        if (($lead->security_status ?: 'clean') !== 'clean') {
            $score += 35;
            $reasons[] = 'Security status is not clean';
        }

        if ($lead->phone_valid === false) {
            $score += 15;
            $reasons[] = 'Invalid phone';
        }

        if ($lead->email_valid === false || $this->isDisposableEmail((string) $lead->email)) {
            $score += 20;
            $reasons[] = 'Invalid or disposable email';
        }

        if (preg_match_all('/https?:\/\//i', (string) $lead->message) >= 2) {
            $score += 20;
            $reasons[] = 'Multiple links in message';
        }

        if (Str::contains($text, ['casino', 'crypto', 'loan', 'seo backlink', 'adult', 'telegram', 'viagra'])) {
            $score += 35;
            $reasons[] = 'Suspicious spam keyword';
        }

        if ($lead->duplicate_of_lead_id) {
            $score += 30;
            $reasons[] = 'Duplicate contact details';
        }

        return [
            'score' => max(0, min(100, $score)),
            'reasons' => array_values(array_unique($reasons)),
        ];
    }

    protected function leadScore(Lead $lead, array $risk, array $missing): int
    {
        $score = (int) ($lead->quality_score ?? $lead->opportunity_score ?? 45);
        $score += filled($lead->company_name) ? 10 : 0;
        $score += filled($lead->service_requested) ? 10 : 0;
        $score += filled($lead->city ?: $lead->district_site_location) ? 10 : 0;
        $score -= count($missing) * 6;
        $score -= (int) round(($risk['score'] ?? 0) / 3);

        return max(0, min(100, $score));
    }

    protected function nextAction(Lead $lead, int $score, int $risk, array $missing, string $urgency): string
    {
        if ($risk >= 85) {
            return 'Keep quarantined and review security, contact details, and message content before any response.';
        }

        if ($risk >= 60) {
            return 'Review spam risk signals and validate contact details before assigning to sales.';
        }

        if (!empty($missing)) {
            return 'Request missing information: ' . implode(', ', $missing) . '.';
        }

        if ($urgency === 'Emergency') {
            return 'Assign immediately and contact by WhatsApp or phone after staff review.';
        }

        return $score >= 70 ? 'Assign to sales and prepare quotation review.' : 'Validate scope and schedule follow-up.';
    }

    protected function replyDraft(Lead $lead, array $missing): string
    {
        $name = $lead->contact_person ?: $lead->company_name ?: 'Client';
        $service = $lead->service_requested ?: 'your requested service';
        $city = $lead->city ?: $lead->district_site_location ?: 'your location';
        $missingLine = empty($missing)
            ? 'Our team will review the details and advise the suitable next step.'
            : 'To proceed, please confirm: ' . implode(', ', $missing) . '.';

        return trim(implode("\n", [
            'Internal Reply Draft - Human Approval Required',
            '',
            'Dear ' . $name . ',',
            '',
            'Thank you for contacting Premium Support Facility Management Ltd (PSFM). We received your enquiry for ' . $service . ' in ' . $city . '.',
            $missingLine,
            '',
            'Best regards,',
            'PSFM Team',
        ]));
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

    protected function text(Lead $lead): string
    {
        return Str::lower(implode(' ', array_filter([
            $lead->lead_type,
            $lead->form_type,
            $lead->source_event,
            $lead->service_requested,
            $lead->city,
            $lead->district_site_location,
            $lead->urgency,
            $lead->message,
            $lead->email,
        ])));
    }

    protected function changed(mixed $current, mixed $next): bool
    {
        if ($current instanceof \DateTimeInterface) {
            $current = $current->format('c');
        }

        if ($next instanceof \DateTimeInterface) {
            $next = $next->format('c');
        }

        if (is_array($current) || is_array($next)) {
            return json_encode($current) !== json_encode($next);
        }

        return (string) $current !== (string) $next;
    }
}
