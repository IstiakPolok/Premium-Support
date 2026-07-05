<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\PsfmAttendanceRecord;
use App\Models\PsfmComplianceDocument;
use App\Models\PsfmEmployee;
use App\Models\PsfmErpClient;
use App\Models\PsfmOperationsNotification;
use App\Models\PsfmPayrollRun;
use App\Models\PsfmVendor;
use App\Support\AdminPermissions;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PsfmErpController extends Controller
{
    public function dashboard()
    {
        $metrics = $this->erpMetrics();
        $alerts = $this->tableExists('psfm_operations_notifications')
            ? PsfmOperationsNotification::latest('id')->take(6)->get()
            : collect();
        $expiringDocuments = $this->tableExists('psfm_compliance_documents')
            ? PsfmComplianceDocument::whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<=', now()->addDays(30))
                ->orderBy('expiry_date')
                ->take(8)
                ->get()
            : collect();
        $recommendations = $this->enterpriseRecommendations($metrics);
        $adminPanelCoverage = $this->adminPanelCoverage();
        $erpExpansionPlan = $this->erpExpansionPlan($metrics);

        return view('backend.erp.dashboard', compact('metrics', 'alerts', 'expiringDocuments', 'recommendations', 'adminPanelCoverage', 'erpExpansionPlan'));
    }

    public function index(Request $request, string $module)
    {
        $config = $this->moduleConfig($module);
        $model = $config['model'];
        $rows = collect();

        if ($this->tableExists($config['table'])) {
            $query = $model::query();
            $this->applyFilters($query, $request, $config);
            $rows = $query->latest('id')->paginate(12)->withQueryString();
        }

        $stats = $this->moduleStats($config);
        $modules = $this->modules();
        $employeeLookup = $this->employeeLookup($config);

        return view('backend.erp.index', compact('config', 'module', 'rows', 'stats', 'modules', 'employeeLookup'));
    }

    public function store(Request $request, string $module)
    {
        $config = $this->moduleConfig($module);
        abort_if(!empty($config['read_only']), 403, 'This ERP module is view-only to protect public project and SEO content.');
        $this->guardTable($config['table']);
        $this->prefillEmployeeFields($request, $config);
        $data = $this->validatedData($request, $config);
        $data = $this->prepareData($data, $config);

        $config['model']::create($data);

        return redirect()->route($config['index_route'])->with('success_message', $config['singular'] . ' has been added successfully.');
    }

    public function edit(string $module, int $id)
    {
        $config = $this->moduleConfig($module);
        abort_if(!empty($config['read_only']), 403, 'This ERP module is view-only to protect public project and SEO content.');
        $this->guardTable($config['table']);
        $record = $config['model']::findOrFail($id);
        $rows = $config['model']::latest('id')->paginate(12);
        $stats = $this->moduleStats($config);
        $modules = $this->modules();
        $employeeLookup = $this->employeeLookup($config);

        return view('backend.erp.index', compact('config', 'module', 'record', 'rows', 'stats', 'modules', 'employeeLookup'));
    }

    public function update(Request $request, string $module, int $id)
    {
        $config = $this->moduleConfig($module);
        abort_if(!empty($config['read_only']), 403, 'This ERP module is view-only to protect public project and SEO content.');
        $this->guardTable($config['table']);
        $record = $config['model']::findOrFail($id);
        $this->prefillEmployeeFields($request, $config);
        $data = $this->validatedData($request, $config, $record);
        $data = $this->prepareData($data, $config);

        $record->update($data);

        return redirect()->route($config['index_route'])->with('success_message', $config['singular'] . ' has been updated successfully.');
    }

    public function export(Request $request, string $module)
    {
        $config = $this->moduleConfig($module);
        $this->guardTable($config['table']);

        $query = $config['model']::query();
        $this->applyFilters($query, $request, $config);

        $columns = $config['columns'];
        $labels = collect($columns)
            ->map(fn (string $column) => $config['fields'][$column]['label'] ?? Str::headline($column))
            ->all();
        $fileName = 'psfm-erp-' . $config['route_module'] . '-report-' . now()->format('Ymd-His') . '.csv';

        $callback = function () use ($query, $columns, $labels) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $labels);

            $query->latest('id')->chunk(200, function ($rows) use ($handle, $columns) {
                foreach ($rows as $row) {
                    fputcsv($handle, collect($columns)->map(function (string $column) use ($row) {
                        $value = $row->{$column};

                        if ($value instanceof Carbon) {
                            return $value->toDateString();
                        }

                        if (is_array($value)) {
                            return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        }

                        return $value;
                    })->all());
                }
            });

            fclose($handle);
        };

        return Response::streamDownload($callback, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function erpMetrics(): array
    {
        $documentWindow = now()->addDays(30);

        return [
            'total_employees' => $this->countTable('psfm_employees'),
            'active_employees' => $this->countWhere('psfm_employees', PsfmEmployee::class, 'status', 'active'),
            'total_vendors' => $this->countTable('psfm_vendors'),
            'approved_vendors' => $this->countWhere('psfm_vendors', PsfmVendor::class, 'verification_status', 'approved'),
            'active_projects' => Schema::hasTable('projects') ? Project::where('status', 1)->count() : 0,
            'active_clients' => $this->countWhere('psfm_erp_clients', PsfmErpClient::class, 'status', 'active'),
            'active_contracts' => $this->countWhere('psfm_erp_clients', PsfmErpClient::class, 'contract_status', 'active'),
            'deployed_staff' => $this->deployedStaff(),
            'today_attendance' => $this->attendanceCountForToday(['present', 'late']),
            'absent_staff' => $this->attendanceCountForToday(['absent']),
            'open_tickets' => $this->openRequests(),
            'overdue_invoices' => 0,
            'monthly_revenue' => $this->monthlyRevenue(),
            'open_requests' => $this->openRequests(),
            'pending_approvals' => $this->pendingApprovals(),
            'expiring_documents' => $this->tableExists('psfm_compliance_documents')
                ? PsfmComplianceDocument::whereNotNull('expiry_date')
                    ->whereDate('expiry_date', '<=', $documentWindow)
                    ->whereIn('status', ['valid', 'renewal_due', 'pending'])
                    ->count()
                : 0,
        ];
    }

    protected function modules(): array
    {
        return [
            'employees' => $this->moduleConfig('employees'),
            'vendors' => $this->moduleConfig('vendors'),
            'clients' => $this->moduleConfig('clients'),
            'payroll' => $this->moduleConfig('payroll'),
            'attendance' => $this->moduleConfig('attendance'),
            'documents' => $this->moduleConfig('documents'),
            'notifications' => $this->moduleConfig('notifications'),
            'projects' => $this->moduleConfig('projects'),
        ];
    }

    protected function moduleConfig(string $module): array
    {
        $configs = [
            'employees' => [
                'title' => 'Employee Management',
                'singular' => 'Employee',
                'table' => 'psfm_employees',
                'model' => PsfmEmployee::class,
                'icon' => 'fa-id-card-clip',
                'permission' => 'erp_employees.view',
                'manage_permission' => 'erp_employees.manage',
                'index_route' => 'backend_Erp_Employees_Index',
                'route_module' => 'employees',
                'primary' => 'full_name',
                'search' => ['employee_id', 'full_name', 'designation', 'department', 'phone', 'email'],
                'filters' => [
                    'department' => 'Department',
                    'contract_status' => 'Contract Status',
                    'status' => 'Status',
                ],
                'fields' => [
                    'employee_id' => ['label' => 'Employee ID', 'type' => 'text', 'required' => true, 'unique' => true, 'max' => 80],
                    'full_name' => ['label' => 'Full Name', 'type' => 'text', 'required' => true, 'max' => 160],
                    'designation' => ['label' => 'Designation', 'type' => 'text', 'max' => 140],
                    'department' => ['label' => 'Department', 'type' => 'text', 'max' => 140],
                    'salary' => ['label' => 'Salary', 'type' => 'number', 'step' => '0.01'],
                    'attendance_status' => ['label' => 'Attendance', 'type' => 'select', 'options' => ['not_marked' => 'Not Marked', 'present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'leave' => 'Leave']],
                    'leave_balance' => ['label' => 'Leave Balance', 'type' => 'number', 'step' => '0.5'],
                    'contract_status' => ['label' => 'Contract Status', 'type' => 'select', 'options' => ['active' => 'Active', 'renewal_due' => 'Renewal Due', 'expired' => 'Expired', 'ended' => 'Ended']],
                    'contract_end_date' => ['label' => 'Contract End Date', 'type' => 'date'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'on_leave' => 'On Leave']],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['employee_id', 'full_name', 'designation', 'department', 'salary', 'attendance_status', 'contract_status', 'status'],
            ],
            'vendors' => [
                'title' => 'Vendor Management',
                'singular' => 'Vendor',
                'table' => 'psfm_vendors',
                'model' => PsfmVendor::class,
                'icon' => 'fa-truck-ramp-box',
                'permission' => 'erp_vendors.view',
                'manage_permission' => 'erp_vendors.manage',
                'index_route' => 'backend_Erp_Vendors_Index',
                'route_module' => 'vendors',
                'primary' => 'company_name',
                'search' => ['vendor_code', 'company_name', 'category', 'cr_number', 'vat_number', 'phone', 'email'],
                'filters' => [
                    'verification_status' => 'Verification Status',
                    'category' => 'Category',
                    'status' => 'Status',
                ],
                'fields' => [
                    'vendor_code' => ['label' => 'Vendor Code', 'type' => 'text', 'required' => true, 'unique' => true, 'max' => 80],
                    'company_name' => ['label' => 'Company Name', 'type' => 'text', 'required' => true, 'max' => 180],
                    'category' => ['label' => 'Category', 'type' => 'text', 'max' => 140],
                    'contact_person' => ['label' => 'Contact Person', 'type' => 'text', 'max' => 140],
                    'phone' => ['label' => 'Phone', 'type' => 'text', 'max' => 80],
                    'email' => ['label' => 'Email', 'type' => 'email', 'max' => 160],
                    'cr_number' => ['label' => 'CR Number', 'type' => 'text', 'max' => 120],
                    'cr_expiry_date' => ['label' => 'CR Expiry Date', 'type' => 'date'],
                    'vat_number' => ['label' => 'VAT Number', 'type' => 'text', 'max' => 120],
                    'verification_status' => ['label' => 'Verification Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'renewal_due' => 'Renewal Due']],
                    'performance_rating' => ['label' => 'Performance Rating', 'type' => 'number', 'step' => '0.01'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'blocked' => 'Blocked']],
                    'notes' => ['label' => 'Documents / Notes', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['vendor_code', 'company_name', 'category', 'cr_number', 'vat_number', 'verification_status', 'performance_rating', 'status'],
            ],
            'clients' => [
                'title' => 'Client Management',
                'singular' => 'Client Account',
                'table' => 'psfm_erp_clients',
                'model' => PsfmErpClient::class,
                'icon' => 'fa-building-user',
                'permission' => 'erp_clients.view',
                'manage_permission' => 'erp_clients.manage',
                'index_route' => 'backend_Erp_Clients_Index',
                'route_module' => 'clients',
                'primary' => 'company_name',
                'search' => ['client_code', 'company_name', 'sector', 'contract_title', 'contact_person', 'phone', 'email'],
                'filters' => [
                    'contract_status' => 'Contract Status',
                    'service_request_status' => 'Request Status',
                    'status' => 'Status',
                ],
                'fields' => [
                    'client_code' => ['label' => 'Client Code', 'type' => 'text', 'required' => true, 'unique' => true, 'max' => 80],
                    'company_name' => ['label' => 'Company Name', 'type' => 'text', 'required' => true, 'max' => 180],
                    'sector' => ['label' => 'Sector', 'type' => 'text', 'max' => 140],
                    'contact_person' => ['label' => 'Contact Person', 'type' => 'text', 'max' => 140],
                    'contract_title' => ['label' => 'Contract Title', 'type' => 'text', 'max' => 180],
                    'contract_value' => ['label' => 'Contract Value', 'type' => 'number', 'step' => '0.01'],
                    'contract_start_date' => ['label' => 'Contract Start', 'type' => 'date'],
                    'contract_end_date' => ['label' => 'Contract End', 'type' => 'date'],
                    'contract_status' => ['label' => 'Contract Status', 'type' => 'select', 'options' => ['active' => 'Active', 'renewal_due' => 'Renewal Due', 'expired' => 'Expired', 'closed' => 'Closed']],
                    'open_service_requests' => ['label' => 'Open Requests', 'type' => 'number'],
                    'open_work_orders' => ['label' => 'Open Work Orders', 'type' => 'number'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive', 'strategic' => 'Strategic']],
                    'notes' => ['label' => 'Service Requests / Work Orders Notes', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['client_code', 'company_name', 'sector', 'contract_title', 'contract_value', 'contract_status', 'open_service_requests', 'open_work_orders'],
            ],
            'payroll' => [
                'title' => 'Payroll Module',
                'singular' => 'Payroll Record',
                'table' => 'psfm_payroll_runs',
                'model' => PsfmPayrollRun::class,
                'icon' => 'fa-money-check-dollar',
                'permission' => 'erp_payroll.view',
                'manage_permission' => 'erp_payroll.manage',
                'index_route' => 'backend_Erp_Payroll_Index',
                'route_module' => 'payroll',
                'primary' => 'payroll_reference',
                'search' => ['payroll_reference', 'employee_code', 'employee_name', 'department', 'payment_status'],
                'filters' => [
                    'department' => 'Department',
                    'payment_status' => 'Payment Status',
                ],
                'fields' => [
                    'payroll_reference' => ['label' => 'Payroll Reference', 'type' => 'text', 'required' => true, 'unique' => true, 'max' => 100],
                    'employee_code' => ['label' => 'Employee ID', 'type' => 'text', 'max' => 80],
                    'employee_name' => ['label' => 'Employee Name', 'type' => 'text', 'required' => true, 'max' => 160],
                    'department' => ['label' => 'Department', 'type' => 'text', 'max' => 140],
                    'period_month' => ['label' => 'Payroll Month', 'type' => 'date', 'required' => true],
                    'basic_salary' => ['label' => 'Basic Salary', 'type' => 'number', 'step' => '0.01'],
                    'allowances' => ['label' => 'Allowances', 'type' => 'number', 'step' => '0.01'],
                    'deductions' => ['label' => 'Deductions', 'type' => 'number', 'step' => '0.01'],
                    'payment_status' => ['label' => 'Payment Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'approved' => 'Approved', 'paid' => 'Paid', 'hold' => 'Hold']],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['payroll_reference', 'employee_code', 'employee_name', 'department', 'period_month', 'basic_salary', 'net_salary', 'payment_status'],
            ],
            'attendance' => [
                'title' => 'Attendance Module',
                'singular' => 'Attendance Record',
                'table' => 'psfm_attendance_records',
                'model' => PsfmAttendanceRecord::class,
                'icon' => 'fa-calendar-check',
                'permission' => 'erp_attendance.view',
                'manage_permission' => 'erp_attendance.manage',
                'index_route' => 'backend_Erp_Attendance_Index',
                'route_module' => 'attendance',
                'primary' => 'employee_name',
                'search' => ['employee_code', 'employee_name', 'shift', 'location', 'attendance_status'],
                'filters' => [
                    'attendance_status' => 'Attendance Status',
                    'location' => 'Location',
                ],
                'fields' => [
                    'employee_code' => ['label' => 'Employee ID', 'type' => 'text', 'max' => 80],
                    'employee_name' => ['label' => 'Employee Name', 'type' => 'text', 'required' => true, 'max' => 160],
                    'work_date' => ['label' => 'Work Date', 'type' => 'date', 'required' => true],
                    'shift' => ['label' => 'Shift', 'type' => 'text', 'max' => 100],
                    'check_in' => ['label' => 'Check In', 'type' => 'time'],
                    'check_out' => ['label' => 'Check Out', 'type' => 'time'],
                    'attendance_status' => ['label' => 'Attendance Status', 'type' => 'select', 'options' => ['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'leave' => 'Leave', 'holiday' => 'Holiday']],
                    'overtime_hours' => ['label' => 'Overtime Hours', 'type' => 'number', 'step' => '0.25'],
                    'location' => ['label' => 'Location', 'type' => 'text', 'max' => 140],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['employee_code', 'employee_name', 'work_date', 'shift', 'check_in', 'check_out', 'attendance_status', 'overtime_hours'],
            ],
            'documents' => [
                'title' => 'Document Expiry Tracking',
                'singular' => 'Compliance Document',
                'table' => 'psfm_compliance_documents',
                'model' => PsfmComplianceDocument::class,
                'icon' => 'fa-passport',
                'permission' => 'erp_documents.view',
                'manage_permission' => 'erp_documents.manage',
                'index_route' => 'backend_Erp_Documents_Index',
                'route_module' => 'documents',
                'primary' => 'owner_name',
                'search' => ['owner_name', 'document_type', 'document_number', 'status'],
                'filters' => [
                    'owner_type' => 'Owner Type',
                    'document_type' => 'Document Type',
                    'expiry_window' => 'Expiry Window',
                    'status' => 'Status',
                ],
                'filter_options' => [
                    'expiry_window' => ['30' => 'Next 30 Days', '15' => 'Next 15 Days', '7' => 'Next 7 Days'],
                ],
                'fields' => [
                    'owner_type' => ['label' => 'Owner Type', 'type' => 'select', 'options' => ['employee' => 'Employee', 'vendor' => 'Vendor', 'client' => 'Client', 'site' => 'Client Site']],
                    'owner_name' => ['label' => 'Owner Name', 'type' => 'text', 'required' => true, 'max' => 180],
                    'document_type' => ['label' => 'Document Type', 'type' => 'select', 'options' => ['iqama' => 'Iqama', 'passport' => 'Passport', 'work_permit' => 'Work Permit', 'insurance' => 'Insurance', 'medical' => 'Medical', 'client_contract' => 'Client Contract', 'license' => 'License', 'contract' => 'Contract', 'cr' => 'CR', 'vat' => 'VAT']],
                    'document_number' => ['label' => 'Document Number', 'type' => 'text', 'max' => 120],
                    'issue_date' => ['label' => 'Issue Date', 'type' => 'date'],
                    'expiry_date' => ['label' => 'Expiry Date', 'type' => 'date'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['valid' => 'Valid', 'renewal_due' => 'Renewal Due', 'expired' => 'Expired', 'pending' => 'Pending']],
                    'reminder_days' => ['label' => 'Reminder Days', 'type' => 'number'],
                    'file_reference' => ['label' => 'File Reference', 'type' => 'text', 'max' => 180],
                    'notes' => ['label' => 'Notes', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['owner_type', 'owner_name', 'document_type', 'document_number', 'expiry_date', 'status', 'reminder_days'],
            ],
            'notifications' => [
                'title' => 'Notifications & Alerts',
                'singular' => 'Notification',
                'table' => 'psfm_operations_notifications',
                'model' => PsfmOperationsNotification::class,
                'icon' => 'fa-bell',
                'permission' => 'erp_notifications.view',
                'manage_permission' => 'erp_notifications.manage',
                'index_route' => 'backend_Erp_Notifications_Index',
                'route_module' => 'notifications',
                'primary' => 'title',
                'search' => ['title', 'audience_role', 'priority', 'category', 'message', 'status'],
                'filters' => [
                    'audience_role' => 'Audience Role',
                    'priority' => 'Priority',
                    'status' => 'Status',
                ],
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'required' => true, 'max' => 180],
                    'audience_role' => ['label' => 'Audience Role', 'type' => 'select', 'options' => ['super_admin' => 'Super Admin', 'admin' => 'Admin', 'hr' => 'HR', 'employee' => 'Employee', 'vendor' => 'Vendor', 'client' => 'Client']],
                    'priority' => ['label' => 'Priority', 'type' => 'select', 'options' => ['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent']],
                    'category' => ['label' => 'Category', 'type' => 'text', 'max' => 120],
                    'due_date' => ['label' => 'Due Date', 'type' => 'date'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['open' => 'Open', 'in_progress' => 'In Progress', 'closed' => 'Closed']],
                    'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true, 'span' => 12],
                ],
                'columns' => ['title', 'audience_role', 'priority', 'category', 'due_date', 'status'],
            ],
            'projects' => [
                'title' => 'Project & Contract Visibility',
                'singular' => 'Project / Contract Record',
                'table' => 'projects',
                'model' => Project::class,
                'icon' => 'fa-diagram-project',
                'permission' => 'erp_projects.view',
                'manage_permission' => 'erp_projects.manage',
                'index_route' => 'backend_Erp_Projects_Index',
                'route_module' => 'projects',
                'primary' => 'title',
                'read_only' => true,
                'read_only_note' => 'This ERP view mirrors existing project records for operations visibility. Public project titles, slugs, metadata, URLs, and page content remain managed only in the existing Projects admin module.',
                'search' => ['title', 'categories', 'sort_description', 'status'],
                'filters' => [
                    'status' => 'Publication Status',
                    'categories' => 'Category',
                ],
                'fields' => [
                    'title' => ['label' => 'Project / Contract Title', 'type' => 'text', 'max' => 180],
                    'categories' => ['label' => 'Category', 'type' => 'text', 'max' => 180],
                    'status' => ['label' => 'Publication Status', 'type' => 'select', 'options' => ['1' => 'Active', '2' => 'Pending', '0' => 'Draft']],
                    'sort_description' => ['label' => 'Operational Summary', 'type' => 'textarea', 'span' => 12],
                ],
                'columns' => ['title', 'categories', 'status', 'sort_description'],
            ],
        ];

        abort_unless(isset($configs[$module]), 404);

        return $configs[$module];
    }

    protected function validatedData(Request $request, array $config, ?Model $record = null): array
    {
        $rules = [];

        foreach ($config['fields'] as $field => $meta) {
            $fieldRules = [];
            $fieldRules[] = !empty($meta['required']) ? 'required' : 'nullable';

            if (($meta['type'] ?? 'text') === 'email') {
                $fieldRules[] = 'email';
            } elseif (($meta['type'] ?? 'text') === 'number') {
                $fieldRules[] = 'numeric';
            } elseif (in_array(($meta['type'] ?? 'text'), ['date', 'time'], true)) {
                $fieldRules[] = $meta['type'];
            } else {
                $fieldRules[] = 'string';
            }

            if (!empty($meta['max'])) {
                $fieldRules[] = 'max:' . (int) $meta['max'];
            }

            if (!empty($meta['options'])) {
                $fieldRules[] = Rule::in(array_keys($meta['options']));
            }

            if (!empty($meta['unique'])) {
                $unique = Rule::unique($config['table'], $field);
                if ($record) {
                    $unique->ignore($record->getKey());
                }
                $fieldRules[] = $unique;
            }

            $rules[$field] = $fieldRules;
        }

        return $request->validate($rules);
    }

    protected function prepareData(array $data, array $config): array
    {
        if (in_array($config['route_module'], ['attendance', 'payroll'], true)) {
            $employee = $this->findEmployeeByCode($data['employee_code'] ?? null);

            if ($employee) {
                $data['employee_id'] = $employee->id;
                $data['employee_name'] = $data['employee_name'] ?: $employee->full_name;

                if ($config['route_module'] === 'payroll') {
                    $data['department'] = $data['department'] ?: $employee->department;
                    $data['basic_salary'] = (float) ($data['basic_salary'] ?? 0) > 0
                        ? $data['basic_salary']
                        : $employee->salary;
                }

                if ($config['route_module'] === 'attendance') {
                    $data['location'] = $data['location'] ?: $employee->location;
                }
            }
        }

        if ($config['route_module'] === 'payroll') {
            $data['net_salary'] = (float) ($data['basic_salary'] ?? 0) + (float) ($data['allowances'] ?? 0) - (float) ($data['deductions'] ?? 0);
            $data['processed_at'] = ($data['payment_status'] ?? null) === 'paid' ? now() : null;
        }

        if ($config['route_module'] === 'vendors' && array_key_exists('notes', $data)) {
            $data['documents'] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $data['notes']))));
        }

        return $data;
    }

    protected function prefillEmployeeFields(Request $request, array $config): void
    {
        if (!in_array($config['route_module'], ['attendance', 'payroll'], true)) {
            return;
        }

        $employee = $this->findEmployeeByCode($request->input('employee_code'));

        if (!$employee) {
            return;
        }

        $prefill = [];

        if (!$request->filled('employee_name')) {
            $prefill['employee_name'] = $employee->full_name;
        }

        if ($config['route_module'] === 'payroll') {
            if (!$request->filled('department')) {
                $prefill['department'] = $employee->department;
            }

            if (!$request->filled('basic_salary') && $employee->salary !== null) {
                $prefill['basic_salary'] = $employee->salary;
            }
        }

        if ($config['route_module'] === 'attendance' && !$request->filled('location')) {
            $prefill['location'] = $employee->location;
        }

        if ($prefill !== []) {
            $request->merge($prefill);
        }
    }

    protected function applyFilters(Builder $query, Request $request, array $config): void
    {
        $search = trim((string) $request->input('search'));

        if ($search !== '') {
            $query->where(function (Builder $inner) use ($config, $search) {
                foreach ($config['search'] as $field) {
                    $inner->orWhere($field, 'like', '%' . $search . '%');
                }
            });
        }

        foreach (array_keys($config['filters']) as $field) {
            if (($config['route_module'] ?? '') === 'documents' && $field === 'expiry_window') {
                continue;
            }

            $value = trim((string) $request->input($field));
            if ($value !== '') {
                $query->where($field, $value);
            }
        }

        if (($config['route_module'] ?? '') === 'documents' && $request->filled('expiry_window')) {
            $days = (int) $request->input('expiry_window');
            if (in_array($days, [7, 15, 30], true)) {
                $query->whereNotNull('expiry_date')
                    ->whereDate('expiry_date', '>=', today())
                    ->whereDate('expiry_date', '<=', today()->addDays($days));
            }
        }
    }

    protected function moduleStats(array $config): array
    {
        if (!$this->tableExists($config['table'])) {
            return ['total' => 0, 'active' => 0, 'review' => 0];
        }

        $model = $config['model'];
        $statusField = match ($config['route_module']) {
            'vendors' => 'verification_status',
            'payroll' => 'payment_status',
            'attendance' => 'attendance_status',
            default => 'status',
        };

        return [
            'total' => $model::count(),
            'active' => $model::where($statusField, match ($config['route_module']) {
                'vendors' => 'approved',
                'payroll' => 'paid',
                'attendance' => 'present',
                'notifications' => 'open',
                'projects' => '1',
                default => 'active',
            })->count(),
            'review' => $model::whereIn($statusField, $config['route_module'] === 'projects'
                ? ['0', '2', 0, 2]
                : ['pending', 'renewal_due', 'open', 'late', 'hold'])->count(),
        ];
    }

    protected function enterpriseRecommendations(array $metrics): array
    {
        return [
            [
                'title' => 'Workforce compliance command',
                'description' => 'Link Iqama, passport, license, and contract expiries to HR alerts before deployment scheduling.',
            ],
            [
                'title' => 'Vendor prequalification scorecard',
                'description' => 'Use CR, VAT, document status, safety compliance, and performance rating before assigning subcontracted work.',
            ],
            [
                'title' => 'Client work-order SLA board',
                'description' => 'Segment open requests by client, site, urgency, and contract value for faster operational escalation.',
            ],
            [
                'title' => 'AI-assisted management summaries',
                'description' => 'Generate internal-only weekly summaries for manpower readiness, payroll exceptions, expiring documents, and revenue risk.',
            ],
        ];
    }

    protected function adminPanelCoverage(): array
    {
        $admin = Auth::guard('admin')->user();

        return collect(AdminPermissions::menuGroups())
            ->map(function (array $items, string $group) use ($admin) {
                $modules = collect($items)
                    ->map(function (array $item) use ($admin) {
                        $route = (string) ($item['route'] ?? '');
                        $permissions = (array) ($item['permissions'] ?? []);
                        $routeAvailable = $route !== '' && Route::has($route);
                        $canOpen = $routeAvailable && AdminPermissions::canAny($admin, $permissions);

                        return [
                            'label' => (string) ($item['label'] ?? 'Admin module'),
                            'route' => $route,
                            'icon' => (string) ($item['icon'] ?? 'fa-circle-dot'),
                            'route_available' => $routeAvailable,
                            'can_open' => $canOpen,
                            'permissions' => $permissions,
                        ];
                    })
                    ->values();

                return [
                    'group' => $group,
                    'total' => $modules->count(),
                    'available' => $modules->where('route_available', true)->count(),
                    'permitted' => $modules->where('can_open', true)->count(),
                    'modules' => $modules->all(),
                ];
            })
            ->values()
            ->all();
    }

    protected function erpExpansionPlan(array $metrics): array
    {
        return [
            [
                'title' => 'Operations SLA Board',
                'status' => ((int) ($metrics['open_requests'] ?? 0)) > 0 ? 'Ready to build' : 'Planning',
                'priority' => 'High',
                'detail' => 'Convert open service requests and work orders into a client-by-client escalation board with owner, due date, and response status.',
                'route' => 'backend_Erp_Clients_Index',
                'permission' => 'erp_clients.view',
            ],
            [
                'title' => 'Workforce Deployment Matrix',
                'status' => ((int) ($metrics['active_employees'] ?? 0)) > 0 ? 'Ready to build' : 'Planning',
                'priority' => 'High',
                'detail' => 'Show employee availability by department, site, attendance status, leave balance, and contract end risk.',
                'route' => 'backend_Erp_Employees_Index',
                'permission' => 'erp_employees.view',
            ],
            [
                'title' => 'Compliance Renewal Command',
                'status' => ((int) ($metrics['expiring_documents'] ?? 0)) > 0 ? 'Needs review' : 'Monitoring',
                'priority' => 'Critical',
                'detail' => 'Group Iqama, passport, work permit, insurance, medical, and client contract renewals by owner type and due window.',
                'route' => 'backend_Erp_Documents_Index',
                'permission' => 'erp_documents.view',
            ],
            [
                'title' => 'Maintenance Tickets',
                'status' => 'Planning only',
                'priority' => 'High',
                'detail' => 'Future work-order board for corrective, preventive, and emergency maintenance tickets by client site and owner.',
                'route' => 'backend_Erp_Clients_Index',
                'permission' => 'erp_clients.view',
            ],
            [
                'title' => 'Invoices & Payment Follow-ups',
                'status' => 'Planning only',
                'priority' => 'High',
                'detail' => 'Future finance workflow for invoice status, overdue receivables, collections notes, and client payment follow-up.',
                'route' => 'backend_Erp_Clients_Index',
                'permission' => 'erp_clients.view',
            ],
            [
                'title' => 'Procurement & Material Requests',
                'status' => 'Planning only',
                'priority' => 'Medium',
                'detail' => 'Future purchase request and material issue workflow connected to vendors, jobs, and site operations.',
                'route' => 'backend_Erp_Vendors_Index',
                'permission' => 'erp_vendors.view',
            ],
            [
                'title' => 'Assets, Equipment & HSE Incidents',
                'status' => 'Planning only',
                'priority' => 'Medium',
                'detail' => 'Future asset register, equipment tracking, safety observations, incident reports, and corrective action ownership.',
                'route' => 'backend_Erp_Notifications_Index',
                'permission' => 'erp_notifications.view',
            ],
            [
                'title' => 'Site Intelligence & Visual Evidence',
                'status' => 'Planning only - not connected',
                'priority' => 'Medium',
                'detail' => 'Future evidence attachments for client sites, projects, work orders, and reports. No SkyWatch, satellite, drone, or external imagery connection is active.',
                'route' => 'backend_Erp_Projects_Index',
                'permission' => 'erp_projects.view',
            ],
            [
                'title' => 'Vendor Approval Pipeline',
                'status' => ((int) ($metrics['approved_vendors'] ?? 0)) > 0 ? 'Active' : 'Planning',
                'priority' => 'Medium',
                'detail' => 'Link approved vendor registrations, document verification, performance rating, and renewal status into one supplier readiness queue.',
                'route' => 'backend_Erp_Vendors_Index',
                'permission' => 'erp_vendors.view',
            ],
            [
                'title' => 'Payroll Exception Review',
                'status' => 'Planning',
                'priority' => 'Medium',
                'detail' => 'Highlight pending, hold, deduction-heavy, or missing payroll records before approval and payment.',
                'route' => 'backend_Erp_Payroll_Index',
                'permission' => 'erp_payroll.view',
            ],
            [
                'title' => 'Admin-to-ERP Sync Map',
                'status' => 'Planning',
                'priority' => 'High',
                'detail' => 'Map leads, service bookings, vendor registrations, career applications, users, and page sections to the ERP records they should support.',
                'route' => 'backend_Automation_Center_Index',
                'permission' => 'automation_center.view',
            ],
            [
                'title' => 'Project & Contract Visibility',
                'status' => ((int) ($metrics['active_projects'] ?? 0)) > 0 ? 'Active' : 'Planning',
                'priority' => 'Medium',
                'detail' => 'Review existing project and contract-facing proof without creating duplicate public project records or changing SEO fields.',
                'route' => 'backend_Erp_Projects_Index',
                'permission' => 'erp_projects.view',
            ],
        ];
    }

    protected function employeeLookup(array $config): array
    {
        if (!in_array($config['route_module'], ['attendance', 'payroll'], true) || !$this->tableExists('psfm_employees')) {
            return [];
        }

        $includeSalary = $config['route_module'] === 'payroll';

        return PsfmEmployee::query()
            ->select(['employee_id', 'full_name', 'department', 'salary', 'location', 'status'])
            ->whereNotNull('employee_id')
            ->orderBy('employee_id')
            ->limit(500)
            ->get()
            ->mapWithKeys(fn (PsfmEmployee $employee) => [
                $employee->employee_id => [
                    'employee_name' => $employee->full_name,
                    'department' => $employee->department,
                    'location' => $employee->location,
                    'basic_salary' => $includeSalary ? $employee->salary : null,
                    'status' => $employee->status,
                ],
            ])
            ->all();
    }

    protected function findEmployeeByCode(mixed $employeeCode): ?PsfmEmployee
    {
        $employeeCode = trim((string) $employeeCode);

        if ($employeeCode === '' || !$this->tableExists('psfm_employees')) {
            return null;
        }

        return PsfmEmployee::where('employee_id', $employeeCode)->first();
    }

    protected function monthlyRevenue(): float
    {
        if (!$this->tableExists('psfm_erp_clients')) {
            return 0;
        }

        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        return (float) PsfmErpClient::where('contract_status', 'active')
            ->where(function (Builder $query) use ($monthStart, $monthEnd) {
                $query->whereNull('contract_start_date')
                    ->orWhereDate('contract_start_date', '<=', $monthEnd);
            })
            ->where(function (Builder $query) use ($monthStart) {
                $query->whereNull('contract_end_date')
                    ->orWhereDate('contract_end_date', '>=', $monthStart);
            })
            ->sum('contract_value');
    }

    protected function openRequests(): int
    {
        if (!$this->tableExists('psfm_erp_clients')) {
            return 0;
        }

        return (int) PsfmErpClient::sum('open_service_requests') + (int) PsfmErpClient::sum('open_work_orders');
    }

    protected function deployedStaff(): int
    {
        if (!$this->tableExists('psfm_employees')) {
            return 0;
        }

        return PsfmEmployee::where('status', 'active')
            ->whereNotNull('location')
            ->where('location', '<>', '')
            ->count();
    }

    protected function attendanceCountForToday(array $statuses): int
    {
        if (!$this->tableExists('psfm_attendance_records')) {
            return 0;
        }

        return PsfmAttendanceRecord::whereDate('work_date', today())
            ->whereIn('attendance_status', $statuses)
            ->count();
    }

    protected function pendingApprovals(): int
    {
        $pending = 0;

        if ($this->tableExists('psfm_vendors')) {
            $pending += PsfmVendor::where('verification_status', 'pending')->count();
        }

        if ($this->tableExists('psfm_payroll_runs')) {
            $pending += PsfmPayrollRun::whereIn('payment_status', ['pending', 'hold'])->count();
        }

        if ($this->tableExists('psfm_compliance_documents')) {
            $pending += PsfmComplianceDocument::whereIn('status', ['pending', 'renewal_due'])->count();
        }

        if ($this->tableExists('psfm_operations_notifications')) {
            $pending += PsfmOperationsNotification::whereIn('status', ['open', 'in_progress'])
                ->whereIn('priority', ['high', 'urgent'])
                ->count();
        }

        return (int) $pending;
    }

    protected function countTable(string $table): int
    {
        return $this->tableExists($table) ? (int) \DB::table($table)->count() : 0;
    }

    protected function countWhere(string $table, string $model, string $field, string $value): int
    {
        return $this->tableExists($table) ? (int) $model::where($field, $value)->count() : 0;
    }

    protected function tableExists(string $table): bool
    {
        return Schema::hasTable($table);
    }

    protected function guardTable(string $table): void
    {
        abort_unless($this->tableExists($table), 503, 'ERP database tables are not migrated yet.');
    }
}
