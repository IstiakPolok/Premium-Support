<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CopyrightMonitorResult;
use App\Services\CopyrightMonitorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class CopyrightMonitorController extends Controller
{
    public function index(Request $request)
    {
        $filter = (string) $request->query('filter', 'all');
        $query = CopyrightMonitorResult::query();

        match ($filter) {
            'new' => $query->where('status', 'new'),
            'high_risk' => $query->where('similarity_score', '>=', 75)->whereIn('risk_level', ['high_similarity', 'likely_copy']),
            'likely_copy' => $query->where('risk_level', 'likely_copy'),
            'reviewed' => $query->where('status', 'reviewed'),
            'ignored' => $query->where('status', 'ignored'),
            default => null,
        };

        $results = $query->latest()->paginate(25)->withQueryString();
        $summary = [
            'total' => CopyrightMonitorResult::count(),
            'new' => CopyrightMonitorResult::where('status', 'new')->count(),
            'high_risk' => CopyrightMonitorResult::where('similarity_score', '>=', 75)->whereIn('risk_level', ['high_similarity', 'likely_copy'])->count(),
            'action_needed' => CopyrightMonitorResult::where('status', 'action_needed')->count(),
        ];
        $configuration = $this->configurationStatus();

        if ($request->wantsJson()) {
            return response()->json(compact('results', 'summary', 'configuration'));
        }

        return view('backend.copyright-monitor.index', compact('results', 'summary', 'filter', 'configuration'));
    }

    public function run(Request $request, CopyrightMonitorService $monitor)
    {
        $rateKey = 'copyright-monitor:run:' . optional($request->user('admin'))->id . ':' . $request->ip();
        $attempts = (int) config('copyright_monitor.manual_scan_attempts', 3);

        if (RateLimiter::tooManyAttempts($rateKey, $attempts)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $message = "Manual scan rate limit reached. Try again in {$seconds} seconds.";

            return $request->wantsJson()
                ? response()->json(['message' => $message], 429)
                : redirect()->route('backend_Copyright_Monitor_Index')->with('warning_message', $message);
        }

        RateLimiter::hit($rateKey, (int) config('copyright_monitor.manual_scan_decay_seconds', 3600));

        $validated = $request->validate([
            'target_url' => ['nullable', 'url'],
            'source_url' => ['nullable', 'url'],
        ]);

        $scan = $monitor->run($validated['target_url'] ?? null, $validated['source_url'] ?? null);
        $message = 'Copyright monitor scan completed. ' . count($scan['created']) . ' result(s) saved.';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message, 'scan' => $scan]);
        }

        return redirect()
            ->route('backend_Copyright_Monitor_Index')
            ->with(empty($scan['errors']) ? 'success_message' : 'warning_message', $message . (empty($scan['errors']) ? '' : ' Some URLs could not be checked.'));
    }

    public function store(Request $request, CopyrightMonitorService $monitor)
    {
        $validated = $request->validate([
            'targetUrl' => ['required_without:target_url', 'nullable', 'url'],
            'target_url' => ['required_without:targetUrl', 'nullable', 'url'],
            'sourceUrl' => ['required_without:source_url', 'nullable', 'url'],
            'source_url' => ['required_without:sourceUrl', 'nullable', 'url'],
            'similarityScore' => ['nullable', 'integer', 'min:0', 'max:100'],
            'similarity_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'riskLevel' => ['nullable', Rule::in(CopyrightMonitorResult::RISK_LEVELS)],
            'risk_level' => ['nullable', Rule::in(CopyrightMonitorResult::RISK_LEVELS)],
            'matchedContent' => ['nullable', 'array'],
            'matched_content' => ['nullable', 'array'],
            'matchedHeadings' => ['nullable', 'array'],
            'matched_headings' => ['nullable', 'array'],
            'matchedLayoutNotes' => ['nullable', 'string'],
            'matched_layout_notes' => ['nullable', 'string'],
            'recommendedAction' => ['nullable', 'string'],
            'recommended_action' => ['nullable', 'string'],
            'status' => ['nullable', Rule::in(CopyrightMonitorResult::STATUSES)],
        ]);

        $result = $monitor->createManualResult($validated);

        return response()->json(['message' => 'Copyright monitor result saved.', 'result' => $result], 201);
    }

    public function updateStatus(Request $request, CopyrightMonitorResult $result)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(CopyrightMonitorResult::STATUSES)],
        ]);

        $result->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Status updated.', 'result' => $result->fresh()]);
        }

        return redirect()
            ->route('backend_Copyright_Monitor_Index', $request->only('filter'))
            ->with('success_message', 'Copyright monitor status updated.');
    }

    private function configurationStatus(): array
    {
        $provider = strtolower((string) config('copyright_monitor.search_provider', 'disabled'));
        $searchKeyConfigured = $provider !== 'disabled'
            && filled((string) (config("copyright_monitor.search_keys.{$provider}") ?: config('copyright_monitor.search_api_key')));
        $sourceUrls = collect(config('copyright_monitor.source_urls', []))
            ->push(config('copyright_monitor.source_url'))
            ->map(fn ($url) => rtrim((string) $url, '/'))
            ->filter()
            ->unique()
            ->values()
            ->all();
        $adminEmail = (string) config('copyright_monitor.admin_email');

        return [
            'openai_configured' => filled((string) config('psfm_ai.api_key')),
            'search_provider' => $provider,
            'search_configured' => $searchKeyConfigured,
            'google_cse_configured' => $provider !== 'google' || filled((string) config('copyright_monitor.google_cse_id')),
            'source_urls' => $sourceUrls,
            'source_paths' => config('copyright_monitor.source_paths', ['/']),
            'admin_email' => $adminEmail,
            'admin_email_configured' => filter_var($adminEmail, FILTER_VALIDATE_EMAIL) !== false,
        ];
    }
}
