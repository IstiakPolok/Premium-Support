@extends('backend.layouts.master')
@section('content')
    @php
        $currentAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
        $isReadOnly = !empty($config['read_only']);
        $canManage = !$isReadOnly && \App\Support\AdminPermissions::can($currentAdmin, $config['manage_permission']);
        $editing = isset($record);
        $columnLabel = fn (string $column): string => $config['fields'][$column]['label'] ?? \Illuminate\Support\Str::headline($column);
        $displayValue = function (string $column, mixed $value) use ($config): string {
            if ($value instanceof \Carbon\CarbonInterface) {
                return $value->format('d M Y');
            }

            if ($value === null || $value === '') {
                return 'N/A';
            }

            if (is_numeric($value) && (str_contains($column, 'salary') || str_contains($column, 'value'))) {
                return number_format((float) $value, 2);
            }

            $options = $config['fields'][$column]['options'] ?? null;

            if (is_array($options) && array_key_exists((string) $value, $options)) {
                return $options[(string) $value];
            }

            return \Illuminate\Support\Str::headline((string) $value);
        };
        $isBadgeColumn = fn (string $column): bool => str_contains($column, 'status')
            || in_array($column, ['priority', 'owner_type', 'attendance_status'], true);
        $badgeTone = function (mixed $value): string {
            return match ((string) $value) {
                'active', 'approved', 'paid', 'present', 'valid', 'closed', 'strategic' => 'success',
                'renewal_due', 'pending', 'late', 'hold', 'in_progress', 'urgent', 'high' => 'warning text-dark',
                'expired', 'rejected', 'blocked', 'absent', 'inactive', 'ended' => 'danger',
                default => 'secondary',
            };
        };
        $activeFilters = collect($config['filters'] ?? [])
            ->filter(fn ($label, $field) => request()->filled($field))
            ->map(function ($label, $field) use ($config, $displayValue) {
                $filterOptions = $config['filter_options'][$field] ?? null;

                return [
                    'label' => $label,
                    'value' => is_array($filterOptions) && isset($filterOptions[(string) request($field)])
                        ? $filterOptions[(string) request($field)]
                        : $displayValue($field, request($field)),
                ];
            });
        $resultCount = method_exists($rows, 'total') ? $rows->total() : $rows->count();
    @endphp
    <section class="p-2 p-lg-4 container-fluid">
        <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
            <div class="mb-2 mb-lg-0">
                <h1 class="mb-0 h2 fw-bold">{{ $config['title'] }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('backend_Erp_Dashboard') }}">ERP Operations</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $config['title'] }}</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('backend_Erp_Dashboard') }}" class="btn btn-outline-primary">
                <i class="fa-solid fa-chart-pie me-2"></i>ERP Dashboard
            </a>
        </div>

        <div class="row g-3 mb-3">
            @foreach (['total' => 'Total Records', 'active' => 'Ready / Active', 'review' => 'Needs Review'] as $key => $label)
                <div class="col-md-4">
                    <div class="admin-mini-metric bg-white">
                        <span>{{ $label }}</span>
                        <strong>{{ number_format((int) ($stats[$key] ?? 0)) }}</strong>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h2 class="h5 mb-1">{{ $isReadOnly ? 'Review ' . $config['singular'] : ($editing ? 'Update ' . $config['singular'] : 'Add ' . $config['singular']) }}</h2>
                        <small class="text-muted">{{ $isReadOnly ? 'Read-only ERP visibility. Existing website records are not modified here.' : 'Additive ERP records only. Existing website records are not modified.' }}</small>
                    </div>
                    <div class="card-body">
                        @if ($canManage)
                            <form method="POST" action="{{ $editing ? route(str_replace('_Index', '_Update', $config['index_route']), $record->id) : route(str_replace('_Index', '_Store', $config['index_route'])) }}">
                                @csrf
                                <div class="row g-3">
                                    @foreach ($config['fields'] as $field => $meta)
                                        <div class="col-{{ $meta['span'] ?? 12 }}">
                                            <label class="form-label" for="{{ $field }}">{{ $meta['label'] }}</label>
                                            @if (($meta['type'] ?? 'text') === 'select')
                                                <select class="form-select @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}">
                                                    @foreach ($meta['options'] as $value => $label)
                                                        <option value="{{ $value }}" @selected(old($field, $editing ? $record->{$field} : null) == $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            @elseif (($meta['type'] ?? 'text') === 'textarea')
                                                <textarea class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" rows="4">{{ old($field, $editing ? $record->{$field} : null) }}</textarea>
                                            @else
                                                <input
                                                    type="{{ $meta['type'] ?? 'text' }}"
                                                    step="{{ $meta['step'] ?? '' }}"
                                                    class="form-control @error($field) is-invalid @enderror"
                                                    id="{{ $field }}"
                                                    name="{{ $field }}"
                                                    @if ($field === 'employee_code' && !empty($employeeLookup)) list="erpEmployeeIdOptions" data-erp-employee-code="1" @endif
                                                    value="{{ old($field, $editing ? optional($record->{$field})->format('Y-m-d') ?? $record->{$field} : null) }}"
                                                    @if (!empty($meta['required'])) required @endif>
                                            @endif
                                            @error($field)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            @if ($field === 'employee_code' && !empty($employeeLookup))
                                                <small class="text-muted">Select or enter an Employee ID to auto-fill approved employee details.</small>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                @if (!empty($employeeLookup))
                                    <datalist id="erpEmployeeIdOptions">
                                        @foreach ($employeeLookup as $employeeCode => $employee)
                                            <option value="{{ $employeeCode }}">{{ $employee['employee_name'] ?? $employeeCode }}</option>
                                        @endforeach
                                    </datalist>
                                @endif
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa-solid fa-floppy-disk me-2"></i>{{ $editing ? 'Update Record' : 'Save Record' }}
                                    </button>
                                    @if ($editing)
                                        <a href="{{ route($config['index_route']) }}" class="btn btn-outline-dark">Cancel</a>
                                    @endif
                                </div>
                            </form>
                        @elseif ($isReadOnly)
                            <div class="alert alert-light border mb-3">{{ $config['read_only_note'] ?? 'This ERP module is read-only.' }}</div>
                            @if (\Illuminate\Support\Facades\Route::has('backend_Project_Index') && \App\Support\AdminPermissions::can($currentAdmin, 'projects.view'))
                                <a href="{{ route('backend_Project_Index') }}" class="btn btn-outline-primary">
                                    <i class="fa-solid fa-diagram-project me-2"></i>Open Projects Admin
                                </a>
                            @endif
                        @else
                            <div class="alert alert-light border mb-0">Your role can view this module. Management changes require elevated ERP permission.</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm admin-erp-results-card">
                    <div class="card-header bg-white">
                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <div>
                                <h2 class="h5 mb-1">Advanced Search & Filters</h2>
                                <small class="text-muted">Search by ID, names, status, contracts, department, CR, VAT, and operational fields.</small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-success"
                                    href="{{ route(str_replace('_Index', '_Export', $config['index_route']), request()->query()) }}">
                                    <i class="fa-solid fa-file-csv me-1"></i>Export CSV
                                </a>
                                <span class="badge bg-light text-dark border"><i class="fa-solid {{ $config['icon'] }} me-1"></i>{{ $config['singular'] }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route($config['index_route']) }}" class="row g-2 align-items-end">
                            <div class="col-lg">
                                <label class="form-label" for="search">Search</label>
                                <input type="search" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search records">
                            </div>
                            @foreach ($config['filters'] as $field => $label)
                                <div class="col-lg">
                                    <label class="form-label" for="filter_{{ $field }}">{{ $label }}</label>
                                    @php
                                        $filterOptions = $config['filter_options'][$field] ?? ($config['fields'][$field]['options'] ?? null);
                                    @endphp
                                    @if (is_array($filterOptions) && count($filterOptions))
                                        <select id="filter_{{ $field }}" name="{{ $field }}" class="form-select">
                                            <option value="">All {{ $label }}</option>
                                            @foreach ($filterOptions as $value => $optionLabel)
                                                <option value="{{ $value }}" @selected(request($field) === (string) $value)>{{ $optionLabel }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input type="text" id="filter_{{ $field }}" name="{{ $field }}" value="{{ request($field) }}" class="form-control" placeholder="{{ $label }}">
                                    @endif
                                </div>
                            @endforeach
                            <div class="col-lg-auto d-flex gap-2">
                                <button type="submit" class="btn btn-primary" title="Search ERP records" aria-label="Search ERP records">
                                    <i class="fa-solid fa-search me-1"></i>Search
                                </button>
                                <a href="{{ route($config['index_route']) }}" class="btn btn-dark" title="Reset ERP filters" aria-label="Reset ERP filters">
                                    <i class="fa-solid fa-arrow-rotate-right me-1"></i>Reset
                                </a>
                            </div>
                        </form>
                        @php
                            $quickFilterGroups = collect($config['filters'] ?? [])
                                ->map(function ($label, $field) use ($config) {
                                    $options = $config['filter_options'][$field] ?? ($config['fields'][$field]['options'] ?? null);

                                    if (!is_array($options) || count($options) === 0) {
                                        return null;
                                    }

                                    return [
                                        'field' => $field,
                                        'label' => $label,
                                        'options' => $options,
                                    ];
                                })
                                ->filter()
                                ->take(2);
                        @endphp
                        @if ($quickFilterGroups->isNotEmpty())
                            <div class="admin-erp-quick-filters">
                                @foreach ($quickFilterGroups as $group)
                                    <div class="admin-erp-quick-filter-row">
                                        <span>{{ $group['label'] }}</span>
                                        @foreach ($group['options'] as $value => $optionLabel)
                                            @php
                                                $activeQuickFilter = request($group['field']) === (string) $value;
                                                $quickFilterQuery = array_merge(request()->except('page'), [$group['field'] => $value]);
                                            @endphp
                                            <a href="{{ route($config['index_route'], $quickFilterQuery) }}"
                                                class="admin-erp-quick-filter-chip {{ $activeQuickFilter ? 'active' : '' }}">
                                                {{ $optionLabel }}
                                            </a>
                                        @endforeach
                                        @if (request()->filled($group['field']))
                                            @php
                                                $clearQuickFilterQuery = request()->except([$group['field'], 'page']);
                                            @endphp
                                            <a href="{{ route($config['index_route'], $clearQuickFilterQuery) }}" class="admin-erp-quick-filter-chip">
                                                All {{ $group['label'] }}
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <div class="admin-erp-result-summary">
                            <strong>{{ number_format((int) $resultCount) }} {{ \Illuminate\Support\Str::plural('record', (int) $resultCount) }} shown</strong>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse ($activeFilters as $filter)
                                    <span class="admin-erp-filter-pill">{{ $filter['label'] }}: {{ $filter['value'] }}</span>
                                @empty
                                    <span class="admin-erp-filter-pill">All records</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive admin-table-wrap">
                        <table class="table table-hover mb-0 admin-leads-table">
                            <thead>
                                <tr>
                                    @foreach ($config['columns'] as $column)
                                        <th>{{ $columnLabel($column) }}</th>
                                    @endforeach
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $item)
                                    <tr>
                                        @foreach ($config['columns'] as $column)
                                            <td data-label="{{ $columnLabel($column) }}">
                                                @php
                                                    $value = $item->{$column};
                                                    $labelValue = $displayValue($column, $value);
                                                @endphp
                                                @if ($isBadgeColumn($column) && $labelValue !== 'N/A')
                                                    <span class="badge bg-{{ $badgeTone($value) }} admin-erp-status-badge">{{ $labelValue }}</span>
                                                @else
                                                    {{ $labelValue }}
                                                @endif
                                            </td>
                                        @endforeach
                                        <td data-label="Action" class="text-end">
                                            @if ($canManage)
                                                <a href="{{ route(str_replace('_Index', '_Edit', $config['index_route']), $item->id) }}" class="btn btn-sm btn-outline-warning admin-view-lead">
                                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit
                                                </a>
                                            @else
                                                <span class="badge bg-light text-dark border">View only</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ count($config['columns']) + 1 }}" class="text-center text-muted py-4">
                                            No ERP records found for this module.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if (method_exists($rows, 'links'))
                        <div class="card-footer bg-white">
                            {{ $rows->links('vendor.pagination.bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-1">ERP Module Navigation</h2>
                <small class="text-muted">Role-based access keeps each team focused on the modules they are approved to operate.</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($modules as $key => $moduleConfig)
                        @if (\App\Support\AdminPermissions::can($currentAdmin, $moduleConfig['permission']))
                            <div class="col-md-6 col-xl-3">
                                <a href="{{ route($moduleConfig['index_route']) }}" class="admin-quick-action-card text-decoration-none h-100">
                                    <span class="admin-quick-action-icon text-danger"><i class="fa-solid {{ $moduleConfig['icon'] }}"></i></span>
                                    <span>
                                        <strong>{{ $moduleConfig['title'] }}</strong>
                                        <small>{{ $moduleConfig['singular'] }} records and filters</small>
                                    </span>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @if (!empty($employeeLookup))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const employeeLookup = @json($employeeLookup);
                const employeeCode = document.querySelector('[data-erp-employee-code="1"]');

                if (!employeeCode) {
                    return;
                }

                const fillField = function (name, value) {
                    const field = document.getElementById(name);

                    if (!field || value === null || value === undefined || value === '') {
                        return;
                    }

                    if (!field.value || field.dataset.erpAutoFilled === '1') {
                        field.value = value;
                        field.dataset.erpAutoFilled = '1';
                    }
                };

                const applyEmployee = function () {
                    const employee = employeeLookup[employeeCode.value.trim()];

                    if (!employee) {
                        return;
                    }

                    fillField('employee_name', employee.employee_name);
                    fillField('department', employee.department);
                    fillField('location', employee.location);
                    fillField('basic_salary', employee.basic_salary);
                };

                employeeCode.addEventListener('change', applyEmployee);
                employeeCode.addEventListener('blur', applyEmployee);
            });
        </script>
    @endif
@endsection
