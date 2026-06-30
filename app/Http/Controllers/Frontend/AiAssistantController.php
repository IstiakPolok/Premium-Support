<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\PsfmAiAssistantService;
use App\Support\LeadMarket;
use App\Support\LeadCaptureService;
use App\Support\LeadSecurityService;
use App\Support\LeadStatus;
use App\Support\PsfmNotificationMailer;
use App\Support\PublicFormSecurity;
use App\Support\WhatsAppLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AiAssistantController extends Controller
{
    public function message(Request $request, PsfmAiAssistantService $assistant): JsonResponse
    {
        $rateKey = 'psfm-ai-message:' . $request->ip();
        $limits = config('psfm_ai.rate_limit');

        if (RateLimiter::tooManyAttempts($rateKey, $limits['message_attempts'] ?? 20)) {
            return response()->json([
                'reply' => $request->input('locale') === 'ar'
                    ? 'تم إرسال عدد كبير من الرسائل. يرجى المحاولة بعد قليل أو التواصل عبر واتساب.'
                    : 'Too many messages were sent. Please try again shortly or contact PSFM on WhatsApp.',
                'rate_limited' => true,
            ], 429);
        }

        RateLimiter::hit($rateKey, $limits['message_decay_seconds'] ?? 600);

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:900'],
            'locale' => ['nullable', Rule::in(['en', 'ar'])],
            'page_url' => ['nullable', 'url:http,https', 'max:500'],
        ]);

        $message = trim($validated['message']);

        if (PublicFormSecurity::containsSpamPattern($message) || PublicFormSecurity::isKeyboardJunk($message)) {
            return response()->json([
                'reply' => ($validated['locale'] ?? app()->getLocale()) === 'ar'
                    ? 'يرجى إرسال تفاصيل واضحة عن الخدمة المطلوبة بدون روابط أو نصوص مكررة.'
                    : 'Please send clear service details without links or repeated text.',
                'fallback' => true,
                'lead_prompt' => false,
            ], 422);
        }

        return response()->json($assistant->reply(
            $message,
            $validated['locale'] ?? app()->getLocale(),
            $validated['page_url'] ?? null
        ));
    }

    public function lead(Request $request, LeadSecurityService $securityService): JsonResponse
    {
        $securityService->ensureRequestAllowed($request, 'ai_assistant_lead_submit');

        $rateKey = 'psfm-ai-lead:' . $request->ip();
        $limits = config('psfm_ai.rate_limit');

        if (RateLimiter::tooManyAttempts($rateKey, $limits['lead_attempts'] ?? 5)) {
            return response()->json([
                'message' => $request->input('locale') === 'ar'
                    ? 'تم إرسال عدة طلبات مؤخراً. يرجى المحاولة لاحقاً أو التواصل عبر واتساب.'
                    : 'Several requests were submitted recently. Please try again later or contact PSFM on WhatsApp.',
            ], 429);
        }

        RateLimiter::hit($rateKey, $limits['lead_decay_seconds'] ?? 1800);
        $recaptcha = $securityService->verifyRecaptcha($request, 'psfm_ai_lead_submit');

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'min:2', 'max:255'],
            'company_name' => ['nullable', 'string', 'min:2', 'max:255'],
            'contact_person' => ['nullable', 'string', 'min:2', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'service_market' => ['required', Rule::in(LeadMarket::allowedKeys())],
            'address' => ['nullable', 'string', 'min:2', 'max:255'],
            'project_location' => ['nullable', 'string', 'min:2', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
            'required_service' => ['nullable', 'string', 'max:255'],
            'site_type' => ['nullable', 'string', 'max:255'],
            'engagement_type' => ['nullable', Rule::in(['Monthly Contract', 'One-Time Service', 'Project-Based'])],
            'manpower_quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'manpower_quantity_or_scope' => ['nullable', 'string', 'max:700'],
            'duty_hours' => ['nullable', 'string', 'max:255'],
            'preferred_start_date' => ['nullable', 'date'],
            'expected_start_date' => ['nullable', 'string', 'max:120'],
            'contract_duration' => ['nullable', 'string', 'max:255'],
            'special_requirements' => ['nullable', 'string', 'max:1200'],
            'message' => ['nullable', 'string', 'min:10', 'max:2500'],
            'locale' => ['nullable', Rule::in(['en', 'ar'])],
            'source_page' => ['nullable', 'url:http,https', 'max:500'],
            'conversation_summary' => ['nullable', 'string', 'max:2500'],
        ]);

        $sourcePage = $this->safeSourcePage($validated['source_page'] ?? $request->headers->get('referer'))
            ?? url('/');
        $validated['source_page'] = $sourcePage;

        $contactPerson = trim((string) ($validated['contact_person'] ?? $validated['name'] ?? ''));
        $companyName = trim((string) ($validated['company_name'] ?? ''));
        $phone = trim((string) ($validated['phone'] ?? $validated['mobile'] ?? ''));
        $projectLocation = trim((string) ($validated['project_location'] ?? $validated['address'] ?? ''));
        $requiredService = trim((string) ($validated['required_service'] ?? $validated['reason'] ?? ''));
        $message = trim((string) ($validated['message'] ?? $this->assistantLeadMessage($validated)));

        if ($contactPerson === '' || $phone === '' || $projectLocation === '' || $requiredService === '' || mb_strlen($message) < 10) {
            return response()->json([
                'message' => ($validated['locale'] ?? app()->getLocale()) === 'ar'
                    ? 'يرجى إكمال اسم مسؤول التواصل، رقم الجوال، موقع المشروع، الخدمة المطلوبة، وملخص الطلب.'
                    : 'Please complete the contact person, mobile number, project location, required service, and request summary.',
            ], 422);
        }

        if (!PublicFormSecurity::isValidPhone($phone)) {
            return response()->json([
                'message' => ($validated['locale'] ?? app()->getLocale()) === 'ar'
                    ? 'يرجى إدخال رقم واتساب أو هاتف صحيح.'
                    : 'Please enter a valid WhatsApp or phone number.',
            ], 422);
        }

        $normalizedPhone = PublicFormSecurity::normalizePhone($phone);
        $marketClassification = LeadMarket::classify(
            $validated['service_market'] ?? null,
            $projectLocation,
            $normalizedPhone
        );

        if (!$marketClassification['allowed']) {
            return response()->json([
                'message' => LeadMarket::rejectionMessage($validated['locale'] ?? app()->getLocale()),
            ], 422);
        }

        $leadAssessment = $securityService->assess($request, [
            'name' => $contactPerson,
            'email' => $validated['email'] ?? '',
            'phone' => $normalizedPhone,
            'address' => $projectLocation,
            'reason' => $requiredService,
            'message' => $message,
            'source_page' => $sourcePage,
            'conversation_summary' => $validated['conversation_summary'] ?? '',
        ], null, 'ai_assistant_lead_security', $recaptcha);

        $contact = new Contact();
        $contact->name = $contactPerson;
        $contact->email = !empty($validated['email']) ? strtolower($validated['email']) : null;
        $contact->phone = $normalizedPhone;
        $contact->address = $projectLocation;
        $contact->purpose = 'quotation';
        $contact->reason = $requiredService;
        $contact->inquiry_category = 'Website AI Assistant Lead';
        $contact->source_page = $sourcePage;
        $contact->spam_status = $leadAssessment['spam_status'];
        $contact->status = ($leadAssessment['hold'] ?? false)
            ? LeadStatus::CONTACT_SPAM
            : LeadStatus::CONTACT_PENDING;
        $contact->submitted_context = json_encode([
            'source' => 'psfm_website_ai_assistant',
            'locale' => $validated['locale'] ?? app()->getLocale(),
            'company_name' => $companyName,
            'contact_person' => $contactPerson,
            'mobile' => $normalizedPhone,
            'required_service' => $requiredService,
            'project_location' => $projectLocation,
            'site_type' => $validated['site_type'] ?? null,
            'manpower_quantity_or_scope' => $validated['manpower_quantity_or_scope'] ?? null,
            'duty_hours' => $validated['duty_hours'] ?? null,
            'expected_start_date' => $validated['expected_start_date'] ?? ($validated['preferred_start_date'] ?? null),
            'contract_duration' => $validated['contract_duration'] ?? null,
            'special_requirements' => $validated['special_requirements'] ?? null,
            'service_market' => $marketClassification['market'] ?? null,
            'market_label' => $marketClassification['label'] ?? null,
            'market_classification' => $marketClassification['classification'] ?? null,
            'engagement_type' => $validated['engagement_type'] ?? null,
            'manpower_quantity' => $validated['manpower_quantity'] ?? null,
            'preferred_start_date' => $validated['preferred_start_date'] ?? null,
            'crm_status' => 'New Website Enquiry',
            'conversation_summary' => Str::limit($validated['conversation_summary'] ?? '', 1800, ''),
            'lead_security_score' => $leadAssessment['score'] ?? 0,
            'lead_security_hold' => $leadAssessment['hold'] ?? false,
            'lead_security_reasons' => $leadAssessment['reasons'] ?? [],
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
        ], JSON_UNESCAPED_UNICODE);
        $contact->messages = collect([
            'Source: PSFM Website AI Assistant',
            'Company Name: ' . ($companyName ?: 'Not provided'),
            'Contact Person: ' . $contactPerson,
            'Service Market: ' . ($marketClassification['label'] ?? 'Not provided'),
            'City / Site Location: ' . $projectLocation,
            'Site Type / Sector: ' . ($validated['site_type'] ?? 'Not provided'),
            'Required Service: ' . $requiredService,
            'Required Manpower Quantity or Scope: ' . ($validated['manpower_quantity_or_scope'] ?? ($validated['manpower_quantity'] ?? 'Not provided')),
            'Duty Hours / Shift: ' . ($validated['duty_hours'] ?? 'Not provided'),
            'Expected Start Date: ' . ($validated['expected_start_date'] ?? ($validated['preferred_start_date'] ?? 'Not provided')),
            'Contract Duration: ' . ($validated['contract_duration'] ?? 'Not provided'),
            'IFM Scope / Special Requirements: ' . ($validated['special_requirements'] ?? 'Not provided'),
            'Service Type: ' . ($validated['engagement_type'] ?? 'Not provided'),
            'Message: ' . $message,
        ])->implode("\n");
        $contact->save();

        if (!($leadAssessment['hold'] ?? false)) {
            PsfmNotificationMailer::notifyContact($contact);
        }

        app(LeadCaptureService::class)->captureContact($contact, $request, $validated);

        $whatsAppText = collect([
            'PSFM Website AI Assistant Lead',
            'Company: ' . ($companyName ?: 'Not provided'),
            'Contact Person: ' . $contactPerson,
            'Phone: ' . $contact->phone,
            'Service Market: ' . ($marketClassification['label'] ?? 'Not provided'),
            'City/Site: ' . $projectLocation,
            'Service: ' . $requiredService,
            'Type: ' . ($validated['engagement_type'] ?? 'Not provided'),
            'Quantity/Scope: ' . ($validated['manpower_quantity_or_scope'] ?? ($validated['manpower_quantity'] ?? 'Not provided')),
            'Duty Hours: ' . ($validated['duty_hours'] ?? 'Not provided'),
            'Start Date: ' . ($validated['expected_start_date'] ?? ($validated['preferred_start_date'] ?? 'Not provided')),
            'Contract Duration: ' . ($validated['contract_duration'] ?? 'Not provided'),
            'Message: ' . $message,
        ])->implode("\n");

        return response()->json([
            'message' => ($validated['locale'] ?? app()->getLocale()) === 'ar'
                ? 'تم حفظ طلبك. يمكنك أيضاً إرسال التفاصيل مباشرة عبر واتساب.'
                : 'Your request has been saved. You can also send the details directly on WhatsApp.',
            'contact_id' => $contact->id,
            'whatsapp_url' => WhatsAppLink::url(config('psfm.contact.assistant_whatsapp_href', config('psfm.contact.whatsapp_href')), $whatsAppText),
        ]);
    }

    private function assistantLeadMessage(array $data): string
    {
        return collect([
            'Company Name' => $data['company_name'] ?? null,
            'Contact Person' => $data['contact_person'] ?? ($data['name'] ?? null),
            'Mobile' => $data['mobile'] ?? ($data['phone'] ?? null),
            'Email' => $data['email'] ?? null,
            'Required Service' => $data['required_service'] ?? ($data['reason'] ?? null),
            'Project Location' => $data['project_location'] ?? ($data['address'] ?? null),
            'Site Type / Sector' => $data['site_type'] ?? null,
            'Manpower Quantity or Scope' => $data['manpower_quantity_or_scope'] ?? ($data['manpower_quantity'] ?? null),
            'Duty Hours / Shift' => $data['duty_hours'] ?? null,
            'Expected Start Date' => $data['expected_start_date'] ?? ($data['preferred_start_date'] ?? null),
            'Contract Duration' => $data['contract_duration'] ?? null,
            'IFM Scope / Special Requirements' => $data['special_requirements'] ?? null,
        ])
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value, $label) => $label . ': ' . $value)
            ->implode("\n");
    }

    private function safeSourcePage(?string $sourcePage): ?string
    {
        $sourcePage = trim((string) $sourcePage);

        if ($sourcePage === '') {
            return null;
        }

        $sourcePage = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $sourcePage) ?? '');
        $sourcePage = Str::limit($sourcePage, 500, '');

        if (!filter_var($sourcePage, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($sourcePage);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (!in_array($scheme, ['http', 'https'], true) || $host === '' || !$this->isAllowedSourcePageHost($host)) {
            return null;
        }

        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = (string) ($parts['path'] ?? '');
        $clean = rtrim("{$scheme}://{$host}{$port}{$path}", '/');

        return $clean !== '' ? $clean : "{$scheme}://{$host}{$port}";
    }

    private function isAllowedSourcePageHost(string $host): bool
    {
        $host = strtolower(preg_replace('/^www\./', '', $host) ?? $host);
        $configuredHosts = collect(config('domain.allowed_domain', []))
            ->merge([
                parse_url((string) config('psfm.contact.primary_website_url'), PHP_URL_HOST),
                parse_url((string) config('psfm.contact.secondary_website_url'), PHP_URL_HOST),
                config('psfm.contact.website'),
                'premium-sa.com',
                'psfm-sa.com',
                'localhost',
                '127.0.0.1',
            ])
            ->filter()
            ->map(fn ($candidate) => strtolower(preg_replace('/^www\./', '', (string) $candidate) ?? (string) $candidate))
            ->unique()
            ->values();

        return $configuredHosts->contains($host);
    }
}
