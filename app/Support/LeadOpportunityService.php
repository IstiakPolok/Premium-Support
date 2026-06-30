<?php

namespace App\Support;

use App\Models\Lead;
use App\Services\OpenAiResponsesClient;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LeadOpportunityService
{
    public function __construct(private readonly OpenAiResponsesClient $openAi)
    {
    }

    public function apply(Lead $lead): Lead
    {
        if (!Schema::hasColumn('leads', 'opportunity_score')) {
            return $lead;
        }

        $result = $this->score($lead);
        $nextAction = $this->recommendedNextAction($lead, $result);
        $draft = $this->quotationDraft($lead, $result);
        $followUpDraft = $this->followUpDraft($lead, $result, $nextAction);
        $mode = $this->automationMode();

        $updates = [
            'opportunity_score' => $result['score'],
            'opportunity_grade' => $result['grade'],
            'opportunity_score_reasons' => $result['reasons'],
            'recommended_next_action' => $nextAction,
            'quotation_draft' => $draft,
            'follow_up_draft' => $followUpDraft,
            'sales_ai_mode' => $mode,
        ];

        $applicableUpdates = collect($updates)
            ->filter(fn ($value, $column) => Schema::hasColumn('leads', $column))
            ->all();

        $changed = [];
        foreach ($applicableUpdates as $column => $value) {
            if ($this->isChanged($lead->getAttribute($column), $value)) {
                $changed[] = $column;
            }
        }

        if (!empty($changed) && Schema::hasColumn('leads', 'sales_ai_generated_at')) {
            $applicableUpdates['sales_ai_generated_at'] = now();
            $changed[] = 'sales_ai_generated_at';
        }

        $lead->forceFill($applicableUpdates)->saveQuietly();

        if (empty($changed)) {
            return $lead->refresh();
        }

        $lead->recordActivity('lead_scored', 'Opportunity score calculated', 'Score ' . $result['score'] . '/100.', [
            'grade' => $result['grade'],
            'reasons' => $result['reasons'],
            'next_action' => $nextAction,
            'mode' => $mode,
            'changed_fields' => $changed,
        ]);

        if ($draft !== '' && in_array('quotation_draft', $changed, true)) {
            $lead->recordActivity('quotation_draft_created', 'Internal quotation draft prepared', 'Draft is for PSFM internal review only.');
        }

        if ($followUpDraft !== '' && in_array('follow_up_draft', $changed, true)) {
            $lead->recordActivity('follow_up_draft_created', 'Follow-up draft prepared', 'Draft is internal only and was not sent to the client.');
        }

        return $lead->refresh();
    }

    public function score(Lead|array $lead): array
    {
        $score = 20;
        $reasons = ['CRM lead captured'];

        $event = $this->lower($this->field($lead, 'source_event') ?: $this->field($lead, 'form_type'));
        $leadType = $this->lower($this->field($lead, 'lead_type'));
        $domain = $this->lower($this->field($lead, 'domain_source'));
        $service = $this->lower($this->field($lead, 'service_requested') ?: $this->field($lead, 'service_slug'));
        $city = $this->lower($this->field($lead, 'city') ?: $this->field($lead, 'district_site_location'));
        $urgency = $this->lower($this->field($lead, 'urgency'));
        $message = trim((string) $this->field($lead, 'message'));
        $securityStatus = $this->lower($this->field($lead, 'security_status'));
        $securityScore = (int) ($this->field($lead, 'lead_score') ?? 0);
        $manpowerQuantity = (int) ($this->field($lead, 'manpower_quantity') ?? 0);

        if ($this->containsAny($urgency, ['emergency', 'urgent', 'today', '24', 'same day', 'asap'])) {
            $score += 18;
            $reasons[] = 'Urgent response signal';
        } elseif ($this->containsAny($urgency, ['week', 'soon', 'this month'])) {
            $score += 8;
            $reasons[] = 'Near-term service timing';
        }

        if ($this->containsAny($service, ['facility', 'manpower', 'maintenance', 'hvac', 'mep', 'civil', 'contract', 'electrical', 'plumbing'])) {
            $score += 15;
            $reasons[] = 'High-value PSFM service category';
        } elseif ($this->containsAny($service, ['ifm', 'integrated facility', 'turnkey', 'pest', 'remote site', 'logistics'])) {
            $score += 15;
            $reasons[] = 'Turnkey IFM scope signal';
        } elseif ($this->containsAny($service, ['cleaning', 'housekeeping', 'support', 'worker'])) {
            $score += 9;
            $reasons[] = 'Operational service category';
        }

        if (filled($this->field($lead, 'company_name'))) {
            $score += 10;
            $reasons[] = 'Company name provided';
        }

        if ($this->containsAny($city, ['jeddah', 'riyadh', 'dammam', 'khobar', 'jubail', 'makkah', 'madinah', 'yanbu', 'neom'])) {
            $score += 8;
            $reasons[] = 'Priority Saudi market city';
        }

        if ($manpowerQuantity >= 50) {
            $score += 15;
            $reasons[] = 'Large manpower quantity';
        } elseif ($manpowerQuantity >= 10) {
            $score += 9;
            $reasons[] = 'Meaningful manpower quantity';
        }

        if (Str::length($message) >= 120) {
            $score += 10;
            $reasons[] = 'Detailed scope message';
        } elseif (Str::length($message) >= 50) {
            $score += 5;
            $reasons[] = 'Basic scope message provided';
        }

        if ($this->containsAny($event . ' ' . $leadType, ['quote', 'quotation', 'proposal', 'contact_form_submit', 'service_enquiry_submit'])) {
            $score += 12;
            $reasons[] = 'Direct quotation or form submission';
        } elseif ($this->containsAny($event . ' ' . $leadType, ['whatsapp', 'call'])) {
            $score += 10;
            $reasons[] = 'High-intent contact click';
        } elseif ($this->containsAny($event . ' ' . $leadType, ['email'])) {
            $score += 6;
            $reasons[] = 'Email contact click';
        }

        if (str_contains($domain, 'psfm-sa.com') || $this->containsAny($leadType, ['on-demand', 'emergency'])) {
            $score += 8;
            $reasons[] = 'On-demand service source';
        }

        if ($securityStatus !== '' && $securityStatus !== 'clean') {
            $score -= 35;
            $reasons[] = 'Security review required';
        }

        if ($securityScore >= 80) {
            $score -= 35;
            $reasons[] = 'Very high spam risk score';
        } elseif ($securityScore >= 50) {
            $score -= 22;
            $reasons[] = 'Elevated spam risk score';
        } elseif ($securityScore >= 25) {
            $score -= 10;
            $reasons[] = 'Moderate spam risk score';
        }

        $score = max(0, min(100, $score));

        return [
            'score' => $score,
            'grade' => $this->grade($score, $securityStatus, $securityScore),
            'reasons' => array_values(array_unique($reasons)),
        ];
    }

    public function recommendedNextAction(Lead $lead, array $scoreResult = []): string
    {
        $grade = (string) ($scoreResult['grade'] ?? $lead->opportunity_grade ?? 'Review');
        $status = (string) $lead->status;
        $stage = (string) $lead->pipeline_stage;
        $urgency = $this->lower($lead->urgency);
        $service = $this->lower($lead->service_requested);
        $hasPhone = filled($lead->mobile_whatsapp);
        $hasAssignee = filled($lead->assigned_staff_id);

        if ($grade === 'Spam Risk' || $lead->status === Lead::STATUS_SPAM_INVALID) {
            return 'Review lead validity and mark Spam / Invalid if not genuine.';
        }

        if (!$hasAssignee && in_array($grade, ['Hot', 'Warm'], true)) {
            return 'Assign a sales owner before the next client touchpoint.';
        }

        if ($this->containsAny($urgency, ['emergency', 'urgent', 'today', '24', 'same day', 'asap'])) {
            return $hasPhone
                ? 'Call or WhatsApp the client immediately to confirm urgency, location, and access.'
                : 'Request a phone/WhatsApp number before dispatch planning.';
        }

        if (in_array($status, [Lead::STATUS_QUOTATION_REQUIRED, Lead::STATUS_QUALIFIED], true)
            || in_array($stage, [Lead::STAGE_QUALIFIED, Lead::STAGE_QUOTATION_SENT], true)) {
            return 'Prepare quotation review and confirm missing scope details before sending.';
        }

        if ($this->containsAny($service, ['facility', 'maintenance', 'mep', 'civil', 'hvac', 'contract', 'manpower'])) {
            return 'Confirm full IFM scope, site logistics, and decide whether a site visit is required.';
        }

        if ($hasPhone) {
            return 'Send WhatsApp follow-up to confirm scope, timing, city, and service requirements.';
        }

        return 'Review lead details and request missing contact or scope information.';
    }

    public function quotationDraft(Lead $lead, array $scoreResult = []): string
    {
        $aiDraft = $this->aiQuotationDraft($lead, $scoreResult);

        if ($aiDraft !== null) {
            return $aiDraft;
        }

        $lines = [
            'Internal PSFM Quotation Draft - Review Required',
            'Do not send automatically to the client.',
            '',
            '1. Client Summary',
            '- Lead ID: ' . $lead->uuid,
            '- Company / Client: ' . ($lead->company_name ?: $lead->contact_person ?: 'N/A'),
            '- Contact: ' . trim(($lead->mobile_whatsapp ?: 'N/A') . ' / ' . ($lead->email ?: 'N/A')),
            '- Lead Source: ' . ($lead->domain_source ?: 'premium-sa.com'),
            '',
            '2. Service Scope',
            '- Service Scope: ' . ($lead->service_requested ?: 'N/A'),
            '- City / Site: ' . ($lead->city ?: $lead->district_site_location ?: 'N/A'),
            '- Facility Type: ' . ($lead->facility_property_type ?: 'N/A'),
            '- Urgency: ' . ($lead->urgency ?: 'N/A'),
            '- Contract Duration: ' . ($lead->contract_duration ?: 'N/A'),
            '- Manpower Quantity: ' . ($lead->manpower_quantity ?: 'N/A'),
            '- Turnkey IFM Scope Guardrail: Confirm whether the client expects manpower only or an all-inclusive IFM package covering pest control, planned HVAC preventive maintenance, contingency support, equipment, consumables, and remote-site logistics.',
            '',
            '3. Required Clarifications Before Pricing',
            '- Confirm exact district/site location and access timing.',
            '- Confirm scope size, frequency, working hours, and expected start date.',
            '- Confirm material, tools, spare parts, and client-provided access requirements.',
            '- Confirm supervision, reporting, safety, and manpower expectations.',
            ...$this->turnkeyIfmClarificationLines(),
            '',
            '4. Assumptions For Internal Review',
            '- Pricing is not final until PSFM verifies scope, location, availability, and operating conditions.',
            '- Any emergency, spare parts, special equipment, overtime, transport, or accommodation requirements may affect pricing.',
            '- Do not prepare a manpower-only commercial summary for turnkey IFM enquiries until all soft services, technical PPM, contingency, consumable, equipment, and logistics assumptions are documented.',
            '- Client-facing quotation must be approved by PSFM management before sending.',
            '',
            '5. Manpower / Material Notes',
            '- Manpower: ' . ($lead->manpower_quantity ? $lead->manpower_quantity . ' worker(s) requested or indicated.' : 'Confirm quantity, role type, shift, and duration if manpower is required.'),
            '- Materials: Confirm whether PSFM or client will provide consumables, chemicals, pest-control materials, tools, equipment, spare parts, PPE, uniforms, and site storage.',
            '',
            '6. Site Visit Recommendation',
            '- ' . $this->siteVisitRecommendation($lead),
            '',
            '7. Internal Pricing Checklist',
            '- Labor/manpower cost',
            '- Transport and mobilization',
            '- Actual monthly HVAC preventive maintenance visits, filter/coil scope, asset list, spare parts assumptions, and emergency callout model',
            '- Pest control scope, frequency, target areas, treatment responsibility, and compliance/safety documentation',
            '- Materials, spare parts, chemicals, tools, equipment, PPE, uniforms, and consumables',
            '- Remote-site logistics, accommodation, meals, transport, permits/access, standby resources, and demobilization',
            '- Contingency services, urgent callouts, replacement manpower, overtime, and escalation coverage',
            '- Supervision and reporting',
            '- Urgency/overtime impact',
            '- VAT and payment terms',
            '',
            '8. Opportunity Review',
            '- Score: ' . ($scoreResult['score'] ?? $lead->opportunity_score ?? 'N/A') . '/100',
            '- Grade: ' . ($scoreResult['grade'] ?? 'N/A'),
            '- Key Reasons: ' . implode('; ', (array) ($scoreResult['reasons'] ?? $lead->opportunity_score_reasons ?? [])),
            '',
            '9. Recommended Next Action',
            '- ' . $this->recommendedNextAction($lead, $scoreResult),
            '',
            '10. Client Message Context',
            $lead->message ?: 'N/A',
        ];

        return collect($lines)->map(fn ($line) => (string) $line)->implode("\n");
    }

    public function followUpDraft(Lead $lead, array $scoreResult = [], ?string $nextAction = null): string
    {
        $client = $lead->company_name ?: $lead->contact_person ?: 'Client';
        $service = $lead->service_requested ?: 'your requested service';
        $city = $lead->city ?: $lead->district_site_location ?: 'your site';
        $nextAction ??= $this->recommendedNextAction($lead, $scoreResult);

        $lines = [
            'Internal Follow-up Draft - Do Not Send Automatically',
            '',
            'WhatsApp / Email Draft',
            'Dear ' . $client . ',',
            '',
            'Thank you for contacting Premium Support Facility Management Ltd (PSFM). We received your request for ' . $service . ' in ' . $city . '.',
            'To prepare the correct quotation or coordination plan, please confirm the exact site location, scope size, preferred timing, access requirements, and whether materials or spare parts are required.',
            '',
            'Our team will review the details and advise the suitable next step.',
            '',
            'Best regards,',
            'PSFM Team',
            '',
            'Internal Guidance',
            '- Opportunity Grade: ' . ($scoreResult['grade'] ?? $lead->opportunity_grade ?? 'Review'),
            '- Recommended Action: ' . $nextAction,
            '- Auto-send status: Disabled. Staff approval required.',
        ];

        return collect($lines)->map(fn ($line) => (string) $line)->implode("\n");
    }

    protected function grade(int $score, string $securityStatus, int $securityScore): string
    {
        if (($securityStatus !== '' && $securityStatus !== 'clean') || $securityScore >= 50) {
            return 'Spam Risk';
        }

        return $score >= 70 ? 'Hot' : ($score >= 45 ? 'Warm' : 'Review');
    }

    protected function siteVisitRecommendation(Lead $lead): string
    {
        $scope = $this->lower(implode(' ', [
            $lead->service_requested,
            $lead->facility_property_type,
            $lead->message,
            $lead->contract_duration,
        ]));

        if ($this->containsAny($scope, ['facility', 'mep', 'civil', 'hvac', 'contract', 'warehouse', 'industrial', 'hotel', 'project'])) {
            return 'Site visit is recommended before final quotation.';
        }

        return 'Site visit may not be required for a simple request, but scope confirmation is still required.';
    }

    protected function automationMode(): string
    {
        $mode = (string) config('psfm_ai.sales_crm.mode', 'rules_optional_ai');
        $hasAiKey = filled(config('psfm_ai.api_key'));

        if ($mode === 'rules_optional_ai' && $hasAiKey && config('psfm_ai.sales_crm.enabled')) {
            return 'rules_optional_ai';
        }

        return 'rules';
    }

    protected function aiQuotationDraft(Lead $lead, array $scoreResult): ?string
    {
        if (!config('psfm_ai.sales_crm.enabled')
            || config('psfm_ai.sales_crm.mode') !== 'rules_optional_ai'
            || blank(config('psfm_ai.api_key'))) {
            return null;
        }

        try {
            $payload = $this->openAi->create([
                'model' => config('psfm_ai.models.crm', config('psfm_ai.models.structured', config('psfm_ai.model', 'gpt-5.5'))),
                'max_output_tokens' => (int) config('psfm_ai.max_output_tokens', 420),
                'instructions' => 'You write concise internal-only PSFM quotation drafts for Saudi facility management sales staff. Never write as if the quote has been approved, priced, or sent. Return only JSON matching the supplied schema.',
            'input' => [
                [
                    'role' => 'user',
                    'content' => json_encode([
                            'lead_id' => $lead->uuid,
                            'client' => $lead->company_name ?: $lead->contact_person,
                            'service' => $lead->service_requested,
                            'city' => $lead->city ?: $lead->district_site_location,
                            'facility_type' => $lead->facility_property_type,
                            'urgency' => $lead->urgency,
                            'contract_duration' => $lead->contract_duration,
                        'manpower_quantity' => $lead->manpower_quantity,
                        'message' => $lead->message,
                        'score' => $scoreResult,
                        'mandatory_turnkey_ifm_review' => [
                            'confirm_if_manpower_only_or_all_inclusive_ifm',
                            'pest_control_scope_frequency_and_materials',
                            'actual_monthly_hvac_preventive_maintenance_asset_count_and_visit_frequency',
                            'contingency_services_replacement_manpower_emergency_callouts_and_overtime',
                            'equipment_tools_consumables_spares_ppe_uniforms_and_storage',
                            'remote_site_logistics_transport_accommodation_meals_permits_access_and_demobilization',
                        ],
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
                ],
                'text' => $this->openAi->jsonSchemaTextFormat('psfm_internal_quotation_draft', $this->quotationDraftSchema()),
            ], (string) config('psfm_ai.sales_crm.reasoning_effort', 'medium'), [
                'workflow' => 'crm_quotation_draft',
                'timeout' => config('psfm_ai.sales_crm.timeout', config('psfm_ai.structured.timeout', 10)),
                'max_retries' => 0,
            ]);

            if ($payload === null) {
                return null;
            }

            $draft = $this->openAi->structuredOutput($payload);

            return is_array($draft) ? $this->formatStructuredQuotationDraft($draft) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    protected function quotationDraftSchema(): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'required' => [
                'client_summary',
                'service_scope',
                'required_clarifications',
                'assumptions',
                'manpower_material_notes',
                'site_visit_recommendation',
                'pricing_checklist',
                'manual_review_required',
            ],
            'properties' => [
                'client_summary' => ['type' => 'array', 'items' => ['type' => 'string'], 'minItems' => 1, 'maxItems' => 6],
                'service_scope' => ['type' => 'array', 'items' => ['type' => 'string'], 'minItems' => 1, 'maxItems' => 6],
                'required_clarifications' => ['type' => 'array', 'items' => ['type' => 'string'], 'minItems' => 1, 'maxItems' => 12],
                'assumptions' => ['type' => 'array', 'items' => ['type' => 'string'], 'minItems' => 1, 'maxItems' => 6],
                'manpower_material_notes' => ['type' => 'array', 'items' => ['type' => 'string'], 'minItems' => 1, 'maxItems' => 10],
                'site_visit_recommendation' => ['type' => 'string'],
                'pricing_checklist' => ['type' => 'array', 'items' => ['type' => 'string'], 'minItems' => 1, 'maxItems' => 14],
                'manual_review_required' => ['type' => 'boolean'],
            ],
        ];
    }

    protected function formatStructuredQuotationDraft(array $draft): string
    {
        $lines = [
            'Internal PSFM Quotation Draft - AI Assisted',
            'Do not send automatically to the client.',
            '',
            '1. Client Summary',
            ...$this->bulletLines((array) ($draft['client_summary'] ?? [])),
            '',
            '2. Service Scope',
            ...$this->bulletLines((array) ($draft['service_scope'] ?? [])),
            '',
            '3. Required Clarifications Before Pricing',
            ...$this->bulletLines((array) ($draft['required_clarifications'] ?? [])),
            ...$this->turnkeyIfmClarificationLines(),
            '',
            '4. Assumptions For Internal Review',
            ...$this->bulletLines((array) ($draft['assumptions'] ?? [])),
            '',
            '5. Manpower / Material Notes',
            ...$this->bulletLines((array) ($draft['manpower_material_notes'] ?? [])),
            '',
            '6. Site Visit Recommendation',
            '- ' . trim((string) ($draft['site_visit_recommendation'] ?? 'Confirm whether a site visit is required before final quotation.')),
            '',
            '7. Internal Pricing Checklist',
            ...$this->bulletLines((array) ($draft['pricing_checklist'] ?? [])),
            ...$this->turnkeyIfmPricingLines(),
            '',
            '8. Manual Review',
            '- Staff approval required before any client-facing quotation, pricing, or commitment.',
            '- Manual review required: ' . (($draft['manual_review_required'] ?? true) ? 'Yes' : 'Yes - PSFM policy requires review for all AI-assisted drafts.'),
        ];

        return trim(implode("\n", $lines));
    }

    protected function bulletLines(array $items): array
    {
        return collect($items)
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->map(fn ($item) => '- ' . $item)
            ->values()
            ->all();
    }

    protected function turnkeyIfmClarificationLines(): array
    {
        return [
            '- Confirm whether pest control is included, including treatment areas, frequency, materials, access windows, and reporting.',
            '- Confirm actual monthly HVAC preventive maintenance requirements, asset count, visit frequency, filters/coils scope, and emergency response expectations.',
            '- Confirm contingency services: standby manpower, replacement staff, urgent callouts, overtime, escalation path, and response SLA expectations.',
            '- Confirm equipment, tools, consumables, chemicals, PPE, uniforms, spare parts, storage, and whether each item is PSFM-supplied or client-supplied.',
            '- Confirm all-inclusive remote-site logistics: mobilization, transport, accommodation, meals, permits, site access, welfare, standby, demobilization, and any restricted-area requirements.',
        ];
    }

    protected function turnkeyIfmPricingLines(): array
    {
        return [
            '- Turnkey IFM inclusion/exclusion matrix: manpower, pest control, HVAC PPM, contingency, equipment, consumables, and logistics.',
            '- Remote-site all-inclusive cost assumptions: transport, accommodation, meals, access permits, mobilization, standby, and demobilization.',
        ];
    }

    protected function field(Lead|array $lead, string $field): mixed
    {
        return is_array($lead) ? data_get($lead, $field) : $lead->{$field};
    }

    protected function lower(mixed $value): string
    {
        return Str::lower((string) $value);
    }

    protected function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }

    protected function isChanged(mixed $current, mixed $next): bool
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
