<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Support\EmailNotificationFailureLogger;
use App\Support\LeadCaptureService;
use App\Support\LeadMarket;
use App\Support\LeadSecurityService;
use App\Support\LeadStatus;
use App\Support\PublicMedia;
use App\Support\PublicFormSecurity;
use App\Support\PsfmNotificationMailer;
use App\Support\PsfmSubmissionQuality;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ServiceController extends Controller
{
    public function frontend_Service_Index_Canonical(Request $request)
    {
        $path = parse_url($request->getRequestUri(), PHP_URL_PATH) ?: '';

        if ($path !== '/service' && rtrim($path, '/') === '/service') {
            return redirect('/service', 301);
        }

        return $this->frontend_Service_Index();
    }

    public function frontend_Service_Index()
    {
        # Page Name
        $pageName = "Services";

        $serviceDisplayCards = collect(config('psfm.services.index_cards', []));
        $serviceDisplaySlugs = $serviceDisplayCards
            ->pluck('slug')
            ->filter()
            ->unique()
            ->values()
            ->all();
        $visibleServices = $this->publicServiceCollection($serviceDisplaySlugs)
            ->keyBy('slug');
        $serviceCards = $serviceDisplayCards
            ->map(function (array $card) use ($visibleServices) {
                $service = $visibleServices->get($card['slug'] ?? '');

                if (! $service) {
                    return null;
                }

                $locale = app()->getLocale();

                return [
                    'service' => $service,
                    'slug' => $service->slug,
                    'title' => $locale === 'ar' ? ($card['title_ar'] ?? $card['title']) : $card['title'],
                    'category' => $locale === 'ar' ? ($card['category_ar'] ?? $card['category']) : $card['category'],
                    'group' => $locale === 'ar' ? ($card['group_ar'] ?? $card['group'] ?? $card['category']) : ($card['group'] ?? $card['category']),
                    'description' => $locale === 'ar' ? ($card['description_ar'] ?? $card['description']) : $card['description'],
                    'benefit' => $locale === 'ar' ? ($card['benefit_ar'] ?? $card['benefit']) : $card['benefit'],
                    'icon' => $card['icon'] ?? 'fa-building-circle-check',
                ];
            })
            ->filter()
            ->values();
        $services = $visibleServices->values();
        $localSeoPages = collect(config('psfm_seo.local_seo_pages', []));
        $serviceAreaPages = collect(config('psfm_seo.sector_pages', []))
            ->only([
                'electrical-maintenance-services-saudi-arabia',
                'plumbing-services-saudi-arabia',
                'maintenance-services-jeddah',
                'maintenance-services-riyadh',
                'manpower-supply-company-jeddah',
                'manpower-supply-company-riyadh',
                'cleaning-services-riyadh',
                'cleaning-services-dammam',
                'warehouse-facility-management-services-saudi-arabia',
                'industrial-manpower-supply-saudi-arabia',
                'construction-support-manpower-saudi-arabia',
                'soft-fm-services-saudi-arabia',
                'hard-fm-services-saudi-arabia',
                'civil-works-contractor-jeddah',
            ])
            ->filter();

        return view('frontend.service.index', compact(
            'pageName',
            'services',
            'serviceCards',
            'localSeoPages',
            'serviceAreaPages',
        ));
    }

    public function frontend_Service_Redirect_Canonical(string $service)
    {
        if (in_array($service, config('psfm.services.hidden_slugs', []), true)) {
            return redirect()->route('frontend_Service_Index', [], 301);
        }

        return redirect()->route('frontend_Service_Single', ['service' => $service], 301);
    }

    public function frontend_Service_Single($slug)
    {
        if (in_array($slug, config('psfm.services.hidden_slugs', []), true)) {
            return redirect()->route('frontend_Service_Index', [], 301);
        }

        $service = Service::visibleSlug($slug)->first() ?? $this->configuredService($slug);

        if (!$service) {
            abort(404);
        }

        $services = $this->publicServiceCollection(config('psfm.services.main_slugs', []));
        $servicePage = config("psfm_seo.service_pages.$slug");
        $localizedServicePage = trans("site.service_pages.$slug");

        if (is_array($localizedServicePage) && !empty($localizedServicePage)) {
            $servicePage = array_replace_recursive($servicePage ?? [], $localizedServicePage);
        }

        if (empty($servicePage)) {
            $servicePage = $this->fallbackServicePage($service);
        }

        $relatedServices = collect();

        if ($servicePage) {
            $relatedServices = $this->publicServiceCollection($servicePage['related_services'] ?? [])
                ->keyBy('slug');
        }

        $relatedLocations = collect(config('psfm_seo.location_pages', []))
            ->merge(config('psfm_seo.local_seo_pages', []))
            ->only($servicePage['related_locations'] ?? [])
            ->all();
        $relatedLocalSeoPages = collect(config('psfm_seo.local_seo_pages', []))
            ->filter(fn (array $landingPage) => in_array($service->slug, $landingPage['related_services'] ?? [], true))
            ->take(6);

        $recentBlogs = Blog::where('status', 1)->latest('id')->take(3)->get();
        # Blog Single Page Name
        $pageName = $servicePage['headline'] ?? $service->title;

        $publicServiceImage = PublicMedia::safeFilename($service->image);

        return view('frontend.service.single', compact(
            'pageName',
            'service',
            'publicServiceImage',
            'services',
            'servicePage',
            'relatedServices',
            'relatedLocations',
            'relatedLocalSeoPages',
            'recentBlogs',
        ));
    }

    protected function fallbackServicePage(Service $service): array
    {
        $serviceNames = trans('site.service_names');
        $serviceSummaries = trans('site.service_summaries');
        $serviceName = data_get($serviceNames, $service->slug, $service->title ?: 'PSFM Service');
        $summary = data_get($serviceSummaries, $service->slug, null)
            ?: Str::limit(trim(strip_tags((string) ($service->sort_description ?? ''))), 160);

        if (!$summary) {
            $summary = "{$serviceName} for commercial, industrial, hospitality, retail, and project-based clients across Saudi Arabia.";
        }

        $relatedServices = collect(config('psfm.services.main_slugs', []))
            ->reject(fn (string $slug) => $slug === $service->slug)
            ->take(4)
            ->values()
            ->all();

        return [
            'headline' => $serviceName,
            'meta_title' => "{$serviceName} in Saudi Arabia | PSFM",
            'meta_description' => "PSFM provides {$serviceName} for commercial, industrial, hospitality, retail, and project-based clients across Jeddah, Riyadh, Dammam, Khobar, Jubail, Makkah, Madinah, and wider KSA.",
            'summary' => $summary,
            'overview_body' => "PSFM reviews {$serviceName} requirements according to the site location, operating environment, manpower need, safety access, and required delivery timeline. The goal is to provide practical service support that fits the client's facility, project, or operational scope.",
            'scope' => [
                'Requirement review based on site location, service scope, and operating hours',
                'Monthly, one-time, and project-based support planning where applicable',
                'Coordination with facility management, manpower, cleaning, maintenance, or technical teams',
                'Quotation preparation based on confirmed scope, resources, and mobilization needs',
            ],
            'sectors' => [
                'Commercial buildings and office operations',
                'Industrial, logistics, and warehouse environments',
                'Hospitality, retail, and guest-facing facilities',
                'Contractor-led, handover, and project-based sites',
            ],
            'why_choose_us' => [
                'Saudi-market focused service coordination',
                'Clear enquiry handling and quotation review process',
                'Ability to connect service requirements with PSFM core FM and manpower capabilities',
                'Practical support for Jeddah, Riyadh, Dammam, Khobar, Jubail, Makkah, Madinah, and wider KSA enquiries',
            ],
            'process' => [
                'Review requirement',
                'Confirm scope and site conditions',
                'Prepare quotation or service plan',
                'Coordinate mobilization and support',
            ],
            'faqs' => [
                [
                    'question' => "Can PSFM provide {$serviceName} in Saudi Arabia?",
                    'answer' => "Yes. PSFM reviews {$serviceName} enquiries across Saudi Arabia based on scope, location, workforce or technical requirements, and timeline.",
                ],
                [
                    'question' => 'Can this be arranged as monthly or project-based support?',
                    'answer' => 'Yes. Depending on the requirement, PSFM can review monthly contracts, one-time service needs, and project-based scopes.',
                ],
                [
                    'question' => 'How can I request a quotation?',
                    'answer' => 'Use the contact form, WhatsApp, or call PSFM with your service type, city, site location, manpower quantity if applicable, and preferred start date.',
                ],
            ],
            'related_services' => $relatedServices,
            'related_locations' => ['jeddah', 'riyadh', 'dammam'],
        ];
    }

    public function frontend_Service_Booking(Request $request, LeadSecurityService $securityService)
    {
        $securityService->ensureRequestAllowed($request, 'service_booking_submit');

        $rateKey = 'service-booking:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            throw ValidationException::withMessages([
                'booking' => "Too many service requests. Please try again in {$seconds} seconds or contact PSFM by WhatsApp for urgent support.",
            ]);
        }
        RateLimiter::hit($rateKey, 3600);
        $recaptcha = $securityService->verifyRecaptcha($request, 'psfm_service_booking_submit');

        $validated = $request->validate([
            '_psfm_booking_website' => ['nullable', 'prohibited'],
            'service_id' => ['nullable', 'string', 'max:255'],
            'service_slug' => ['nullable', 'string', 'max:255'],
            'service_name' => ['nullable', 'string', 'max:255'],
            'source_page' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'min:3', 'max:120', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::looksLikeName($value, true) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid name or company contact name.');
                }
            }],
            'company_name' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                if ($value && (!PublicFormSecurity::looksLikeName($value) || PublicFormSecurity::isKeyboardJunk($value))) {
                    $fail('Please enter a valid company name.');
                }
            }],
            'service_market' => ['required', 'string', 'max:80'],
            'service_required' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'min:8', 'max:500', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter a valid city or site location.');
                }
            }],
            'number' => ['required', 'string', 'max:50', function ($attribute, $value, $fail) {
                if (!PublicFormSecurity::isValidPhone($value)) {
                    $fail('Please enter a valid Saudi or international phone number.');
                }
            }],
            'email' => ['required', 'email:rfc,dns', 'max:255', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::isDisposableOrFakeEmail($value)) {
                    $fail('Please enter a valid business or personal email address.');
                }
            }],
            'project_scope' => ['required', 'string', 'min:20', 'max:2000', function ($attribute, $value, $fail) {
                if (PublicFormSecurity::containsSpamPattern($value) || PublicFormSecurity::isKeyboardJunk($value)) {
                    $fail('Please enter useful service requirement details without links or repeated junk text.');
                }
            }],
        ], [
            '_psfm_booking_website.prohibited' => 'Unable to submit this request. Please refresh the page and try again.',
            'service_market.required' => LeadMarket::rejectionMessage(app()->getLocale()),
            'service_required.required' => 'Please select a valid PSFM service.',
            'location.required' => 'Please enter your city or site location.',
            'project_scope.required' => 'Please describe your service requirement.',
        ]);

        $service = null;

        if (filled($validated['service_id'] ?? null) && is_numeric($validated['service_id'])) {
            $service = Service::publiclyVisible()->whereKey($validated['service_id'])->first();
        }

        $serviceSlug = $validated['service_slug'] ?? null;
        if (!$service && $serviceSlug) {
            $service = Service::visibleSlug($serviceSlug)->first() ?? $this->configuredService($serviceSlug);
        }

        if (!$service) {
            throw ValidationException::withMessages([
                'service_required' => 'Please select a valid active PSFM service.',
            ]);
        }

        $normalizedPhone = PublicFormSecurity::normalizePhone($validated['number']);
        $normalizedEmail = strtolower($validated['email']);
        $leadAssessment = $securityService->assess($request, [
            'name' => $validated['name'] ?? '',
            'email' => $normalizedEmail,
            'phone' => $normalizedPhone,
            'address' => $validated['location'] ?? '',
            'reason' => $validated['service_required'] ?? '',
            'message' => $validated['project_scope'] ?? '',
            'source_page' => $validated['source_page'] ?? '',
        ], null, 'service_booking_security', $recaptcha);
        $marketClassification = LeadMarket::classify(
            $validated['service_market'] ?? null,
            $validated['location'] ?? null,
            $normalizedPhone
        );

        if (!($marketClassification['allowed'] ?? false)) {
            throw ValidationException::withMessages([
                'service_market' => LeadMarket::rejectionMessage(app()->getLocale()),
            ]);
        }

        $recentDuplicate = ServiceBooking::where(function ($query) use ($normalizedEmail, $normalizedPhone) {
            $query->where('email', $normalizedEmail)
                ->orWhere('number', $normalizedPhone);
        })->where('created_at', '>=', now()->subMinutes(15))->exists();

        if ($recentDuplicate) {
            throw ValidationException::withMessages([
                'booking' => 'A similar service enquiry was submitted recently. Please wait a few minutes before sending another request.',
            ]);
        }

        $serviceLabel = data_get(trans('site.service_names'), $service->slug, $service->title);

        $quality = PsfmSubmissionQuality::serviceBooking([
            'service_name' => $serviceLabel ?: $service->title,
            'address' => $validated['location'],
            'description' => $validated['project_scope'],
        ], $leadAssessment);

        $bookingPayload = [
            'service_id'   => $service->exists ? $service->id : $service->slug,
            'service_name' => $serviceLabel ?: $service->title,
            'name'         => $validated['name'],
            'number'       => $normalizedPhone,
            'email'        => $normalizedEmail,
            'address'      => $validated['location'],
            'categories'   => $validated['company_name'] ?? null,
            'description'  => $validated['project_scope'],
            'video_url'    => null,
            'website_url'  => null,
            'source_page'  => $validated['source_page'] ?? url()->previous(),
            'ip_address'   => $request->ip(),
            'user_agent'   => Str::limit((string) $request->userAgent(), 500, ''),
            'submitted_context' => [
                'service_slug' => $service->slug,
                'service_title' => $service->title,
                'service_market' => $marketClassification['market'] ?? null,
                'market_label' => $marketClassification['label'] ?? null,
                'market_classification' => $marketClassification['classification'] ?? null,
                'lead_security_score' => $leadAssessment['score'] ?? 0,
                'lead_security_hold' => $leadAssessment['hold'] ?? false,
                'lead_security_reasons' => $leadAssessment['reasons'] ?? [],
            ],
            'status'       => ($leadAssessment['hold'] ?? false) ? LeadStatus::STATUS_SPAM : LeadStatus::STATUS_PENDING,
        ];

        if (Schema::hasColumn('service_bookings', 'pipeline_stage')) {
            $bookingPayload['pipeline_stage'] = ($leadAssessment['hold'] ?? false)
                ? ServiceBooking::STAGE_SPAM
                : ServiceBooking::STAGE_NEW;
        }
        if (Schema::hasColumn('service_bookings', 'validation_score')) {
            $bookingPayload['validation_score'] = $quality['score'];
        }
        if (Schema::hasColumn('service_bookings', 'validation_flags')) {
            $bookingPayload['validation_flags'] = $quality['flags'];
        }
        if (Schema::hasColumn('service_bookings', 'activity_history')) {
            $bookingPayload['activity_history'] = [[
                'type' => 'created',
                'title' => 'Service booking submitted',
                'description' => 'Public service booking request captured for admin review.',
                'metadata' => ['quality_score' => $quality['score']],
                'admin_id' => null,
                'created_at' => now()->toDateTimeString(),
            ]];
        }

        $serviceBooking = ServiceBooking::create($bookingPayload);

        if (!($leadAssessment['hold'] ?? false)) {
            PsfmNotificationMailer::notifyServiceBooking($serviceBooking, $service);
        }

        app(LeadCaptureService::class)->captureServiceBooking($serviceBooking, $request, $service);

        return redirect()->back()->with('success_message', ($serviceLabel ?: 'Service request') . ' | Your quotation request has been submitted successfully.');
    }

    protected function notifyServiceBookingTeam(ServiceBooking $booking, Service $service): void
    {
        $recipient = config('psfm.contact.email');

        if (!$recipient) {
            return;
        }

        $subject = '[PSFM] New service booking enquiry - ' . ($booking->service_name ?? $service->title ?? 'Service');
        $body = collect([
            'Service: ' . ($booking->service_name ?? $service->title ?? 'N/A'),
            'Service Slug: ' . ($service->slug ?? 'N/A'),
            'Name: ' . ($booking->name ?? 'N/A'),
            'Company: ' . ($booking->categories ?? 'N/A'),
            'Email: ' . ($booking->email ?? 'N/A'),
            'Phone: ' . ($booking->number ?? 'N/A'),
            'City / Site Location: ' . ($booking->address ?? 'N/A'),
            'Status: Pending',
            'Source Page: ' . ($booking->source_page ?? 'N/A'),
            'IP Address: ' . ($booking->ip_address ?? 'N/A'),
            '',
            $booking->description ?? '',
        ])->implode("\n");

        try {
            Mail::raw($body, function ($message) use ($recipient, $subject, $booking) {
                $message->to($recipient)->subject($subject);

                if ($booking->email) {
                    $message->replyTo($booking->email, $booking->name ?? null);
                }
            });
        } catch (\Throwable $exception) {
            EmailNotificationFailureLogger::record('service_booking', $booking->id, $recipient, $subject, $exception);
        }
    }

    private function publicServiceCollection(array $slugs = []): Collection
    {
        $slugs = collect($slugs)
            ->filter()
            ->reject(fn (string $slug) => in_array($slug, config('psfm.services.hidden_slugs', []), true))
            ->unique()
            ->values();

        $publishedServices = Service::publiclyVisible()
            ->when($slugs->isNotEmpty(), fn ($query) => $query->whereIn('slug', $slugs->all()))
            ->get()
            ->keyBy('slug');

        if ($slugs->isEmpty()) {
            return $publishedServices->values();
        }

        return $slugs
            ->map(fn (string $slug) => $publishedServices->get($slug) ?? $this->configuredService($slug))
            ->filter()
            ->unique('slug')
            ->values();
    }

    private function configuredService(string $slug, ?array $card = null): ?Service
    {
        if (in_array($slug, config('psfm.services.hidden_slugs', []), true)) {
            return null;
        }

        $servicePage = config("psfm_seo.service_pages.$slug");
        $card = $card
            ?? collect(config('psfm.services.index_cards', []))->firstWhere('slug', $slug)
            ?? collect(config('psfm.homepage.core_service_pillars', []))->firstWhere('slug', $slug);

        if (!$servicePage && !$card) {
            return null;
        }

        $locale = app()->getLocale();
        $title = $locale === 'ar'
            ? ($card['title_ar'] ?? $servicePage['headline'] ?? Str::headline(str_replace('-', ' ', $slug)))
            : ($card['title'] ?? $servicePage['headline'] ?? Str::headline(str_replace('-', ' ', $slug)));
        $summary = $locale === 'ar'
            ? ($card['description_ar'] ?? $servicePage['summary'] ?? '')
            : ($card['description'] ?? $servicePage['summary'] ?? '');

        $service = new Service([
            'slug' => $slug,
            'title' => $title,
            'categories' => $card['category'] ?? $servicePage['service_type'] ?? 'PSFM Service',
            'sort_description' => $summary,
            'description' => '',
            'image' => $this->configuredServiceImage($slug),
            'meta_title' => $servicePage['meta_title'] ?? "{$title} | PSFM",
            'meta_description' => $servicePage['meta_description'] ?? Str::limit(strip_tags($summary), 160),
            'status' => 1,
        ]);

        $service->exists = false;

        return $service;
    }

    private function configuredServiceImage(string $slug): string
    {
        $serviceDirectory = public_path('media/service');
        $fallback = 'psfm-facility-management-technical-team.jpg';
        $approvedImage = $this->configuredServiceImageMap()[$slug] ?? null;

        if (!is_dir($serviceDirectory)) {
            return $fallback;
        }

        if ($approvedImage && file_exists($serviceDirectory . DIRECTORY_SEPARATOR . $approvedImage)) {
            return $approvedImage;
        }

        $matches = glob($serviceDirectory . DIRECTORY_SEPARATOR . $slug . '-*.{jpg,jpeg,png}', GLOB_BRACE) ?: [];

        if (empty($matches)) {
            return $fallback;
        }

        usort($matches, fn (string $a, string $b) => filemtime($b) <=> filemtime($a));

        return basename($matches[0]);
    }

    private function configuredServiceImageMap(): array
    {
        return [
            'facilities-management' => 'psfm-facility-management-technical-team.jpg',
            'facility-management' => 'psfm-facility-management-technical-team.jpg',
            'manpower-supply-services' => 'psfm-manpower-supply-warehouse-team.jpg',
            'manpower-supply' => 'psfm-manpower-supply-warehouse-team.jpg',
            'recruitment' => 'psfm-worker-service-recruitment-workforce-20260505.jpg',
            'soft-services-housekeeping' => 'psfm-housekeeping-retail-cleaning.jpg',
            'housekeeping' => 'psfm-housekeeping-retail-cleaning.jpg',
            'specialized-cleaning-services' => 'psfm-cleaning-commercial-site.jpg',
            'cleaning-services' => 'psfm-cleaning-commercial-site.jpg',
            'carpet-cleaning' => 'psfm-commercial-office-cleaning.jpg',
            'maintenance-operation-services' => 'psfm-maintenance-civil-parking-support.jpg',
            'maintenance-services' => 'psfm-maintenance-civil-parking-support.jpg',
            'mep-contracting' => 'psfm-mep-electrical-team-preparation.jpg',
            'hvac-maintenance' => 'psfm-mep-electrical-team-preparation.jpg',
            'electrical-maintenance' => 'psfm-mep-electrical-team-preparation.jpg',
            'plumbing-maintenance' => 'psfm-maintenance-civil-parking-support.jpg',
            'civil-construction' => 'psfm-civil-works-parking-support.jpg',
            'civil-works' => 'psfm-civil-works-parking-support.jpg',
            'renovation' => 'psfm-civil-works-parking-support.jpg',
            'industrial-services' => 'psfm-industrial-container-logistics.jpg',
            'heavy-equipments' => 'psfm-worker-service-heavy-equipment-20260505.jpg',
            'loading-unloading-labour-ksa' => 'psfm-loading-unloading-container-support.jpg',
            'warehouse-logistics-manpower' => 'psfm-warehouse-logistics-support.jpg',
            'event-management' => 'psfm-project-site-logistics-control.jpg',
            'hospitality-support' => 'psfm-hospitality-front-desk-cleaning.jpg',
            'restaurant-facility-support' => 'psfm-restaurant-facility-support.jpg',
            'regarding-garments' => 'psfm-retail-cleaning-support.jpg',
        ];
    }
}
