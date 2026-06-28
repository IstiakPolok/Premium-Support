<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\CareerOpening;
use App\Models\Client;
use App\Models\Country;
use App\Models\EmailNotificationFailure;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\ManagedSite;
use App\Models\PsfmComplianceDocument;
use App\Models\PsfmEmployee;
use App\Models\PsfmErpClient;
use App\Models\PsfmVendor;
use App\Models\Project;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\SeoAutomationSetting;
use App\Models\SeoTopicQueue;
use App\Models\Team;
use App\Models\User;
use App\Models\Visitor;
use App\Models\WebsiteView;
use App\Support\AdminDashboardSnapshot;
use App\Support\EmailHealth;
use App\Support\LeadFollowUp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class DashboardController extends Controller
{

    public function backend_Home_Index(Request $request)
    {
        # data table count data
        $adminCount = Admin::count();
        $countryCount = Country::count();
        $userCount = User::count();
        $visitorCount = Visitor::count();
        $websiteViews = WebsiteView::value('view') ?? 0;
        $recentEmailFailures = EmailNotificationFailure::whereNull('resolved_at')
            ->latest('created_at')
            ->take(5)
            ->get();
        $emailFailureCount = EmailNotificationFailure::whereNull('resolved_at')->count();
        $emailHealth = EmailHealth::summary();
        $followUpCounts = LeadFollowUp::counts();
        $followUpTotal = array_sum($followUpCounts);
        $leadStats = LeadFollowUp::dashboardStats();
        $activeCareerOpenings = CareerOpening::where('status', 1)->count();
        $dashboardCards = $this->dashboardCards();
        $visitorChart = $this->visitorChart();
        $adminSnapshot = AdminDashboardSnapshot::make();
        $executiveReporting = $this->executiveReporting($leadStats, $emailFailureCount, $activeCareerOpenings);
        $multiSiteExecutive = $this->multiSiteExecutive();
        $smartConnectorRoadmap = $this->smartConnectorRoadmap();
        $aiOperationsKpis = $this->aiOperationsKpis($followUpTotal, $emailFailureCount, $multiSiteExecutive);
        $qaHealth = $this->qaHealth();
        $erpMetrics = $this->erpMetrics();

        return view('backend.dashboard.index', compact(
            'adminCount',
            'countryCount',
            'userCount',
            'visitorCount',
            'websiteViews',
            'recentEmailFailures',
            'emailFailureCount',
            'emailHealth',
            'followUpCounts',
            'followUpTotal',
            'leadStats',
            'activeCareerOpenings',
            'dashboardCards',
            'visitorChart',
            'adminSnapshot',
            'executiveReporting',
            'multiSiteExecutive',
            'smartConnectorRoadmap',
            'aiOperationsKpis',
            'qaHealth',
            'erpMetrics',
        ));
    }

    protected function erpMetrics(): array
    {
        $documentWindow = now(config('app.timezone', 'Asia/Riyadh'))->addDays(30);
        $monthStart = Carbon::now(config('app.timezone', 'Asia/Riyadh'))->startOfMonth();
        $monthEnd = Carbon::now(config('app.timezone', 'Asia/Riyadh'))->endOfMonth();

        return [
            'total_employees' => Schema::hasTable('psfm_employees') ? PsfmEmployee::count() : 0,
            'active_employees' => Schema::hasTable('psfm_employees') ? PsfmEmployee::where('status', 'active')->count() : 0,
            'total_vendors' => Schema::hasTable('psfm_vendors') ? PsfmVendor::count() : 0,
            'approved_vendors' => Schema::hasTable('psfm_vendors') ? PsfmVendor::where('verification_status', 'approved')->count() : 0,
            'active_projects' => Schema::hasTable('projects') ? Project::where('status', 1)->count() : 0,
            'monthly_revenue' => Schema::hasTable('psfm_erp_clients')
                ? (float) PsfmErpClient::where('contract_status', 'active')
                    ->where(function ($query) use ($monthEnd) {
                        $query->whereNull('contract_start_date')->orWhereDate('contract_start_date', '<=', $monthEnd);
                    })
                    ->where(function ($query) use ($monthStart) {
                        $query->whereNull('contract_end_date')->orWhereDate('contract_end_date', '>=', $monthStart);
                    })
                    ->sum('contract_value')
                : 0,
            'open_requests' => Schema::hasTable('psfm_erp_clients')
                ? (int) PsfmErpClient::sum('open_service_requests') + (int) PsfmErpClient::sum('open_work_orders')
                : 0,
            'expiring_documents' => Schema::hasTable('psfm_compliance_documents')
                ? PsfmComplianceDocument::whereNotNull('expiry_date')
                    ->whereDate('expiry_date', '<=', $documentWindow)
                    ->whereIn('status', ['valid', 'renewal_due', 'pending'])
                    ->count()
                : 0,
        ];
    }

    protected function dashboardCards(): array
    {
        return [
            $this->statusCard('Services', 'fa-gears', Service::class),
            $this->statusCard('Service Booking', 'fa-calendar-check', ServiceBooking::class),
            $this->statusCard('Teams', 'fa-user-plus', Team::class),
            $this->statusCard('Clients', 'fa-handshake', Client::class),
            $this->statusCard('Faqs', 'fa-question-circle', Faq::class),
            $this->statusCard('Review', 'fa-star', Review::class),
            $this->statusCard('Banner', 'fa-clone', Banner::class),
            $this->statusCard('Blogs', 'fa-blog', Blog::class),
            $this->statusCard('Country', 'fa-flag', Country::class),
            $this->statusCard('Users', 'fa-users', User::class),
            $this->statusCard('Visitors', 'fa-street-view', Visitor::class),
        ];
    }

    protected function statusCard(string $label, string $icon, string $model): array
    {
        $statusCounts = $model::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return [
            'label' => $label,
            'icon' => $icon,
            'total' => $model::count(),
            'active' => (int) ($statusCounts[1] ?? 0),
            'pending' => (int) ($statusCounts[2] ?? 0),
            'draft' => (int) ($statusCounts[0] ?? 0),
        ];
    }

    protected function visitorChart(): array
    {
        $timezone = config('app.timezone', 'Asia/Riyadh');
        $today = Carbon::now($timezone)->startOfDay();
        $hourlyVisitors = [];

        for ($hour = 0; $hour < 24; $hour++) {
            $start = $today->copy()->addHours($hour);
            $end = $start->copy()->addHour();
            $hourlyVisitors[$hour] = Visitor::whereBetween('created_at', [$start, $end])->count();
        }

        return [
            'timezone' => $timezone,
            'labels' => [
                '12AM', '1AM', '2AM', '3AM', '4AM', '5AM', '6AM', '7AM', '8AM', '9AM', '10AM', '11AM',
                '12PM', '1PM', '2PM', '3PM', '4PM', '5PM', '6PM', '7PM', '8PM', '9PM', '10PM', '11PM',
            ],
            'data' => array_values($hourlyVisitors),
            'today_total' => array_sum($hourlyVisitors),
        ];
    }

    protected function executiveReporting(array $leadStats, int $emailFailureCount, int $activeCareerOpenings): array
    {
        return [
            [
                'label' => 'Sales Pipeline',
                'value' => (int) ($leadStats['hot_leads'] ?? 0),
                'detail' => 'High-opportunity leads needing sales attention.',
                'tone' => 'danger',
                'route' => route('backend_Leads_Index', ['quick' => 'hot_leads']),
            ],
            [
                'label' => 'Follow-up SLA',
                'value' => (int) ($leadStats['needs_follow_up'] ?? 0),
                'detail' => 'Open leads with due or overdue follow-up.',
                'tone' => 'warning',
                'route' => route('backend_Leads_Index', ['quick' => 'needs_follow_up']),
            ],
            [
                'label' => 'Email Reliability',
                'value' => $emailFailureCount,
                'detail' => 'Unresolved notification failures affecting admin visibility.',
                'tone' => $emailFailureCount > 0 ? 'danger' : 'success',
                'route' => route('backend_Email_Failures_Index'),
            ],
            [
                'label' => 'HR Readiness',
                'value' => $activeCareerOpenings,
                'detail' => 'Published career openings available for manpower pipeline.',
                'tone' => $activeCareerOpenings > 0 ? 'success' : 'warning',
                'route' => route('backend_Career_Index'),
            ],
        ];
    }

    protected function multiSiteExecutive(): array
    {
        if (!Schema::hasTable('managed_sites')) {
            return [
                'total_sites' => 0,
                'healthy_sites' => 0,
                'review_sites' => 0,
                'leads_today' => 0,
                'sites' => [],
            ];
        }

        $sites = ManagedSite::with('latestCheck')
            ->orderBy('sort_order')
            ->orderBy('label')
            ->get();

        $domains = $sites->pluck('domain')->flatMap(fn ($domain) => $this->domainVariants($domain))->unique()->values();
        $leadTotals = Schema::hasTable('leads')
            ? Lead::whereIn('domain_source', $domains)->whereDate('created_at', today())->count()
            : 0;

        $siteRows = $sites->map(function (ManagedSite $site) {
            $check = $site->latestCheck;
            $healthy = $check && $check->homepage_ok && $check->robots_ok && $check->sitemap_ok;

            return [
                'label' => $site->label,
                'domain' => $site->domain,
                'status' => $healthy ? 'Healthy' : ($check ? 'Review' : 'Not checked'),
                'tone' => $healthy ? 'success' : ($check ? 'warning' : 'secondary'),
                'ga4' => $site->ga4_id ?: 'Not set',
                'gtm' => $site->gtm_id ?: 'Disabled / staged',
                'last_checked' => $check?->checked_at?->diffForHumans() ?? 'Waiting',
            ];
        })->values();

        return [
            'total_sites' => $sites->count(),
            'healthy_sites' => $siteRows->where('status', 'Healthy')->count(),
            'review_sites' => $siteRows->where('status', '!=', 'Healthy')->count(),
            'leads_today' => $leadTotals,
            'sites' => $siteRows->all(),
        ];
    }

    protected function smartConnectorRoadmap(): array
    {
        return [
            [
                'title' => 'Data Visualization Dashboard',
                'value' => 'Leads, SEO, sites, response SLA',
                'next_step' => 'Add charts for domain, city, service, score, and follow-up speed.',
                'guardrail' => 'Use aggregate metrics and protect private contact details.',
            ],
            [
                'title' => 'Sales Intelligence Connectors',
                'value' => 'Apollo, Demandbase, Actively, Close',
                'next_step' => 'Prepare reviewed account lists and pipeline mapping for later approval.',
                'guardrail' => 'No bulk outreach or sync until field mapping is approved.',
            ],
            [
                'title' => 'Operations Backlog',
                'value' => 'Notion, Linear, GitHub',
                'next_step' => 'Track admin, SEO, CRM, and site-health improvements with owner and due date.',
                'guardrail' => 'Task notes must not change production content automatically.',
            ],
            [
                'title' => 'Hosting and Domain Governance',
                'value' => 'Vercel, Network Solutions',
                'next_step' => 'Use only for approved preview/domain governance work.',
                'guardrail' => 'No DNS, hosting, or deployment target changes from dashboard guidance.',
            ],
        ];
    }

    protected function aiOperationsKpis(int $followUpTotal, int $emailFailureCount, array $multiSiteExecutive): array
    {
        $draftSeoCount = Schema::hasTable('blogs')
            ? Blog::where('is_generated_draft', true)->where('status', 0)->count()
            : 0;
        $queuedTopicCount = Schema::hasTable('seo_topic_queues')
            ? SeoTopicQueue::where('status', 'queued')->whereNull('generated_blog_id')->count()
            : 0;
        $settings = Schema::hasTable('seo_automation_settings') ? SeoAutomationSetting::current() : null;
        $multiSiteReviewCount = (int) ($multiSiteExecutive['review_sites'] ?? 0);
        $connectorReadyCount = 3;
        $actionQueueCount = 0;

        foreach ([$followUpTotal, $draftSeoCount + $queuedTopicCount, $emailFailureCount, $multiSiteReviewCount] as $signal) {
            if ($signal > 0) {
                $actionQueueCount++;
            }
        }

        $readinessScore = 100;
        $readinessScore -= min(25, $followUpTotal * 4);
        $readinessScore -= min(20, $emailFailureCount * 6);
        $readinessScore -= min(16, $draftSeoCount * 2);
        $readinessScore -= min(12, $multiSiteReviewCount * 4);
        $readinessScore -= $settings?->auto_publish_enabled ? 15 : 0;
        $readinessScore = max(0, min(100, $readinessScore));

        return [
            [
                'label' => 'AI Readiness',
                'value' => $readinessScore . '%',
                'detail' => $settings?->auto_publish_enabled ? 'Review auto-publish risk before scaling.' : 'Review-first AI workflow is active.',
                'tone' => $readinessScore >= 80 ? 'success' : ($readinessScore >= 60 ? 'warning' : 'danger'),
                'route' => route('backend_Automation_Center_Index'),
            ],
            [
                'label' => 'Action Queue',
                'value' => $actionQueueCount,
                'detail' => 'Management review signals across CRM, SEO, email, and sites.',
                'tone' => $actionQueueCount > 2 ? 'danger' : ($actionQueueCount > 0 ? 'warning' : 'success'),
                'route' => route('backend_Automation_Center_Index'),
            ],
            [
                'label' => 'SEO Drafts',
                'value' => $draftSeoCount,
                'detail' => $queuedTopicCount . ' queued topic(s) waiting for controlled generation.',
                'tone' => $draftSeoCount > 10 ? 'warning' : 'primary',
                'route' => route('backend_Seo_Automation_Index'),
            ],
            [
                'label' => 'Lead Follow-ups',
                'value' => $followUpTotal,
                'detail' => 'Pending client, booking, or application follow-up items.',
                'tone' => $followUpTotal > 0 ? 'danger' : 'success',
                'route' => route('backend_Leads_Index'),
            ],
            [
                'label' => 'Email Risk',
                'value' => $emailFailureCount,
                'detail' => 'Unresolved delivery failures affecting response reliability.',
                'tone' => $emailFailureCount > 0 ? 'danger' : 'success',
                'route' => route('backend_Email_Failures_Index'),
            ],
            [
                'label' => 'Multi-Site Health',
                'value' => (int) ($multiSiteExecutive['healthy_sites'] ?? 0) . '/' . (int) ($multiSiteExecutive['total_sites'] ?? 0),
                'detail' => $multiSiteReviewCount > 0 ? $multiSiteReviewCount . ' site(s) need review.' : 'All monitored sites are currently healthy.',
                'tone' => $multiSiteReviewCount > 0 ? 'warning' : 'success',
                'route' => route('backend_Multi_Site_Index'),
            ],
            [
                'label' => 'Connector Readiness',
                'value' => $connectorReadyCount . ' ready',
                'detail' => 'Prospecting, task tracking, and AI support can be planned after approval.',
                'tone' => 'info',
                'route' => route('backend_Automation_Center_Index') . '#smart-connectors',
            ],
        ];
    }

    protected function qaHealth(): array
    {
        $buttonRouteIssues = $this->backendBladeRouteIssueCount();
        $seoDuplicateIssues = $this->seoDuplicateSlugIssueCount();
        $crmWorkflowIssues = $this->crmWorkflowIssueCount();

        $cards = [
            [
                'label' => 'Button Route Scan',
                'value' => $buttonRouteIssues === 0 ? 'Pass' : $buttonRouteIssues . ' issue(s)',
                'detail' => $buttonRouteIssues === 0
                    ? 'Backend admin buttons, links, and forms resolve to registered routes.'
                    : 'Review missing backend route references before the next release.',
                'tone' => $buttonRouteIssues === 0 ? 'success' : 'danger',
                'route' => route('backend_Home_Index'),
            ],
            [
                'label' => 'SEO Duplicate Check',
                'value' => $seoDuplicateIssues === 0 ? 'Protected' : $seoDuplicateIssues . ' duplicate(s)',
                'detail' => $seoDuplicateIssues === 0
                    ? 'Queued SEO topics are protected from duplicate live blog slugs.'
                    : 'Queued SEO topics include slugs already used by blogs.',
                'tone' => $seoDuplicateIssues === 0 ? 'success' : 'warning',
                'route' => route('backend_Seo_Automation_Index'),
            ],
            [
                'label' => 'CRM Workflow Status',
                'value' => $crmWorkflowIssues === 0 ? 'Ready' : $crmWorkflowIssues . ' issue(s)',
                'detail' => $crmWorkflowIssues === 0
                    ? 'Lead review, AI draft, quarantine, duplicate, restore, and export routes are available.'
                    : 'One or more CRM workflow routes need review.',
                'tone' => $crmWorkflowIssues === 0 ? 'success' : 'danger',
                'route' => route('backend_Leads_Index'),
            ],
        ];

        $issueCount = $buttonRouteIssues + $seoDuplicateIssues + $crmWorkflowIssues;

        return [
            'score' => max(0, 100 - min(60, $issueCount * 20)),
            'status' => $issueCount === 0 ? 'Management Ready' : 'Review Required',
            'tone' => $issueCount === 0 ? 'success' : 'warning',
            'checked_at' => now(config('app.timezone', 'Asia/Riyadh'))->format('d M Y H:i'),
            'cards' => $cards,
        ];
    }

    protected function backendBladeRouteIssueCount(): int
    {
        $viewRoot = resource_path('views/backend');

        if (!is_dir($viewRoot)) {
            return 1;
        }

        $missing = [];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewRoot));

        foreach ($files as $file) {
            if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $content = (string) file_get_contents($file->getPathname());
            preg_match_all("/(?<!->)route\\('([^']+)'/", $content, $matches);

            foreach ($matches[1] ?? [] as $routeName) {
                if (!Route::has($routeName)) {
                    $missing[] = $routeName;
                }
            }
        }

        return count(array_unique($missing));
    }

    protected function seoDuplicateSlugIssueCount(): int
    {
        if (!Schema::hasTable('seo_topic_queues') || !Schema::hasTable('blogs')) {
            return 1;
        }

        $blogSlugs = Blog::query()
            ->whereNotNull('slug')
            ->pluck('slug')
            ->map(fn ($slug) => strtolower((string) $slug))
            ->filter()
            ->unique()
            ->values();

        if ($blogSlugs->isEmpty()) {
            return 0;
        }

        return SeoTopicQueue::query()
            ->where('status', 'queued')
            ->whereNull('generated_blog_id')
            ->whereNotNull('slug')
            ->get(['slug'])
            ->filter(fn (SeoTopicQueue $topic) => $blogSlugs->contains(strtolower((string) $topic->slug)))
            ->count();
    }

    protected function crmWorkflowIssueCount(): int
    {
        $routes = [
            'backend_Leads_Index',
            'backend_Leads_View',
            'backend_Leads_Action',
            'backend_Leads_Update',
            'backend_Leads_Store_Note',
            'backend_Leads_Export',
            'backend_Leads_Force_Delete',
        ];

        return collect($routes)->reject(fn (string $route) => Route::has($route))->count();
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
