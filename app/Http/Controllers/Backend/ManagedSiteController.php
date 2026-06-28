<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\ManagedSite;
use App\Support\ManagedSiteHealthChecker;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManagedSiteController extends Controller
{
    public function index()
    {
        $sites = ManagedSite::with('latestCheck')
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();

        $leadCounts = $this->leadCounts($sites);
        $monitoringSummary = $this->monitoringSummary($sites, $leadCounts);
        $measurementGovernance = $this->measurementGovernance($sites);
        $recommendedActions = $this->recommendedActions($sites, $leadCounts);

        return view('backend.managed-sites.index', compact(
            'sites',
            'leadCounts',
            'monitoringSummary',
            'measurementGovernance',
            'recommendedActions',
        ));
    }

    public function show(ManagedSite $site)
    {
        $site->load(['latestCheck', 'checks' => fn ($query) => $query->take(10)]);
        $leadCounts = $this->leadCounts(collect([$site]))[$site->domain] ?? ['total' => 0, 'today' => 0];

        return view('backend.managed-sites.show', compact('site', 'leadCounts'));
    }

    public function update(Request $request, ManagedSite $site)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:160'],
            'site_type' => ['required', 'string', 'max:160'],
            'canonical_url' => ['required', 'url', 'max:255'],
            'sitemap_url' => ['nullable', 'url', 'max:255'],
            'robots_url' => ['nullable', 'url', 'max:255'],
            'ga4_id' => ['nullable', 'string', 'max:40'],
            'gtm_id' => ['nullable', 'string', 'max:40'],
            'search_console_note' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['active', 'paused', 'review'])],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $site->update($validated);

        return redirect()
            ->route('backend_Multi_Site_Show', $site)
            ->with('success_message', 'Managed site metadata updated.');
    }

    public function check(ManagedSite $site, ManagedSiteHealthChecker $checker)
    {
        $checker->check($site);

        return redirect()
            ->route('backend_Multi_Site_Show', $site)
            ->with('success_message', 'Site health check completed.');
    }

    protected function leadCounts($sites): array
    {
        $domains = $sites->pluck('domain')->all();
        $variants = collect($domains)->flatMap(fn ($domain) => $this->domainVariants($domain))->unique()->values();

        $totals = Lead::query()
            ->whereIn('domain_source', $variants)
            ->selectRaw('domain_source, COUNT(*) as aggregate')
            ->groupBy('domain_source')
            ->pluck('aggregate', 'domain_source');

        $today = Lead::query()
            ->whereIn('domain_source', $variants)
            ->whereDate('created_at', today())
            ->selectRaw('domain_source, COUNT(*) as aggregate')
            ->groupBy('domain_source')
            ->pluck('aggregate', 'domain_source');

        return collect($domains)->mapWithKeys(function ($domain) use ($totals, $today) {
            $variants = $this->domainVariants($domain);

            return [$domain => [
                'total' => collect($variants)->sum(fn ($variant) => (int) ($totals[$variant] ?? 0)),
                'today' => collect($variants)->sum(fn ($variant) => (int) ($today[$variant] ?? 0)),
            ]];
        })->all();
    }

    protected function monitoringSummary($sites, array $leadCounts): array
    {
        $healthy = $sites->filter(function (ManagedSite $site) {
            $check = $site->latestCheck;

            return $check && $check->homepage_ok && $check->robots_ok && $check->sitemap_ok;
        })->count();

        return [
            'total_sites' => $sites->count(),
            'healthy_sites' => $healthy,
            'review_sites' => max(0, $sites->count() - $healthy),
            'leads_today' => collect($leadCounts)->sum('today'),
            'total_leads' => collect($leadCounts)->sum('total'),
        ];
    }

    protected function measurementGovernance($sites): array
    {
        return $sites->map(function (ManagedSite $site) {
            $check = $site->latestCheck;
            $gaExpected = $site->ga4_id ?: 'Not set';
            $gtmExpected = $site->gtm_id ?: 'Disabled / staged';
            $gaMatches = !$site->ga4_id || !$check || !$check->detected_ga4_id || $check->detected_ga4_id === $site->ga4_id;
            $gtmMatches = !$site->gtm_id || !$check || !$check->detected_gtm_id || $check->detected_gtm_id === $site->gtm_id;

            return [
                'domain' => $site->domain,
                'label' => $site->label,
                'ga_expected' => $gaExpected,
                'ga_detected' => $check?->detected_ga4_id ?: 'Not detected',
                'gtm_expected' => $gtmExpected,
                'gtm_detected' => $check?->detected_gtm_id ?: 'Not detected',
                'status' => $gaMatches && $gtmMatches ? 'Aligned' : 'Review',
                'tone' => $gaMatches && $gtmMatches ? 'success' : 'warning',
            ];
        })->values()->all();
    }

    protected function recommendedActions($sites, array $leadCounts): array
    {
        $reviewSites = $sites->filter(function (ManagedSite $site) {
            $check = $site->latestCheck;

            return !$check || !$check->homepage_ok || !$check->robots_ok || !$check->sitemap_ok;
        })->count();
        $leadTotal = collect($leadCounts)->sum('total');

        return [
            [
                'title' => 'Run Health Checks',
                'priority' => $reviewSites > 0 ? 'High' : 'Medium',
                'detail' => $reviewSites > 0
                    ? "{$reviewSites} site(s) need fresh homepage, robots, or sitemap review."
                    : 'All current site checks are healthy; keep weekly monitoring.',
            ],
            [
                'title' => 'Review Measurement Separation',
                'priority' => 'High',
                'detail' => 'Keep GA4/GTM/Search Console reporting separate for Premium, PSFM-SA, and PSFMBD.',
            ],
            [
                'title' => 'Lead Source Reporting',
                'priority' => $leadTotal > 0 ? 'Medium' : 'Low',
                'detail' => 'Use domain-source lead counts to compare corporate, on-demand, and Bangladesh enquiry quality.',
            ],
            [
                'title' => 'Deployment Governance',
                'priority' => 'Medium',
                'detail' => 'Keep each codebase separate. Premium admin monitors PSFM-SA and PSFMBD without merging deployments.',
            ],
        ];
    }

    protected function domainVariants(string $domain): array
    {
        $domain = strtolower($domain);

        return array_values(array_unique([
            $domain,
            'www.' . preg_replace('/^www\./', '', $domain),
        ]));
    }
}
