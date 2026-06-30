<div class="header">
    <!-- navbar -->
    @php
        $topBarAdmin = Illuminate\Support\Facades\Auth::guard('admin')->user();
        $topBarCan = fn (?string $permission): bool => \App\Support\AdminPermissions::can($topBarAdmin, $permission);
        $topBarLinks = [
            ['label' => 'Leads', 'route' => 'backend_Leads_Index', 'permission' => 'leads.view', 'icon' => 'fa-filter-circle-dollar'],
            ['label' => 'Agents', 'route' => 'backend_Ai_Agents_Hub_Index', 'permission' => 'ai_agents_hub.view', 'icon' => 'fa-brain'],
            ['label' => 'AI Center', 'route' => 'backend_Automation_Center_Index', 'permission' => 'automation_center.view', 'icon' => 'fa-bolt'],
            ['label' => 'SEO', 'route' => 'backend_Seo_Automation_Index', 'permission' => 'seo_automation.view', 'icon' => 'fa-magnifying-glass-chart'],
        ];
        $assistantGroups = [
            [
                'label' => 'Revenue & Lead Review',
                'items' => [
                    ['label' => 'AI Agents Hub', 'description' => 'Connect published PSFM agents and manage manual Email or WhatsApp drafting.', 'route' => 'backend_Ai_Agents_Hub_Index', 'permission' => 'ai_agents_hub.view', 'icon' => 'fa-brain'],
                    ['label' => 'AI Automation Center', 'description' => 'Review assistant roadmap, automation status, and safe next actions.', 'route' => 'backend_Automation_Center_Index', 'permission' => 'automation_center.view', 'icon' => 'fa-bolt'],
                    ['label' => 'CRM Lead Intelligence', 'description' => 'Prioritize genuine client leads, follow-ups, and conversion actions.', 'route' => 'backend_Leads_Index', 'permission' => 'leads.view', 'icon' => 'fa-filter-circle-dollar'],
                    ['label' => 'Campaign Studio', 'description' => 'Prepare review-first campaign drafts for sales and local SEO.', 'route' => 'backend_Campaign_Studio_Index', 'permission' => 'campaign_studio.view', 'icon' => 'fa-wand-magic-sparkles'],
                    ['label' => 'Contact Triage', 'description' => 'Review website enquiries, intent, risk, and reply direction.', 'route' => 'backend_Contact_Index', 'permission' => 'contacts.view', 'icon' => 'fa-address-book'],
                ],
            ],
            [
                'label' => 'SEO & Site Control',
                'items' => [
                    ['label' => 'SEO Automation', 'description' => 'Generate safe drafts, optimize English fields, and review AI SEO assets.', 'route' => 'backend_Seo_Automation_Index', 'permission' => 'seo_automation.view', 'icon' => 'fa-magnifying-glass-chart'],
                    ['label' => 'Website Health Agent', 'description' => 'Run review-first route, SEO, English, Arabic, and market-positioning checks.', 'route' => 'backend_Website_Health_Agent_Index', 'permission' => 'website_health_agent.view', 'icon' => 'fa-stethoscope'],
                    ['label' => 'PSFM QA Hub', 'description' => 'Track audit cycles, verification checks, exports, and approval-ready QA evidence.', 'route' => 'backend_Qa_Hub_Index', 'permission' => 'qa_hub.view', 'icon' => 'fa-clipboard-check'],
                    ['label' => 'Multi-Site Control', 'description' => 'Monitor Premium, PSFM-SA, and PSFMBD health, sitemap, and analytics status.', 'route' => 'backend_Multi_Site_Index', 'permission' => 'multi_site.view', 'icon' => 'fa-globe'],
                    ['label' => 'Page Sections', 'description' => 'Check CMS section readiness before public content changes.', 'route' => 'backend_Page_Sections_Index', 'permission' => 'page_sections.view', 'icon' => 'fa-layer-group'],
                    ['label' => 'Policy Pages', 'description' => 'Review privacy, payment, and terms pages before public approval or deployment.', 'route' => 'Website_PrivacyPolicy_Index', 'permission' => 'policies.view', 'icon' => 'fa-shield-halved'],
                    ['label' => 'Email Failures', 'description' => 'Review delivery risk before missed client follow-up affects sales.', 'route' => 'backend_Email_Failures_Index', 'permission' => 'email_failures.view', 'icon' => 'fa-envelope-circle-check'],
                ],
            ],
            [
                'label' => 'Operations, HR & Trust',
                'items' => [
                    ['label' => 'Service Bookings', 'description' => 'Review booking urgency, readiness, and assignment actions.', 'route' => 'backend_Service_Booking_Index', 'permission' => 'service_bookings.view', 'icon' => 'fa-calendar-check'],
                    ['label' => 'Vendor Registrations', 'description' => 'Screen supplier readiness, risk, and next review action.', 'route' => 'backend_Vendor_Registrations_Index', 'permission' => 'vendor_registrations.view', 'icon' => 'fa-truck-field'],
                    ['label' => 'Career Applications', 'description' => 'Review HR screening cues and candidate follow-up priorities.', 'route' => 'backend_Job_Apply_Index', 'permission' => 'job_applications.view', 'icon' => 'fa-file-signature'],
                    ['label' => 'Trust Assets', 'description' => 'Improve clients, projects, teams, and review proof for stronger conversion.', 'route' => 'backend_Client_Index', 'permission' => 'clients.view', 'icon' => 'fa-handshake'],
                ],
            ],
        ];
        $visibleTopBarLinks = collect($topBarLinks)
            ->filter(fn ($link) => Illuminate\Support\Facades\Route::has($link['route']) && $topBarCan($link['permission']))
            ->values();
        $visibleAssistantGroups = collect($assistantGroups)
            ->map(function ($group) use ($topBarCan) {
                $group['items'] = collect($group['items'])
                    ->filter(fn ($item) => Illuminate\Support\Facades\Route::has($item['route']) && $topBarCan($item['permission']))
                    ->values()
                    ->all();

                return $group;
            })
            ->filter(fn ($group) => count($group['items']) > 0)
            ->values();
    @endphp
    <nav class="navbar-default navbar navbar-expand-lg">
        <button id="nav-toggle" type="button" aria-label="Toggle admin navigation">
            <i class="fe fe-menu"></i>
        </button>
        <div class="admin-topbar-context ms-3 d-none d-lg-flex">
            <span class="admin-topbar-label">PSFM Operations</span>
            @foreach ($visibleTopBarLinks as $link)
                <a href="{{ route($link['route']) }}" class="admin-topbar-link">
                    <i class="fa-solid {{ $link['icon'] }}"></i>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
        <!--Navbar nav -->
        <div class="ms-auto d-flex">
            @if ($visibleAssistantGroups->isNotEmpty())
                <div class="dropdown admin-ai-assistant admin-ai-assistant-mobile d-md-none me-2">
                    <button class="btn admin-ai-assistant-mobile-toggle" type="button" id="dropdownAiAssistantMobile"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                        aria-label="Open PSFM AI Assistant menu">
                        <i class="fa-solid fa-brain"></i>
                        <span class="visually-hidden">PSFM AI Assistant</span>
                    </button>
                    @include('backend.layouts.partials.ai-assistant-menu', ['assistantDropdownId' => 'dropdownAiAssistantMobile'])
                </div>
                <div class="dropdown admin-ai-assistant d-none d-md-block me-2">
                    <button class="btn admin-ai-assistant-toggle" type="button" id="dropdownAiAssistant"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                        aria-label="Open PSFM AI Assistant menu">
                        <span class="admin-ai-assistant-icon">
                            <i class="fa-solid fa-brain"></i>
                        </span>
                        <span class="admin-ai-assistant-copy">
                            <strong>PSFM AI Assistant</strong>
                            <small>Review-first command menu</small>
                        </span>
                        <i class="fa-solid fa-chevron-down admin-ai-assistant-chevron"></i>
                    </button>
                    @include('backend.layouts.partials.ai-assistant-menu', ['assistantDropdownId' => 'dropdownAiAssistant'])
                </div>
            @endif
            <div class="form-check form-switch theme-switch btn btn-light btn-icon rounded-circle" role="group"
                aria-label="Toggle admin theme">
                <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
                <label class="form-check-label" for="flexSwitchCheckDefault"></label>

            </div>
            <ul class="navbar-nav navbar-right-wrap ms-2 d-flex nav-top-wrap">
                <!-- List -->
                <li class="dropdown ms-2">
                    <button class="rounded-circle border-0 bg-transparent p-0" type="button" id="dropdownUser" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <div class="avatar avatar-md avatar-indicators avatar-online">
                            <img alt="avatar" src="{{ $adminAvatarUrl ?? \App\Support\AdminBrandAssets::adminAvatarUrl($admin ?? null) }}"
                                class="rounded-circle">
                        </div>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                        <div class="dropdown-item">
                            <div class="d-flex">
                                <div class="avatar avatar-md avatar-indicators avatar-online">
                                    <img alt="avatar" src="{{ $adminAvatarUrl ?? \App\Support\AdminBrandAssets::adminAvatarUrl($admin ?? null) }}"
                                        class="rounded-circle">
                                </div>
                                <div class="ms-3 lh-1">
                                    <h5 class="mb-1">{{ $admin->name ?? 'PSFM Admin' }}</h5>
                                    <p class="mb-0 text-muted">{{ $admin->email ?? 'admin@premium-sa.com' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <ul class="list-unstyled">
                            <li>
                                <a class="dropdown-item" href="{{ route('backend_Home_Index') }}">
                                    <i class="fa-solid fa-house-signal me-2"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('backend_Settings_Logo') }}">
                                    <i class="fa-solid fa-wrench me-2"></i> Appearance
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('backend_Website_Info_Index') }}">
                                    <i class="fe fe-settings me-2"></i> Settings
                                </a>
                            </li>
                        </ul>
                        <div class="dropdown-divider"></div>
                        <ul class="list-unstyled">
                            <li>
                                <form method="POST" action="{{ route('admin_Logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fe fe-power me-2"></i> Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
</div>
