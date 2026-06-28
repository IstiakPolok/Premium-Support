<?php

namespace App\Support;

use App\Jobs\DeliverLeadNotification;
use App\Models\ApplyJob;
use App\Models\CareerOpening;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\VendorRegistration;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LeadCaptureService
{
    public function captureContact(Contact $contact, Request $request, array $validated = []): ?Lead
    {
        return $this->safeCapture(function () use ($contact, $request, $validated) {
            $context = $this->decodeContext($contact->submitted_context);

            return $this->createFromSource([
                'lead_type' => 'Contact enquiry',
                'form_type' => 'contact_form',
                'source_event' => 'contact_form_submit',
                'page_url' => $contact->source_page,
                'service_requested' => $contact->reason,
                'service_slug' => $contact->service_slug,
                'city' => $contact->address,
                'district_site_location' => $contact->address,
                'facility_property_type' => $context['site_type'] ?? null,
                'company_name' => $context['company_name'] ?? ($validated['company_name'] ?? null),
                'contact_person' => $contact->name,
                'mobile_whatsapp' => $contact->phone,
                'email' => $contact->email,
                'urgency' => $context['urgency'] ?? null,
                'preferred_visit_time' => $context['preferred_start_date'] ?? null,
                'contract_duration' => $context['contract_duration'] ?? null,
                'manpower_quantity' => $this->integerOrNull($context['manpower_quantity'] ?? ($context['manpower_quantity_or_scope'] ?? null)),
                'uploaded_files' => $contact->attachment ? ['attachment' => 'media/contact/' . $contact->attachment] : null,
                'message' => $contact->messages,
                'status' => $contact->status === LeadStatus::CONTACT_SPAM
                    ? Lead::STATUS_SPAM_INVALID
                    : ($context['crm_status'] ?? Lead::STATUS_NEW),
                'lead_score' => $context['lead_security_score'] ?? null,
                'security_status' => !empty($context['lead_security_hold']) ? 'spam' : ($contact->spam_status ?: 'clean'),
                'metadata' => [
                    'legacy_status' => $contact->status,
                    'spam_status' => $contact->spam_status,
                    'inquiry_category' => $contact->inquiry_category,
                    'purpose' => $contact->purpose,
                    'manpower_quantity_or_scope' => $context['manpower_quantity_or_scope'] ?? null,
                    'ifm_scope_details' => $context['ifm_scope_details'] ?? null,
                    'duty_hours' => $context['duty_hours'] ?? null,
                    'expected_start_date' => $context['expected_start_date'] ?? null,
                    'special_requirements' => $context['special_requirements'] ?? null,
                    'conversation_summary' => $context['conversation_summary'] ?? null,
                    'submitted_context' => $context,
                ],
            ], $request, $contact);
        });
    }

    public function captureServiceBooking(ServiceBooking $booking, Request $request, ?Service $service = null): ?Lead
    {
        return $this->safeCapture(function () use ($booking, $request, $service) {
            $context = $this->decodeContext($booking->submitted_context);

            return $this->createFromSource([
                'lead_type' => 'Service page enquiry',
                'form_type' => 'service_booking',
                'source_event' => 'service_enquiry_submit',
                'page_url' => $booking->source_page,
                'service_requested' => $booking->service_name ?? $service?->title,
                'service_slug' => $context['service_slug'] ?? $service?->slug,
                'city' => $booking->address,
                'district_site_location' => $booking->address,
                'company_name' => $booking->categories,
                'contact_person' => $booking->name,
                'mobile_whatsapp' => $booking->number,
                'email' => $booking->email,
                'message' => $booking->description,
                'status' => $this->mapNumericStatus($booking->status),
                'lead_score' => $context['lead_security_score'] ?? null,
                'security_status' => !empty($context['lead_security_hold']) ? 'spam' : 'clean',
                'metadata' => [
                    'legacy_status' => $booking->status,
                    'submitted_context' => $context,
                ],
            ], $request, $booking);
        });
    }

    public function captureCareerApplication(ApplyJob $application, Request $request, ?CareerOpening $opening = null): ?Lead
    {
        return $this->safeCapture(function () use ($application, $request, $opening) {
            return $this->createFromSource([
                'lead_type' => 'Career/application enquiry',
                'form_type' => 'career_application',
                'source_event' => 'career_application_submit',
                'page_url' => $application->source_page,
                'service_requested' => $opening?->title ?? $application->categories ?? $application->job_id,
                'city' => $application->city,
                'district_site_location' => $application->address,
                'company_name' => $application->current_company,
                'contact_person' => $application->name,
                'mobile_whatsapp' => $application->phone ?? $application->number,
                'email' => $application->email,
                'uploaded_files' => array_filter([
                    'resume_file' => $application->resume_file,
                    'photo' => $application->photo,
                    'additional_file' => $application->additional_file,
                ]),
                'message' => $application->cover_letter ?? $application->description,
                'status' => $this->mapNumericStatus($application->status),
                'lead_score' => $this->decodeContext($application->submitted_context ?? null)['lead_security_score'] ?? null,
                'security_status' => $application->spam_status ?: 'clean',
                'metadata' => [
                    'job_reference' => $opening?->reference_code ?? $application->job_id,
                    'current_position' => $application->current_position,
                    'experience_years' => $application->experience_years,
                    'notice_period' => $application->notice_period,
                    'legacy_status' => $application->status,
                    'submitted_context' => $this->decodeContext($application->submitted_context ?? null),
                ],
            ], $request, $application);
        });
    }

    public function captureVendorRegistration(VendorRegistration $registration, Request $request): ?Lead
    {
        return $this->safeCapture(function () use ($registration, $request) {
            $context = $this->decodeContext($registration->submitted_context);

            return $this->createFromSource([
                'lead_type' => 'Vendor registration',
                'form_type' => 'vendor_registration',
                'source_event' => 'vendor_registration_submit',
                'page_url' => $registration->source_page,
                'service_requested' => $registration->supplier_category,
                'city' => $registration->city,
                'district_site_location' => $registration->coverage_cities,
                'company_name' => $registration->company_name,
                'contact_person' => $registration->contact_person,
                'mobile_whatsapp' => $registration->phone,
                'email' => $registration->email,
                'manpower_quantity' => $this->integerOrNull($registration->team_size),
                'uploaded_files' => array_filter([
                    'company_profile_file' => $registration->company_profile_file,
                    'cr_certificate_file' => $registration->cr_certificate_file,
                    'vat_certificate_file' => $registration->vat_certificate_file,
                ]),
                'message' => $registration->message ?: $registration->service_scope,
                'status' => $this->mapVendorStatus($registration->status),
                'lead_score' => $context['lead_security_score'] ?? null,
                'security_status' => !empty($context['lead_security_hold']) ? 'spam' : 'clean',
                'metadata' => [
                    'service_scope' => $registration->service_scope,
                    'cr_number' => $registration->cr_number,
                    'vat_number' => $registration->vat_number,
                    'website' => $registration->website,
                    'years_experience' => $registration->years_experience,
                    'legacy_status' => $registration->status,
                    'submitted_context' => $context,
                ],
            ], $request, $registration);
        });
    }

    public function capturePayload(array $payload, Request $request, bool $deliver = true): ?Lead
    {
        return $this->safeCapture(function () use ($payload, $request, $deliver) {
            $payload = $this->normalizePayload($payload, $request);

            if ($this->isClickEvent($payload['source_event'] ?? $payload['form_type'] ?? null)) {
                return $this->captureClickPayload($payload, $request, $deliver);
            }

            return $this->createFromSource($payload, $request, null, $deliver);
        });
    }

    protected function captureClickPayload(array $payload, Request $request, bool $deliver = true): ?Lead
    {
        $payload['dedupe_key'] = $payload['dedupe_key'] ?? $this->dedupeKey($payload, $request);
        $minutes = max(1, (int) config('psfm.crm.click_dedupe_minutes', 10));

        $existing = Lead::where('dedupe_key', $payload['dedupe_key'])
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->latest()
            ->first();

        if ($existing) {
            return $existing;
        }

        return $this->createFromSource($payload, $request, null, $deliver);
    }

    protected function createFromSource(array $data, Request $request, ?Model $source = null, bool $deliver = true): Lead
    {
        $status = $data['status'] ?? Lead::STATUS_NEW;

        if ($source) {
            $existing = Lead::where('source_model_type', $source::class)
                ->where('source_model_id', $source->getKey())
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        $status = in_array($status, Lead::statusOptions(), true) ? $status : Lead::STATUS_NEW;

        $leadData = [
            'domain_source' => $data['domain_source'] ?? $this->domainSource($request, $data['page_url'] ?? null),
            'page_url' => $this->limitText($data['page_url'] ?? $request->headers->get('referer')),
            'referrer_url' => $this->limitText($data['referrer_url'] ?? $request->headers->get('referer')),
            'lead_type' => $data['lead_type'] ?? $this->leadTypeFromEvent($data['source_event'] ?? $data['form_type'] ?? null, $data),
            'form_type' => $data['form_type'] ?? null,
            'source_event' => $data['source_event'] ?? ($data['event'] ?? null),
            'service_requested' => $data['service_requested'] ?? ($data['service'] ?? null),
            'service_slug' => $data['service_slug'] ?? null,
            'city' => $data['city'] ?? $this->cityFromLocation($data['district_site_location'] ?? null),
            'district_site_location' => $data['district_site_location'] ?? ($data['site_location'] ?? $data['location'] ?? null),
            'facility_property_type' => $data['facility_property_type'] ?? ($data['facility_type'] ?? null),
            'company_name' => $data['company_name'] ?? ($data['company'] ?? null),
            'contact_person' => $data['contact_person'] ?? ($data['name'] ?? null),
            'mobile_whatsapp' => $data['mobile_whatsapp'] ?? ($data['phone'] ?? $data['mobile'] ?? null),
            'email' => isset($data['email']) ? strtolower((string) $data['email']) : null,
            'urgency' => $data['urgency'] ?? null,
            'preferred_visit_time' => $data['preferred_visit_time'] ?? ($data['preferred_time'] ?? null),
            'contract_duration' => $data['contract_duration'] ?? null,
            'manpower_quantity' => $this->integerOrNull($data['manpower_quantity'] ?? null),
            'uploaded_files' => $data['uploaded_files'] ?? null,
            'message' => $data['message'] ?? ($data['description'] ?? null),
            'status' => $status,
            'pipeline_stage' => in_array(($data['pipeline_stage'] ?? ''), Lead::stageOptions(), true)
                ? $data['pipeline_stage']
                : Lead::stageFromStatus($status),
            'lead_score' => $this->integerOrNull($data['lead_score'] ?? null),
            'security_status' => $data['security_status'] ?? 'clean',
            'assigned_staff_id' => $data['assigned_staff_id'] ?? null,
            'internal_notes' => $data['internal_notes'] ?? null,
            'follow_up_date' => $data['follow_up_date'] ?? null,
            'source_model_type' => $source ? $source::class : null,
            'source_model_id' => $source?->getKey(),
            'dedupe_key' => $data['dedupe_key'] ?? null,
            'metadata' => $this->metadata($data, $request),
            'ip_address' => Str::limit((string) ($data['ip_address'] ?? $request->ip()), 80, ''),
            'user_agent' => Str::limit((string) ($data['user_agent'] ?? $request->userAgent()), 1000, ''),
        ];

        if (Schema::hasColumn('leads', 'review_bucket')) {
            $leadData = app(LeadQualityClassifier::class)->enrich($leadData);
        }

        $lead = Lead::create($leadData);

        $lead->recordActivity('created', 'Lead created', null, [
            'lead_type' => $lead->lead_type,
            'form_type' => $lead->form_type,
            'domain_source' => $lead->domain_source,
        ]);

        app(LeadOpportunityService::class)->apply($lead);
        app(LeadAiReviewService::class)->review($lead->refresh());

        $lead->refresh();
        if (in_array($lead->status, [Lead::STATUS_QUARANTINED, Lead::STATUS_SPAM_RISK, Lead::STATUS_SPAM, Lead::STATUS_SPAM_INVALID], true)) {
            $deliver = false;
        }

        if ($deliver) {
            DeliverLeadNotification::dispatch($lead->id);
        }

        return $lead;
    }

    protected function normalizePayload(array $payload, Request $request): array
    {
        $event = $payload['event'] ?? $payload['source_event'] ?? $payload['form_type'] ?? null;
        $payload['source_event'] = $event;
        $payload['form_type'] = $payload['form_type'] ?? $event;
        $payload['lead_type'] = $payload['lead_type'] ?? $this->leadTypeFromEvent($event, $payload);
        $payload['domain_source'] = $payload['domain_source'] ?? $this->domainSource($request, $payload['page_url'] ?? null);
        $payload['page_url'] = $payload['page_url'] ?? $request->headers->get('referer');
        $payload['referrer_url'] = $payload['referrer_url'] ?? $request->headers->get('referer');
        $metadata = is_array($payload['metadata'] ?? null) ? $payload['metadata'] : [];
        $payload['metadata'] = array_merge($metadata, [
            'href' => $payload['href'] ?? null,
            'label' => $payload['label'] ?? null,
        ]);

        return $payload;
    }

    protected function leadTypeFromEvent(?string $event, array $payload = []): string
    {
        $event = Str::lower((string) $event);
        $urgency = Str::lower((string) ($payload['urgency'] ?? ''));
        $service = Str::lower((string) ($payload['service_requested'] ?? $payload['service'] ?? ''));

        if (str_contains($event, 'whatsapp')) {
            return 'WhatsApp lead';
        }

        if (str_contains($event, 'call')) {
            return 'Call click lead';
        }

        if (str_contains($event, 'email')) {
            return 'Email click lead';
        }

        if (str_contains($event, 'vendor')) {
            return 'Vendor registration';
        }

        if (str_contains($event, 'career') || str_contains($event, 'application')) {
            return 'Career/application enquiry';
        }

        if (str_contains($event, 'on_demand') || str_contains($event, 'booking')) {
            if (str_contains($urgency, 'emergency') || str_contains($service, 'emergency')) {
                return 'Emergency maintenance request';
            }

            return 'On-demand service booking';
        }

        if (str_contains($event, 'quote') || str_contains($event, 'proposal')) {
            return 'Corporate quotation request';
        }

        if (str_contains($event, 'service')) {
            return 'Service page enquiry';
        }

        return 'Contact enquiry';
    }

    protected function isClickEvent(?string $event): bool
    {
        $event = Str::lower((string) $event);

        return str_contains($event, 'click') || in_array($event, [
            'whatsapp_click',
            'call_click',
            'email_click',
            'quote_click',
            'service_card_cta_click',
            'blog_cta_click',
        ], true);
    }

    protected function metadata(array $data, Request $request): array
    {
        $baseMetadata = is_array($data['metadata'] ?? null) ? $data['metadata'] : [];
        $reserved = [
            'domain_source', 'page_url', 'referrer_url', 'lead_type', 'form_type', 'source_event',
            'service_requested', 'service', 'service_slug', 'city', 'district_site_location', 'site_location',
            'location', 'facility_property_type', 'facility_type', 'company_name', 'company', 'contact_person',
            'name', 'mobile_whatsapp', 'phone', 'mobile', 'email', 'urgency', 'preferred_visit_time',
            'preferred_time', 'contract_duration', 'manpower_quantity', 'uploaded_files', 'message',
            'description', 'status', 'pipeline_stage', 'lead_score', 'security_status', 'assigned_staff_id',
            'internal_notes', 'follow_up_date', 'dedupe_key', 'ip_address', 'user_agent', 'metadata',
            'client_ip', 'recaptcha_token', 'g-recaptcha-response', 'honeypot', '_psfm_company_website',
            '_psfm_booking_website', '_psfm_vendor_website', '_psfm_job_website',
        ];

        return array_filter(array_merge(
            $baseMetadata,
            Arr::except($data, $reserved),
            [
                'request_locale' => app()->getLocale(),
                'request_host' => $request->getHost(),
            ]
        ), fn ($value) => $value !== null && $value !== '');
    }

    protected function dedupeKey(array $payload, Request $request): string
    {
        return sha1(implode('|', [
            $payload['domain_source'] ?? $this->domainSource($request, $payload['page_url'] ?? null),
            $payload['source_event'] ?? $payload['event'] ?? '',
            $payload['href'] ?? data_get($payload, 'metadata.href') ?? '',
            $payload['page_url'] ?? '',
            $payload['service_slug'] ?? $payload['service_requested'] ?? '',
            $request->ip(),
        ]));
    }

    protected function domainSource(Request $request, ?string $pageUrl = null): string
    {
        $host = parse_url((string) $pageUrl, PHP_URL_HOST) ?: $request->getHost();
        $host = Str::lower((string) $host);

        if (str_contains($host, 'psfm-sa.com')) {
            return 'psfm-sa.com';
        }

        if (str_contains($host, 'premium-sa.com') || str_contains($host, '127.0.0.1') || str_contains($host, 'localhost')) {
            return 'premium-sa.com';
        }

        return $host ?: 'premium-sa.com';
    }

    protected function cityFromLocation(?string $location): ?string
    {
        if (!is_string($location) || trim($location) === '') {
            return null;
        }

        return Str::limit(trim(preg_split('/[,|-]/', $location)[0] ?? $location), 120, '');
    }

    protected function mapNumericStatus(mixed $status): string
    {
        return match ((string) $status) {
            LeadStatus::STATUS_CONTACTED => Lead::STATUS_CONTACTED,
            LeadStatus::STATUS_QUOTED => Lead::STATUS_QUOTATION_SENT,
            LeadStatus::STATUS_CONFIRMED => Lead::STATUS_WON,
            LeadStatus::STATUS_COMPLETED => Lead::STATUS_COMPLETED,
            LeadStatus::STATUS_CANCELLED => Lead::STATUS_CANCELLED,
            LeadStatus::STATUS_SPAM => Lead::STATUS_SPAM_INVALID,
            default => Lead::STATUS_NEW,
        };
    }

    protected function mapVendorStatus(?string $status): string
    {
        return match ($status) {
            VendorRegistration::STATUS_UNDER_REVIEW => Lead::STATUS_QUALIFIED,
            VendorRegistration::STATUS_APPROVED => Lead::STATUS_WON,
            VendorRegistration::STATUS_REJECTED => Lead::STATUS_LOST,
            VendorRegistration::STATUS_SPAM => Lead::STATUS_SPAM_INVALID,
            default => Lead::STATUS_NEW,
        };
    }

    protected function integerOrNull(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    protected function decodeContext(mixed $context): array
    {
        if (is_array($context)) {
            return $context;
        }

        if (is_string($context) && $context !== '') {
            $decoded = json_decode($context, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    protected function limitText(mixed $value): ?string
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        return Str::limit($value, 2000, '');
    }

    protected function safeCapture(callable $callback): ?Lead
    {
        try {
            return $callback();
        } catch (\Throwable $exception) {
            Log::error('PSFM CRM lead capture failed.', [
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }
}
