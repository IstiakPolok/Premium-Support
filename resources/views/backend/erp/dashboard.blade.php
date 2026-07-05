@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
            <div class="mb-2 mb-lg-0">
                <h1 class="mb-0 h2 fw-bold">Facility Management ERP</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">ERP Operations</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('backend_Erp_Employees_Index') }}" class="btn btn-primary">
                    <i class="fa-solid fa-id-card-clip me-2"></i>Employee Records
                </a>
                <a href="{{ route('backend_Erp_Clients_Index') }}" class="btn btn-outline-primary">
                    <i class="fa-solid fa-building-user me-2"></i>Client Operations
                </a>
                <a href="{{ route('backend_Erp_Documents_Index') }}" class="btn btn-outline-danger">
                    <i class="fa-solid fa-passport me-2"></i>Compliance
                </a>
            </div>
        </div>

        <div class="admin-command-hero mb-4">
            <div class="row g-4 align-items-stretch">
                <div class="col-xl-7">
                    <div class="admin-command-copy h-100">
                        <span class="admin-eyebrow">PSFM Enterprise Operations</span>
                        <h1 class="mb-2">Workforce, vendors, clients, payroll, compliance, and alerts in one control room</h1>
                        <p class="mb-0">
                            Built for facility management operations in Saudi Arabia with HR governance, vendor verification,
                            contract visibility, document expiry tracking, and management-ready analytics.
                        </p>
                    </div>
                </div>
                <div class="col-xl-5">
                    <div class="admin-command-panel h-100">
                        <span class="small text-uppercase">Monthly revenue visibility</span>
                        <strong class="display-6">SAR {{ number_format((float) ($metrics['monthly_revenue'] ?? 0), 2) }}</strong>
                        <p class="small mb-0 mt-2">
                            Revenue is calculated from active ERP client contracts. Existing public website records remain unchanged.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ([
                ['label' => 'Active Clients', 'value' => $metrics['active_clients'] ?? 0, 'icon' => 'fa-building-user'],
                ['label' => 'Active Contracts', 'value' => $metrics['active_contracts'] ?? 0, 'icon' => 'fa-file-signature'],
                ['label' => 'Deployed Staff', 'value' => $metrics['deployed_staff'] ?? 0, 'icon' => 'fa-helmet-safety'],
                ['label' => 'Today Attendance', 'value' => $metrics['today_attendance'] ?? 0, 'icon' => 'fa-calendar-check'],
                ['label' => 'Absent Staff', 'value' => $metrics['absent_staff'] ?? 0, 'icon' => 'fa-user-xmark'],
                ['label' => 'Open Tickets', 'value' => $metrics['open_tickets'] ?? 0, 'icon' => 'fa-ticket'],
                ['label' => 'Overdue Invoices', 'value' => $metrics['overdue_invoices'] ?? 0, 'icon' => 'fa-file-invoice-dollar'],
                ['label' => 'Expiring Documents', 'value' => $metrics['expiring_documents'] ?? 0, 'icon' => 'fa-passport'],
                ['label' => 'Monthly Revenue', 'value' => 'SAR ' . number_format((float) ($metrics['monthly_revenue'] ?? 0), 2), 'icon' => 'fa-chart-line'],
                ['label' => 'Pending Approvals', 'value' => $metrics['pending_approvals'] ?? 0, 'icon' => 'fa-clipboard-check'],
                ['label' => 'Active Projects', 'value' => $metrics['active_projects'] ?? 0, 'icon' => 'fa-diagram-project'],
                ['label' => 'Approved Vendors', 'value' => $metrics['approved_vendors'] ?? 0, 'icon' => 'fa-circle-check'],
            ] as $metric)
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm admin-stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <span class="admin-stat-icon"><i class="fa-solid {{ $metric['icon'] }}"></i></span>
                            <span>
                                <small class="text-muted fw-bold text-uppercase">{{ $metric['label'] }}</small>
                                <strong class="d-block h4 mb-0">{{ is_numeric($metric['value']) ? number_format((int) $metric['value']) : $metric['value'] }}</strong>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3 mb-4">
            @foreach ([
                ['label' => 'Employees', 'route' => 'backend_Erp_Employees_Index', 'icon' => 'fa-id-card-clip', 'detail' => 'IDs, departments, salary, attendance, leave, contracts'],
                ['label' => 'Vendors', 'route' => 'backend_Erp_Vendors_Index', 'icon' => 'fa-truck-field', 'detail' => 'CR, VAT, documents, verification, performance'],
                ['label' => 'Clients', 'route' => 'backend_Erp_Clients_Index', 'icon' => 'fa-building-user', 'detail' => 'Contracts, service requests, work orders'],
                ['label' => 'Payroll', 'route' => 'backend_Erp_Payroll_Index', 'icon' => 'fa-money-check-dollar', 'detail' => 'Salary, allowances, deductions, payment status'],
                ['label' => 'Attendance', 'route' => 'backend_Erp_Attendance_Index', 'icon' => 'fa-calendar-check', 'detail' => 'Daily attendance, shifts, overtime, sites'],
                ['label' => 'Documents', 'route' => 'backend_Erp_Documents_Index', 'icon' => 'fa-passport', 'detail' => 'Iqama, passport, work permit, insurance, medical, contracts'],
                ['label' => 'Alerts', 'route' => 'backend_Erp_Notifications_Index', 'icon' => 'fa-bell', 'detail' => 'Notifications by role, priority, due date'],
            ] as $module)
                @if (\Illuminate\Support\Facades\Route::has($module['route']))
                    <div class="col-md-6 col-xl-3">
                        <a href="{{ route($module['route']) }}" class="admin-quick-action-card text-decoration-none h-100">
                            <span class="admin-quick-action-icon text-danger"><i class="fa-solid {{ $module['icon'] }}"></i></span>
                            <span>
                                <strong>{{ $module['label'] }}</strong>
                                <small>{{ $module['detail'] }}</small>
                            </span>
                        </a>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="row g-3">
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-1">Expiring Documents</h2>
                        <small class="text-muted">Upcoming Saudi compliance renewals for Iqama, passport, work permit, insurance, medical, and client contracts.</small>
                    </div>
                    <div class="card-body">
                        <div class="admin-smart-option-list">
                            @forelse ($expiringDocuments as $document)
                                <div class="admin-smart-option d-flex justify-content-between gap-3">
                                    <div>
                                        <strong>{{ $document->owner_name }}</strong>
                                        <p class="mb-0 text-muted">{{ strtoupper($document->document_type) }} {{ $document->document_number ? '- ' . $document->document_number : '' }}</p>
                                    </div>
                                    <span class="badge bg-warning text-dark">{{ optional($document->expiry_date)->format('d M Y') }}</span>
                                </div>
                            @empty
                                <div class="alert alert-light border mb-0">No expiring documents are currently recorded.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-1">Enterprise-Grade Enhancements</h2>
                        <small class="text-muted">AI-driven improvements for compliance, operations, reporting, and user experience.</small>
                    </div>
                    <div class="card-body">
                        <div class="admin-smart-option-list">
                            @foreach ($recommendations as $recommendation)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                                        <div>
                                            <h3 class="h6 mb-1 fw-bold">{{ $recommendation['title'] }}</h3>
                                            <p class="mb-0 text-muted">{{ $recommendation['description'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                    <div>
                        <h2 class="h5 mb-1">Full Admin Panel Coverage</h2>
                        <small class="text-muted">Read-only route and permission coverage for every admin section linked to the PSFM operations dashboard.</small>
                    </div>
                    <span class="badge bg-light text-dark border">
                        {{ collect($adminPanelCoverage)->sum('permitted') }} accessible / {{ collect($adminPanelCoverage)->sum('total') }} modules
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($adminPanelCoverage as $group)
                        <div class="col-xl-4 col-lg-6">
                            <div class="border rounded-3 p-3 h-100 bg-white">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <div>
                                        <h3 class="h6 mb-1 fw-bold">{{ $group['group'] }}</h3>
                                        <small class="text-muted">{{ $group['available'] }}/{{ $group['total'] }} routes available, {{ $group['permitted'] }} accessible for this admin.</small>
                                    </div>
                                    <span class="badge bg-{{ $group['available'] === $group['total'] ? 'success' : 'warning text-dark' }}">
                                        {{ $group['available'] === $group['total'] ? 'Ready' : 'Check' }}
                                    </span>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($group['modules'] as $module)
                                        @if ($module['route_available'] && $module['can_open'])
                                            <a class="btn btn-sm btn-outline-dark" href="{{ route($module['route']) }}">
                                                <i class="fa-solid {{ $module['icon'] }} me-1"></i>{{ $module['label'] }}
                                            </a>
                                        @else
                                            <span class="badge bg-light text-dark border py-2">
                                                <i class="fa-solid {{ $module['icon'] }} me-1"></i>{{ $module['label'] }}
                                                - {{ $module['route_available'] ? 'locked' : 'missing route' }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-1">ERP Add-On Roadmap</h2>
                <small class="text-muted">Recommended additions based on the current admin panel, ERP modules, and PSFM operations workflow.</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($erpExpansionPlan as $item)
                        @php
                            $canOpenRoadmapRoute = \Illuminate\Support\Facades\Route::has($item['route'])
                                && \App\Support\AdminPermissions::can(\Illuminate\Support\Facades\Auth::guard('admin')->user(), $item['permission']);
                            $priorityTone = match ($item['priority']) {
                                'Critical' => 'danger',
                                'High' => 'warning text-dark',
                                default => 'secondary',
                            };
                        @endphp
                        <div class="col-md-6 col-xl-4">
                            <div class="admin-smart-option h-100">
                                <div class="d-flex align-items-start justify-content-between gap-3">
                                    <div>
                                        <span class="badge bg-{{ $priorityTone }} mb-2">{{ $item['priority'] }}</span>
                                        <h3 class="h6 mb-1 fw-bold">{{ $item['title'] }}</h3>
                                        <p class="mb-2 text-muted">{{ $item['detail'] }}</p>
                                        <small class="text-muted">Status: {{ $item['status'] }}</small>
                                    </div>
                                    @if ($canOpenRoadmapRoute)
                                        <a href="{{ route($item['route']) }}" class="btn btn-sm btn-outline-primary">
                                            Open
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
