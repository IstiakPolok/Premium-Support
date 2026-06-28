<?php

namespace App\Http\Controllers\Mcp;

use App\Http\Controllers\Controller;
use App\Models\ApplyJob;
use App\Models\Blog;
use App\Models\CareerOpening;
use App\Models\Contact;
use App\Models\Service;
use App\Models\ServiceBooking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PsfmMcpController extends Controller
{
    private const SERVER_NAME = 'psfm-secure-business-mcp';
    private const SERVER_VERSION = '1.0.0';

    public function protectedResource(): JsonResponse
    {
        $origin = $this->origin();

        return response()->json([
            'resource' => $origin,
            'authorization_servers' => config('psfm_mcp.authorization_servers', []),
            'scopes_supported' => config('psfm_mcp.scopes', []),
            'resource_documentation' => 'https://premium-sa.com/privacy-policy',
        ]);
    }

    public function sse(Request $request): StreamedResponse|JsonResponse
    {
        if ($request->isMethod('HEAD')) {
            return response()->json(['status' => 'ok']);
        }

        if ($auth = $this->guard($request)) {
            return $auth;
        }

        if ($limited = $this->rateLimit($request)) {
            return $limited;
        }

        if ($request->isMethod('POST')) {
            return $this->streamableHttp($request);
        }

        $sessionId = (string) Str::uuid();
        $ttl = now()->addSeconds((int) config('psfm_mcp.session_ttl_seconds', 300));
        Cache::put($this->sessionKey($sessionId), true, $ttl);
        Cache::put($this->queueKey($sessionId), [], $ttl);

        $this->logRequest($request, 'sse.open', ['session_id' => $sessionId]);

        return response()->stream(function () use ($sessionId, $ttl) {
            $messageEndpoint = '/sse/message?sessionId=' . rawurlencode($sessionId);
            $this->emitSse('endpoint', $messageEndpoint);
            $this->emitSse('ready', json_encode([
                'server' => self::SERVER_NAME,
                'version' => self::SERVER_VERSION,
            ], JSON_UNESCAPED_SLASHES));

            $startedAt = time();
            $maxSeconds = max(15, (int) config('psfm_mcp.sse_stream_seconds', 240));

            while (!connection_aborted() && (time() - $startedAt) < $maxSeconds) {
                $messages = Cache::pull($this->queueKey($sessionId), []);

                foreach ((array) $messages as $message) {
                    $this->emitSse('message', json_encode($message, JSON_UNESCAPED_SLASHES));
                }

                Cache::put($this->sessionKey($sessionId), true, $ttl);

                echo ": keepalive\n\n";
                @ob_flush();
                flush();
                usleep(500000);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function streamableHttp(Request $request): JsonResponse
    {
        $payload = json_decode((string) $request->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            return response()->json(['error' => 'Invalid JSON-RPC payload.'], 400);
        }

        $requests = array_is_list($payload) ? $payload : [$payload];
        $responses = [];
        $sessionId = 'streamable-' . hash('sha256', (string) $request->ip() . '|' . (string) $request->userAgent());

        foreach ($requests as $rpcRequest) {
            if (!is_array($rpcRequest)) {
                continue;
            }

            $response = $this->handleRpc($rpcRequest, $request, $sessionId);

            if ($response !== null) {
                $responses[] = $response;
            }
        }

        if ($responses === []) {
            return response()->json(null, 202);
        }

        return response()->json(array_is_list($payload) ? $responses : $responses[0]);
    }

    public function message(Request $request): Response|JsonResponse
    {
        if ($auth = $this->guard($request)) {
            return $auth;
        }

        if ($limited = $this->rateLimit($request)) {
            return $limited;
        }

        $sessionId = $this->cleanString((string) $request->query('sessionId'), 80);

        if ($sessionId === '' || !Cache::has($this->sessionKey($sessionId))) {
            return response()->json(['error' => 'Unknown or expired MCP session. Reconnect to /sse.'], 404);
        }

        $payload = json_decode((string) $request->getContent(), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($payload)) {
            return response()->json(['error' => 'Invalid JSON-RPC payload.'], 400);
        }

        $requests = array_is_list($payload) ? $payload : [$payload];
        $responses = [];

        foreach ($requests as $rpcRequest) {
            if (!is_array($rpcRequest)) {
                continue;
            }

            $response = $this->handleRpc($rpcRequest, $request, $sessionId);

            if ($response !== null) {
                $responses[] = $response;
            }
        }

        if ($responses !== []) {
            $queue = Cache::get($this->queueKey($sessionId), []);
            array_push($queue, ...$responses);
            Cache::put($this->queueKey($sessionId), $queue, now()->addSeconds((int) config('psfm_mcp.session_ttl_seconds', 300)));
        }

        return response('', 202);
    }

    private function handleRpc(array $request, Request $httpRequest, string $sessionId): ?array
    {
        $id = $request['id'] ?? null;
        $method = (string) ($request['method'] ?? '');
        $params = is_array($request['params'] ?? null) ? $request['params'] : [];

        if ($id === null) {
            $this->logRequest($httpRequest, $method, ['session_id' => $sessionId, 'notification' => true]);
            return null;
        }

        try {
            $result = match ($method) {
                'initialize' => $this->initializeResult(),
                'ping' => (object) [],
                'tools/list' => ['tools' => $this->tools()],
                'tools/call' => $this->callTool($params, $httpRequest, $sessionId),
                'resources/list', 'prompts/list' => [$method === 'resources/list' ? 'resources' : 'prompts' => []],
                default => throw new \InvalidArgumentException('Unsupported MCP method: ' . $method),
            };

            $this->logRequest($httpRequest, $method, [
                'session_id' => $sessionId,
                'tool' => $params['name'] ?? null,
            ]);

            return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
        } catch (\Throwable $exception) {
            Log::warning('PSFM MCP request failed', [
                'method' => $method,
                'tool' => $params['name'] ?? null,
                'session_id' => $sessionId,
                'error' => $exception->getMessage(),
            ]);

            return [
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => [
                    'code' => -32602,
                    'message' => $exception->getMessage(),
                ],
            ];
        }
    }

    private function initializeResult(): array
    {
        return [
            'protocolVersion' => '2024-11-05',
            'capabilities' => [
                'tools' => ['listChanged' => false],
            ],
            'serverInfo' => [
                'name' => self::SERVER_NAME,
                'version' => self::SERVER_VERSION,
            ],
            'instructions' => 'Secure PSFM business MCP server. Use only approved read-only business planning and drafting tools. No database passwords, server files, admin mutation, or destructive actions are available.',
        ];
    }

    private function tools(): array
    {
        return [
            $this->tool('website_seo_page_analysis', 'Use this when PSFM needs a website SEO page analysis for a service, blog, location, or custom Premium Support Facility Management page.', [
                'page_type' => ['type' => 'string', 'enum' => ['service', 'blog', 'location', 'custom']],
                'slug' => ['type' => 'string', 'maxLength' => 120],
                'url' => ['type' => 'string', 'maxLength' => 255],
                'language' => ['type' => 'string', 'enum' => ['en', 'ar']],
            ], ['page_type']),
            $this->tool('lead_inquiry_reading', 'Use this when PSFM needs to read recent lead, contact, or quote inquiries for follow-up planning. This is read-only.', [
                'source' => ['type' => 'string', 'enum' => ['contacts', 'service_bookings', 'all']],
                'status' => ['type' => 'string', 'maxLength' => 40],
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 25],
            ]),
            $this->tool('quotation_draft_generation', 'Use this when PSFM needs a professional quotation draft for facility management, turnkey IFM, manpower, maintenance, or contracting services. This creates text only and does not save records.', [
                'client_name' => ['type' => 'string', 'maxLength' => 120],
                'service_scope' => ['type' => 'string', 'maxLength' => 1200],
                'ifm_scope_details' => ['type' => 'string', 'maxLength' => 1500],
                'location' => ['type' => 'string', 'maxLength' => 120],
                'contract_duration' => ['type' => 'string', 'maxLength' => 80],
                'manpower_count' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 10000],
                'language' => ['type' => 'string', 'enum' => ['en', 'ar', 'bn']],
            ], ['client_name', 'service_scope']),
            $this->tool('hr_candidate_filtering', 'Use this when PSFM HR needs to filter candidate applications by job, skills, city, experience, or status. This is read-only.', [
                'career_slug' => ['type' => 'string', 'maxLength' => 120],
                'skills_any' => ['type' => 'array', 'items' => ['type' => 'string', 'maxLength' => 60], 'maxItems' => 10],
                'city' => ['type' => 'string', 'maxLength' => 80],
                'status' => ['type' => 'string', 'maxLength' => 40],
                'min_experience_years' => ['type' => 'integer', 'minimum' => 0, 'maximum' => 50],
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 25],
            ]),
            $this->tool('operations_schedule_reading', 'Use this when PSFM operations needs to read pending service bookings and field-work demand signals. This is read-only and does not modify schedules.', [
                'service_name' => ['type' => 'string', 'maxLength' => 120],
                'status' => ['type' => 'string', 'maxLength' => 40],
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 25],
            ]),
            $this->tool('seo_task_planning', 'Use this when PSFM needs a practical SEO task plan for Saudi Arabia or GCC facility management lead generation.', [
                'target_service' => ['type' => 'string', 'maxLength' => 160],
                'target_city' => ['type' => 'string', 'maxLength' => 80],
                'language' => ['type' => 'string', 'enum' => ['en', 'ar']],
                'priority' => ['type' => 'string', 'enum' => ['technical', 'content', 'local_seo', 'conversion']],
            ], ['target_service']),
            $this->tool('backlink_outreach_planning', 'Use this when PSFM needs a safe backlink outreach plan for authority building without spam or risky link schemes.', [
                'industry' => ['type' => 'string', 'maxLength' => 120],
                'target_city' => ['type' => 'string', 'maxLength' => 80],
                'language' => ['type' => 'string', 'enum' => ['en', 'ar']],
                'monthly_target' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 50],
            ], ['industry']),
        ];
    }

    private function tool(string $name, string $description, array $properties, array $required = []): array
    {
        return [
            'name' => $name,
            'description' => $description,
            'inputSchema' => [
                'type' => 'object',
                'properties' => $properties,
                'required' => $required,
                'additionalProperties' => false,
            ],
            'annotations' => [
                'readOnlyHint' => true,
                'destructiveHint' => false,
                'idempotentHint' => true,
                'openWorldHint' => false,
            ],
        ];
    }

    private function callTool(array $params, Request $request, string $sessionId): array
    {
        $name = (string) ($params['name'] ?? '');
        $arguments = is_array($params['arguments'] ?? null) ? $params['arguments'] : [];

        $result = match ($name) {
            'website_seo_page_analysis' => $this->websiteSeoPageAnalysis($arguments),
            'lead_inquiry_reading' => $this->leadInquiryReading($arguments),
            'quotation_draft_generation' => $this->quotationDraftGeneration($arguments),
            'hr_candidate_filtering' => $this->hrCandidateFiltering($arguments),
            'operations_schedule_reading' => $this->operationsScheduleReading($arguments),
            'seo_task_planning' => $this->seoTaskPlanning($arguments),
            'backlink_outreach_planning' => $this->backlinkOutreachPlanning($arguments),
            default => throw new \InvalidArgumentException('Tool is not approved for PSFM MCP: ' . $name),
        };

        $this->logRequest($request, 'tools/call.result', [
            'session_id' => $sessionId,
            'tool' => $name,
            'items' => is_countable($result['data'] ?? null) ? count($result['data']) : null,
        ]);

        return [
            'content' => [[
                'type' => 'text',
                'text' => json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            ]],
            'structuredContent' => $result,
        ];
    }

    private function websiteSeoPageAnalysis(array $arguments): array
    {
        $pageType = $this->enum($arguments['page_type'] ?? 'custom', ['service', 'blog', 'location', 'custom'], 'custom');
        $slug = Str::slug($this->cleanString((string) ($arguments['slug'] ?? ''), 120));
        $url = $this->approvedUrl((string) ($arguments['url'] ?? ''));
        $language = $this->enum($arguments['language'] ?? 'en', ['en', 'ar'], 'en');
        $record = null;

        if ($pageType === 'service' && $slug !== '' && Schema::hasTable('services')) {
            $record = Service::where('slug', $slug)->first();
        }

        if ($pageType === 'blog' && $slug !== '' && Schema::hasTable('blogs')) {
            $record = Blog::where('slug', $slug)->first();
        }

        $title = $this->plain($record->meta_title ?? $record->title ?? Str::headline($slug ?: $pageType));
        $description = $this->plain($record->meta_description ?? $record->sort_description ?? $record->description ?? '');
        $keywords = $this->plain($record->meta_keywords ?? '');

        $recommendations = [
            'Strengthen the H1 and title around PSFM, the service category, and the Saudi target city.',
            'Add conversion copy for inspection, mobilization timeline, manpower availability, safety compliance, and long-term contract support.',
            'Use internal links to service, industry, contact, and location pages.',
            'Add FAQ content for procurement teams, response time, documentation, and compliance.',
            'Ensure the page has a clear quotation CTA and WhatsApp/contact path above the fold.',
        ];

        if ($language === 'ar') {
            $recommendations[] = 'Prepare Arabic metadata and Arabic page copy for GCC decision-makers searching in Arabic.';
        }

        return [
            'summary' => 'SEO analysis prepared for a PSFM website page.',
            'data' => [
                'page_type' => $pageType,
                'slug' => $slug,
                'url' => $url,
                'current_title' => Str::limit($title, 180, ''),
                'current_meta_description' => Str::limit($description, 260, ''),
                'current_keywords' => Str::limit($keywords, 220, ''),
                'recommendations' => $recommendations,
            ],
        ];
    }

    private function leadInquiryReading(array $arguments): array
    {
        $source = $this->enum($arguments['source'] ?? 'all', ['contacts', 'service_bookings', 'all'], 'all');
        $status = $this->cleanString((string) ($arguments['status'] ?? ''), 40);
        $limit = $this->boundedInt($arguments['limit'] ?? 10, 1, 25, 10);
        $items = [];

        if (($source === 'contacts' || $source === 'all') && Schema::hasTable('contacts')) {
            $query = Contact::query()->latest();
            $query->when($status !== '' && Schema::hasColumn('contacts', 'status'), fn ($query) => $query->where('status', $status));

            foreach ($query->limit($limit)->get() as $lead) {
                $items[] = [
                    'source' => 'contact',
                    'id' => $lead->id,
                    'name' => $this->plain($lead->name),
                    'email' => $this->plain($lead->email),
                    'phone' => $this->plain($lead->phone),
                    'purpose' => $this->plain($lead->purpose ?? $lead->reason ?? ''),
                    'category' => $this->plain($lead->inquiry_category ?? ''),
                    'service_slug' => $this->plain($lead->service_slug ?? ''),
                    'status' => $this->plain($lead->status ?? ''),
                    'message' => Str::limit($this->plain($lead->messages ?? ''), 500),
                    'created_at' => optional($lead->created_at)->toDateTimeString(),
                ];
            }
        }

        if (($source === 'service_bookings' || $source === 'all') && Schema::hasTable('service_bookings')) {
            $query = ServiceBooking::query()->latest();
            $query->when($status !== '', fn ($query) => $query->where('status', $status));

            foreach ($query->limit($limit)->get() as $booking) {
                $items[] = [
                    'source' => 'service_booking',
                    'id' => $booking->id,
                    'service_name' => $this->plain($booking->service_name),
                    'name' => $this->plain($booking->name),
                    'email' => $this->plain($booking->email),
                    'phone' => $this->plain($booking->number),
                    'address' => $this->plain($booking->address),
                    'status' => $this->plain($booking->status),
                    'description' => Str::limit($this->plain($booking->description), 500),
                    'created_at' => optional($booking->created_at)->toDateTimeString(),
                ];
            }
        }

        return [
            'summary' => 'Recent PSFM lead and inquiry records retrieved in read-only mode.',
            'data' => array_slice($items, 0, $limit),
        ];
    }

    private function quotationDraftGeneration(array $arguments): array
    {
        $client = $this->cleanString((string) ($arguments['client_name'] ?? 'Valued Client'), 120);
        $scope = $this->cleanString((string) ($arguments['service_scope'] ?? ''), 1200);
        $ifmScopeDetails = $this->cleanString((string) ($arguments['ifm_scope_details'] ?? ''), 1500);
        $location = $this->cleanString((string) ($arguments['location'] ?? 'Saudi Arabia'), 120);
        $duration = $this->cleanString((string) ($arguments['contract_duration'] ?? 'as per agreed contract period'), 80);
        $manpower = $this->boundedInt($arguments['manpower_count'] ?? 0, 0, 10000, 0);
        $language = $this->enum($arguments['language'] ?? 'en', ['en', 'ar', 'bn'], 'en');

        if ($scope === '') {
            throw new \InvalidArgumentException('service_scope is required.');
        }

        $draft = [
            'subject' => 'Quotation Draft - Premium Support Facility Management Company Ltd.',
            'opening' => "Dear {$client}, Premium Support Facility Management Company Ltd. is pleased to submit this quotation draft for {$scope} in {$location}.",
            'scope' => [
                'Mobilization planning, supervision, and service delivery coordination.',
                'Qualified manpower allocation' . ($manpower > 0 ? " for approximately {$manpower} personnel" : '') . '.',
                'Turnkey IFM scope review to confirm whether this is manpower-only or all-inclusive service coverage.',
                'Pest control, actual monthly HVAC preventive maintenance, contingency services, equipment, consumables, spare parts, and remote-site logistics to be included only after responsibility and frequency are confirmed.',
                'Quality, safety, attendance, and operational reporting controls.',
                'Escalation support and client communication throughout the contract.',
            ],
            'turnkey_ifm_clarifications' => [
                'Confirm pest control scope, target areas, treatment frequency, materials, reporting, and site access.',
                'Confirm actual monthly HVAC preventive maintenance scope, asset count, visit frequency, filters/coils, emergency response, and spare-parts assumptions.',
                'Confirm contingency callouts, replacement manpower, overtime, standby, escalation path, and SLA expectations.',
                'Confirm equipment, tools, consumables, chemicals, PPE, uniforms, spare parts, and storage responsibility.',
                'Confirm all-inclusive remote-site logistics, including mobilization, transport, accommodation, meals, permits, access, welfare, standby coverage, and demobilization.',
            ],
            'commercial_terms' => [
                "Contract duration: {$duration}.",
                'Pricing to be finalized after site requirements, manpower categories, working hours, accommodation, transportation, consumables, equipment, technical PPM, contingency coverage, and compliance obligations are confirmed.',
                'VAT, government fees, special equipment, and third-party certifications to be handled as per final agreement.',
            ],
            'client_scope_note' => $ifmScopeDetails !== '' ? $ifmScopeDetails : 'No separate IFM inclusion/exclusion note was provided by the user. Request this before final pricing.',
            'closing' => 'PSFM remains committed to integrity, professionalism, safety, quality, reliability, and long-term partnership.',
            'language_requested' => $language,
        ];

        return [
            'summary' => 'Quotation draft generated for PSFM business development use. No record was saved.',
            'data' => $draft,
        ];
    }

    private function hrCandidateFiltering(array $arguments): array
    {
        if (!Schema::hasTable('apply_jobs')) {
            return ['summary' => 'No candidate application table is available.', 'data' => []];
        }

        $limit = $this->boundedInt($arguments['limit'] ?? 10, 1, 25, 10);
        $careerSlug = Str::slug($this->cleanString((string) ($arguments['career_slug'] ?? ''), 120));
        $city = $this->cleanString((string) ($arguments['city'] ?? ''), 80);
        $status = $this->cleanString((string) ($arguments['status'] ?? ''), 40);
        $skills = array_filter(array_map(fn ($skill) => $this->cleanString((string) $skill, 60), (array) ($arguments['skills_any'] ?? [])));
        $minExperience = $this->boundedInt($arguments['min_experience_years'] ?? 0, 0, 50, 0);

        $query = ApplyJob::query()->with('careerOpening')->latest();

        if ($careerSlug !== '' && Schema::hasTable('career_openings')) {
            $query->whereHas('careerOpening', fn ($query) => $query->where('slug', $careerSlug));
        }

        $query->when($city !== '' && Schema::hasColumn('apply_jobs', 'city'), fn ($query) => $query->where('city', 'like', "%{$city}%"));
        $query->when($status !== '', fn ($query) => $query->where('status', $status));
        $query->when($minExperience > 0 && Schema::hasColumn('apply_jobs', 'experience_years'), fn ($query) => $query->where('experience_years', '>=', $minExperience));

        foreach ($skills as $skill) {
            $query->where(function ($query) use ($skill) {
                $query->where('skills', 'like', "%{$skill}%")
                    ->orWhere('current_position', 'like', "%{$skill}%")
                    ->orWhere('description', 'like', "%{$skill}%");
            });
        }

        $candidates = $query->limit($limit)->get()->map(fn ($candidate) => [
            'id' => $candidate->id,
            'career' => $this->plain($candidate->careerOpening->title ?? $candidate->categories ?? ''),
            'name' => $this->plain($candidate->name),
            'email' => $this->plain($candidate->email),
            'phone' => $this->plain($candidate->phone ?? $candidate->number ?? ''),
            'city' => $this->plain($candidate->city ?? ''),
            'experience_years' => $this->plain($candidate->experience_years ?? ''),
            'current_position' => $this->plain($candidate->current_position ?? ''),
            'skills' => Str::limit($this->plain($candidate->skills ?? ''), 350),
            'status' => $this->plain($candidate->status),
            'created_at' => optional($candidate->created_at)->toDateTimeString(),
        ])->values()->all();

        return [
            'summary' => 'Candidate applications filtered in read-only mode.',
            'data' => $candidates,
        ];
    }

    private function operationsScheduleReading(array $arguments): array
    {
        if (!Schema::hasTable('service_bookings')) {
            return ['summary' => 'No service booking table is available for operations schedule reading.', 'data' => []];
        }

        $limit = $this->boundedInt($arguments['limit'] ?? 10, 1, 25, 10);
        $serviceName = $this->cleanString((string) ($arguments['service_name'] ?? ''), 120);
        $status = $this->cleanString((string) ($arguments['status'] ?? ''), 40);

        $query = ServiceBooking::query()->latest();
        $query->when($serviceName !== '', fn ($query) => $query->where('service_name', 'like', "%{$serviceName}%"));
        $query->when($status !== '', fn ($query) => $query->where('status', $status));

        return [
            'summary' => 'Operations demand signals retrieved from service booking records. No schedule was modified.',
            'data' => $query->limit($limit)->get()->map(fn ($booking) => [
                'id' => $booking->id,
                'service_name' => $this->plain($booking->service_name),
                'client_name' => $this->plain($booking->name),
                'phone' => $this->plain($booking->number),
                'location' => $this->plain($booking->address),
                'status' => $this->plain($booking->status),
                'scope_note' => Str::limit($this->plain($booking->description), 420),
                'created_at' => optional($booking->created_at)->toDateTimeString(),
            ])->values()->all(),
        ];
    }

    private function seoTaskPlanning(array $arguments): array
    {
        $service = $this->cleanString((string) ($arguments['target_service'] ?? ''), 160);
        $city = $this->cleanString((string) ($arguments['target_city'] ?? 'Saudi Arabia'), 80);
        $language = $this->enum($arguments['language'] ?? 'en', ['en', 'ar'], 'en');
        $priority = $this->enum($arguments['priority'] ?? 'content', ['technical', 'content', 'local_seo', 'conversion'], 'content');

        if ($service === '') {
            throw new \InvalidArgumentException('target_service is required.');
        }

        return [
            'summary' => 'SEO task plan prepared for PSFM lead generation.',
            'data' => [
                'target' => "{$service} - {$city}",
                'language' => $language,
                'priority' => $priority,
                'tasks' => [
                    'Map one primary keyword, two secondary keywords, and three buyer-intent questions.',
                    'Create or improve the landing page with PSFM proof points, service scope, compliance, and quotation CTA.',
                    'Add internal links from homepage, services, industries, and relevant blog content.',
                    'Prepare local SEO copy for Google Business Profile posts and service-area relevance.',
                    'Track impressions, calls, WhatsApp clicks, form submissions, and quotation requests weekly.',
                ],
            ],
        ];
    }

    private function backlinkOutreachPlanning(array $arguments): array
    {
        $industry = $this->cleanString((string) ($arguments['industry'] ?? ''), 120);
        $city = $this->cleanString((string) ($arguments['target_city'] ?? 'Saudi Arabia'), 80);
        $language = $this->enum($arguments['language'] ?? 'en', ['en', 'ar'], 'en');
        $monthlyTarget = $this->boundedInt($arguments['monthly_target'] ?? 10, 1, 50, 10);

        if ($industry === '') {
            throw new \InvalidArgumentException('industry is required.');
        }

        return [
            'summary' => 'Backlink outreach plan prepared with conservative authority-building practices.',
            'data' => [
                'target_market' => "{$industry} - {$city}",
                'language' => $language,
                'monthly_target' => $monthlyTarget,
                'approved_channels' => [
                    'Supplier and partner profile pages',
                    'Saudi business directories with manual review',
                    'Facility management association listings',
                    'Guest expert articles for property, hospitality, industrial, and HR publications',
                    'Case-study mentions from non-confidential client or project stories',
                ],
                'quality_rules' => [
                    'Avoid paid link farms, irrelevant guest posts, automated directory blasts, and private blog networks.',
                    'Use branded anchor text, service-category anchors, and natural citation wording.',
                    'Keep outreach records with contact owner, status, URL, domain quality notes, and follow-up date.',
                ],
            ],
        ];
    }

    private function guard(Request $request): ?JsonResponse
    {
        if (!config('psfm_mcp.enabled')) {
            return response()->json(['error' => 'PSFM MCP is disabled.'], 503);
        }

        if ($this->allowsPublicNoAuth($request)) {
            return null;
        }

        $expected = (string) config('psfm_mcp.bearer_token');

        if ($expected === '') {
            return response()->json(['error' => 'PSFM MCP bearer token is not configured.'], 503);
        }

        $provided = (string) $request->bearerToken();

        if ($provided === '' || !hash_equals($expected, $provided)) {
            return response()
                ->json(['error' => 'Unauthorized MCP request.'], 401)
                ->withHeaders([
                    'WWW-Authenticate' => 'Bearer resource_metadata="' . $this->origin() . '/.well-known/oauth-protected-resource", scope="psfm.mcp.read"',
                ]);
        }

        return null;
    }

    private function allowsPublicNoAuth(Request $request): bool
    {
        if (!config('psfm_mcp.allow_public_no_auth')) {
            return false;
        }

        return (string) $request->bearerToken() === '';
    }

    private function rateLimit(Request $request): ?JsonResponse
    {
        $limit = max(1, (int) config('psfm_mcp.rate_limit_per_minute', 60));
        $fingerprint = hash('sha256', (string) $request->bearerToken() . '|' . (string) $request->ip());
        $key = 'psfm_mcp_rate:' . $fingerprint . ':' . now()->format('YmdHi');
        $count = Cache::increment($key);

        if ($count === 1) {
            Cache::put($key, 1, now()->addMinute());
        }

        if ($count > $limit) {
            return response()->json(['error' => 'Rate limit exceeded.'], 429);
        }

        return null;
    }

    private function approvedUrl(string $url): ?string
    {
        $url = $this->cleanString($url, 255);

        if ($url === '') {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);

        if (!in_array($host, ['premium-sa.com', 'www.premium-sa.com', 'mcp.premium-sa.com'], true)) {
            throw new \InvalidArgumentException('Only premium-sa.com URLs are accepted.');
        }

        return $url;
    }

    private function cleanString(string $value, int $maxLength): string
    {
        return Str::limit(trim(preg_replace('/[^\P{C}\t\r\n]+/u', '', $value) ?? ''), $maxLength, '');
    }

    private function plain(mixed $value): string
    {
        return trim(strip_tags((string) $value));
    }

    private function enum(mixed $value, array $allowed, string $default): string
    {
        $value = (string) $value;

        return in_array($value, $allowed, true) ? $value : $default;
    }

    private function boundedInt(mixed $value, int $min, int $max, int $default): int
    {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        if ($value === false) {
            return $default;
        }

        return min($max, max($min, (int) $value));
    }

    private function emitSse(string $event, string $data): void
    {
        echo "event: {$event}\n";

        foreach (explode("\n", $data) as $line) {
            echo 'data: ' . $line . "\n";
        }

        echo "\n";
        @ob_flush();
        flush();
    }

    private function sessionKey(string $sessionId): string
    {
        return 'psfm_mcp_session:' . $sessionId;
    }

    private function queueKey(string $sessionId): string
    {
        return 'psfm_mcp_queue:' . $sessionId;
    }

    private function origin(): string
    {
        return rtrim((string) config('psfm_mcp.public_origin', 'https://mcp.premium-sa.com'), '/');
    }

    private function logRequest(Request $request, string $action, array $context = []): void
    {
        Log::info('PSFM MCP request', array_filter([
            'action' => $action,
            'ip_hash' => hash('sha256', (string) $request->ip()),
            'user_agent' => Str::limit((string) $request->userAgent(), 180, ''),
            'session_id' => $context['session_id'] ?? null,
            'tool' => $context['tool'] ?? null,
            'items' => $context['items'] ?? null,
            'notification' => $context['notification'] ?? null,
        ], fn ($value) => $value !== null && $value !== ''));
    }
}
