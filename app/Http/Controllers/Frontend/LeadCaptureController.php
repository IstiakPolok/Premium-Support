<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Lead;
use App\Http\Controllers\Controller;
use App\Support\LeadCaptureService;
use App\Support\LeadSecurityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LeadCaptureController extends Controller
{
    public function store(Request $request, LeadCaptureService $captureService, LeadSecurityService $securityService): JsonResponse
    {
        $securityService->ensureRequestAllowed($request, 'lead_capture_click');

        if ($this->rateLimited($request, 'web', 60)) {
            return response()->json(['ok' => false, 'message' => 'Too many requests.'], 429);
        }

        $payload = $this->payloadFromRequest($request);
        $event = (string) ($payload['event'] ?? $payload['source_event'] ?? $payload['form_type'] ?? '');
        $isClick = str_contains(strtolower($event), 'click');
        $recaptcha = $isClick ? null : $securityService->verifyRecaptcha($request, 'psfm_lead_capture');
        $assessment = $securityService->assess($request, $payload, null, 'lead_capture_assessment', $recaptcha);

        $payload['lead_score'] = $assessment['score'];
        $payload['security_status'] = $assessment['spam_status'];

        if ($assessment['hold']) {
            $payload['status'] = Lead::STATUS_SPAM_INVALID;
            $payload['pipeline_stage'] = Lead::STAGE_SPAM_FAKE;
        }

        $lead = $captureService->capturePayload($payload, $request, !$assessment['hold']);

        if ($lead) {
            $securityService->assess($request, $payload, $lead, 'lead_capture_assessment_linked', $recaptcha);
        }

        return response()->json([
            'ok' => (bool) $lead,
            'lead_id' => $lead?->uuid,
            'status' => $lead?->status,
        ], $lead ? 202 : 422);
    }

    public function apiIngest(Request $request, LeadCaptureService $captureService, LeadSecurityService $securityService): JsonResponse
    {
        $securityService->ensureRequestAllowed($request, 'api_lead_ingest');

        if (!$this->validIngestToken($request)) {
            return response()->json(['ok' => false, 'message' => 'Lead ingest is not authorized.'], 403);
        }

        if ($this->rateLimited($request, 'api', 120)) {
            return response()->json(['ok' => false, 'message' => 'Too many requests.'], 429);
        }

        $payload = $this->payloadFromRequest($request);
        $recaptcha = null;
        $assessment = $securityService->assess($request, $payload, null, 'api_lead_assessment', $recaptcha);

        $payload['lead_score'] = $assessment['score'];
        $payload['security_status'] = $assessment['spam_status'];

        if ($assessment['hold']) {
            $payload['status'] = Lead::STATUS_SPAM_INVALID;
            $payload['pipeline_stage'] = Lead::STAGE_SPAM_FAKE;
        }

        $lead = $captureService->capturePayload($payload, $request, !$assessment['hold']);

        if ($lead) {
            $securityService->assess($request, $payload, $lead, 'api_lead_assessment_linked', $recaptcha);
        }

        return response()->json([
            'ok' => (bool) $lead,
            'lead_id' => $lead?->uuid,
            'status' => $lead?->status,
        ], $lead ? 202 : 422);
    }

    protected function payloadFromRequest(Request $request): array
    {
        if ($request->filled('payload')) {
            $decoded = json_decode((string) $request->input('payload'), true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        $payload = $request->isJson()
            ? (array) $request->json()->all()
            : $request->except(['_token', 'payload']);

        return collect($payload)
            ->map(fn ($value) => is_string($value) ? Str::limit(trim($value), 4000, '') : $value)
            ->all();
    }

    protected function validIngestToken(Request $request): bool
    {
        $configuredToken = trim((string) config('psfm.crm.ingest_token'));

        if ($configuredToken === '') {
            return !config('psfm.crm.require_ingest_token');
        }

        $incomingToken = $request->bearerToken() ?: $request->header('X-PSFM-Lead-Token', '');

        return is_string($incomingToken) && hash_equals($configuredToken, $incomingToken);
    }

    protected function rateLimited(Request $request, string $scope, int $maxAttempts): bool
    {
        $key = 'psfm-lead-capture:' . $scope . ':' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return true;
        }

        RateLimiter::hit($key, 60);

        return false;
    }
}
