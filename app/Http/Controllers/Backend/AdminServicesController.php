<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\AdminImageUpload;
use App\Support\Branding;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\Admin;
use App\Support\LeadFollowUp;
use App\Support\LeadStatus;
use App\Models\WebsiteInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminServicesController extends Controller
{
    public function backend_Services_Index()
    {
        $services = Service::latest('id')->paginate(10);

        return $this->renderServicesIndex($services);
    }

    public function backend_Services_Active()
    {
        $services = Service::where('status', 1)->latest('id')->paginate(10);

        return $this->renderServicesIndex($services);
    }

    public function backend_Services_Pending()
    {
        $services = Service::where('status', 2)->latest('id')->paginate(10);

        return $this->renderServicesIndex($services);
    }

    public function backend_Services_Drafts()
    {
        $services = Service::where('status', 0)->latest('id')->paginate(10);

        return $this->renderServicesIndex($services);
    }

    public function backend_Services_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $services = Service::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderServicesIndex($services);
    }

    private function renderServicesIndex($services)
    {
        $service = Service::count();
        $active_services = Service::where('status', 1)->count();
        $pending_services = Service::where('status', 2)->count();
        $draft_services = Service::where('status', 0)->count();
        $serviceContentIntelligence = $this->serviceContentIntelligence($service, $active_services, $pending_services, $draft_services);
        $serviceContentOptions = $this->serviceContentOptions($pending_services, $draft_services);
        $serviceContentHealth = $this->serviceContentHealth();

        return view('backend.services.index', compact(
            'services',
            'service',
            'active_services',
            'pending_services',
            'draft_services',
            'serviceContentIntelligence',
            'serviceContentOptions',
            'serviceContentHealth',
        ));
    }

    public function backend_Services_Create()
    {
        return view('backend.services.create');
    }

    public function backend_Services_Store(Request $request)
    {
        $request->validate([
            'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
            'title' => ['required', 'min:1', 'max:255', 'unique:' . Service::class],
            // 'sort_description' => ['required', 'min:1', 'max:500'],
            // 'video_url' => ['required', 'min:1', 'max:500'],
            // 'description' => ['required', 'min:1', 'max:20000'],
            // 'categories' => ['required', 'min:1', 'max:255'],
        ]);

        $proImage = $request->hasFile('image')
            ? AdminImageUpload::store($request->file('image'), 'media/service', $request->title ?: 'service')
            : 'default.png';

        Service::create([
            'image' => $proImage ?? 'default.png',
            'title' => $request->title ?? null,
            'slug' => Str::slug($request->title) ?? null,
            'sort_description' => $request->sort_description ?? null,
            'description' => $request->description ?? null,
            'categories' => $request->categories ?? null,
            'status' => $request->status ?? 1,
            'video_url' => $request->video_url ?? null,
            'meta_title' => $request->meta_title ?? $request->title,
            'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
            'meta_description' => $request->meta_description ?? $request->sort_description,
        ]);

        return redirect()->back()->with('success_message', 'Service Adding Has Been Successfully');
    }

    public function backend_Services_Edit($id)
    {
        $service = Service::find($id);
        if (!$service) {
            abort(404);
        }
        return view('backend.services.edit', compact(
            'service',
        ));
    }

    public function backend_Services_Update(Request $request, Service $service)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
                'title' => ['required', 'min:1', 'max:255', 'unique:services,title,' . $service->id],
                // 'sort_description' => ['required', 'min:1', 'max:500'],
                // 'video_url' => ['required', 'min:1', 'max:500'],
                // 'description' => ['required', 'min:1', 'max:20000'],
                // 'categories' => ['required', 'min:1', 'max:255'],
            ]);

            $input = $request->all();

            # Update Existing Image
            if ($image = $request->file('image')) {
                $input['image'] = AdminImageUpload::replace($service->image, $image, 'media/service', $request->title ?: 'service', ['default.png', 'banner.png']);
            } else {
                # Preserve the old image if no new image is uploaded
                $input['image'] = $service->image;
            }

            $dataToUpdate = [
                'image' => $input['image'],
                'title' => $request->title ?? null,
                'slug' => Str::slug($request->title) ?? null,
                'sort_description' => $request->sort_description ?? null,
                'description' => $request->description ?? null,
                'categories' => $request->categories ?? null,
                'status' => $request->status ?? $service->status,
                'video_url' => $request->video_url ?? null,
                'meta_title' => $request->meta_title ?? $request->title,
                'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
                'meta_description' => $request->meta_description ?? $request->sort_description,
            ];

            $service->update($dataToUpdate);
            if (!$service) {
                abort(404);
            }

            return redirect()->back()->with('success_message', 'Service Update Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Services_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Service::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Service Status Change Successfully');
    }

    public function backend_Services_Destory($id)
    {

        $service = Service::find($id);
        $excludedBanners = [
            "banner.png",
        ];
        if (!in_array($service->image, $excludedBanners)) {
            $deleteOldImage = 'media/service/' . $service->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }
        $service->delete();
        return redirect()->back()->with('success_message', 'Service Permanently Delete Successfully');
    }

    private function serviceContentIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Service Catalog',
                'value' => $total,
                'description' => 'All service records managed inside the PSFM admin catalog.',
                'route' => route('backend_Services_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Published Services',
                'value' => $active,
                'description' => 'Active services available for public conversion and SEO visibility.',
                'route' => route('backend_Services_Active'),
                'tone' => 'bg-success',
            ],
            [
                'label' => 'Needs Review',
                'value' => $pending,
                'description' => 'Pending services requiring content, image, or metadata review before launch.',
                'route' => route('backend_Services_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Services',
                'value' => $draft,
                'description' => 'Draft services kept unpublished until content and SEO readiness are confirmed.',
                'route' => route('backend_Services_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function serviceContentOptions(int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Canonical service discipline',
                'description' => 'Keep one canonical page per service. Avoid duplicate service cards, duplicate slugs, or near-duplicate service names.',
            ],
            [
                'title' => 'SEO and conversion readiness',
                'description' => $pending > 0
                    ? 'Review pending services for high-intent titles, clear CTA wording, internal links, and safe metadata before activation.'
                    : 'Pending service queue is clear. Continue checking metadata, service scope, and CTA clarity before publishing new pages.',
            ],
            [
                'title' => 'Draft launch control',
                'description' => $draft > 0
                    ? 'Use drafts for new service ideas until PSFM can confirm operational readiness and accurate service claims.'
                    : 'No draft service backlog. Add new services only when the business can support the request flow.',
            ],
        ];
    }

    public function backend_Service_Booking_Index(Request $request)
    {
        return $this->renderServiceBookingIndex($this->serviceBookingQuery($request));
    }

    public function backend_Service_Booking_Active(Request $request)
    {
        return $this->renderServiceBookingIndex($this->serviceBookingQuery($request, '1'));
    }

    public function backend_Service_Booking_Pending(Request $request)
    {
        return $this->renderServiceBookingIndex($this->serviceBookingQuery($request, '2'));
    }

    public function backend_Service_Booking_Drafts(Request $request)
    {
        return $this->renderServiceBookingIndex($this->serviceBookingQuery($request, '0'));
    }

    public function backend_Service_Booking_Search(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(array_merge(['all'], array_keys($this->bookingStatusLabels())))],
        ]);

        return $this->renderServiceBookingIndex($this->serviceBookingQuery($request));
    }

    public function backend_Service_Booking_View($id)
    {
        $service = ServiceBooking::with('assignedStaff')->findOrFail($id);
        $statusLabels = $this->bookingStatusLabels();
        $pipelineStageLabels = ServiceBooking::pipelineStageLabels();
        $admins = Admin::orderBy('name')->get(['id', 'name', 'email']);

        return view('backend.services.booking-view', compact(
            'service',
            'statusLabels',
            'pipelineStageLabels',
            'admins',
        ));
    }

    public function backend_Service_Booking_Status(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->bookingStatusLabels()))],
        ]);

        $booking = ServiceBooking::findOrFail($id);
        $payload = [
            'status' => $validated['status'],
        ];

        if (Schema::hasColumn('service_bookings', 'pipeline_stage')) {
            $payload['pipeline_stage'] = ServiceBooking::stageFromStatus($validated['status']);
        }
        if (Schema::hasColumn('service_bookings', 'reviewed_at')) {
            $payload['reviewed_at'] = now();
        }

        $booking->update($payload);

        if (Schema::hasColumn('service_bookings', 'activity_history')) {
            $booking->appendActivity(
                'status',
                'Booking status updated',
                'Status changed to ' . ($this->bookingStatusLabels()[$validated['status']] ?? $validated['status']) . '.',
                ['status' => $validated['status']],
                Auth::guard('admin')->id()
            );
        }

        return redirect()->back()->with('success_message', 'Service booking status updated successfully.');
    }

    public function backend_Service_Booking_Workflow(Request $request, $id)
    {
        $validated = $request->validate([
            'pipeline_stage' => ['required', Rule::in(array_keys(ServiceBooking::pipelineStageLabels()))],
            'assigned_staff_id' => ['nullable', 'integer', 'exists:admins,id'],
            'follow_up_date' => ['nullable', 'date'],
            'internal_notes' => ['nullable', 'string', 'max:10000'],
        ]);

        $booking = ServiceBooking::findOrFail($id);
        $payload = [];

        foreach (['pipeline_stage', 'assigned_staff_id', 'follow_up_date', 'internal_notes'] as $field) {
            if (Schema::hasColumn('service_bookings', $field)) {
                $payload[$field] = $validated[$field] ?? null;
            }
        }

        if (Schema::hasColumn('service_bookings', 'reviewed_at')) {
            $payload['reviewed_at'] = now();
        }

        $booking->update($payload);

        if (Schema::hasColumn('service_bookings', 'activity_history')) {
            $booking->appendActivity(
                'workflow',
                'Booking workflow updated',
                'Pipeline, assignment or review notes were updated.',
                array_intersect_key($payload, array_flip(['pipeline_stage', 'assigned_staff_id', 'follow_up_date'])),
                Auth::guard('admin')->id()
            );
        }

        return redirect()->back()->with('success_message', 'Service booking workflow updated successfully.');
    }

    public function backend_Service_Booking_Destory($id)
    {
        ServiceBooking::findOrFail($id)->delete();

        return redirect()->back()->with('success_message', 'Service booking deleted successfully.');
    }

    public function backend_Service_Booking_Bulk_Action(Request $request)
    {
        $validated = $request->validate([
            'booking_ids' => ['required', 'array', 'min:1'],
            'booking_ids.*' => ['integer', 'exists:service_bookings,id'],
            'bulk_action' => ['required', Rule::in(['mark_spam', 'delete'])],
        ]);

        $query = ServiceBooking::whereIn('id', $validated['booking_ids']);

        if ($validated['bulk_action'] === 'delete') {
            $count = $query->delete();

            return redirect()->back()->with('success_message', "{$count} service booking(s) deleted successfully.");
        }

        $count = $query->update(['status' => '9']);

        return redirect()->back()->with('success_message', "{$count} service booking(s) marked as spam.");
    }

    private function serviceBookingQuery(Request $request, ?string $fixedStatus = null)
    {
        $query = ServiceBooking::with('assignedStaff');

        if ($request->boolean('follow_up')) {
            $query = LeadFollowUp::serviceBookingQuery();
        } elseif ($fixedStatus !== null) {
            $query->where('status', $fixedStatus);
        } elseif ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhere('service_name', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('categories', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->latest('created_at')->latest('id')->paginate(10)->withQueryString();
    }

    private function renderServiceBookingIndex($services)
    {
        $service = ServiceBooking::count();
        $active_services = ServiceBooking::where('status', 1)->count();
        $pending_services = ServiceBooking::where('status', LeadStatus::STATUS_PENDING)->count();
        $draft_services = ServiceBooking::where('status', 0)->count();
        $spam_services = ServiceBooking::where('status', LeadStatus::STATUS_SPAM)->count();
        $followUpServices = LeadFollowUp::serviceBookingQuery()->count();
        $statusLabels = $this->bookingStatusLabels();
        $pipelineStageLabels = ServiceBooking::pipelineStageLabels();
        $leadStatusLabels = LeadStatus::numericLabels();
        $leadStatusCounts = collect($leadStatusLabels)
            ->mapWithKeys(fn ($label, $status) => [$status => ServiceBooking::where('status', $status)->count()])
            ->all();
        $bookingIntelligence = $this->bookingIntelligence(
            $service,
            $pending_services,
            $followUpServices,
            $spam_services
        );
        $bookingAutomationOptions = $this->bookingAutomationOptions(
            $pending_services,
            $followUpServices,
            $spam_services
        );

        return view('backend.services.booking', compact(
            'services',
            'service',
            'active_services',
            'pending_services',
            'draft_services',
            'spam_services',
            'followUpServices',
            'statusLabels',
            'pipelineStageLabels',
            'leadStatusLabels',
            'leadStatusCounts',
            'bookingIntelligence',
            'bookingAutomationOptions',
        ));
    }

    private function bookingStatusLabels(): array
    {
        return LeadStatus::legacyNumericLabels();
    }

    private function bookingIntelligence(int $total, int $pending, int $followUp, int $spam): array
    {
        return [
            [
                'label' => 'Total Requests',
                'value' => $total,
                'description' => 'All service booking requests captured from PSFM forms.',
                'route' => route('backend_Service_Booking_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Needs Review',
                'value' => $pending,
                'description' => 'Pending customer requests that should be qualified and assigned.',
                'route' => route('backend_Service_Booking_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Follow-up Queue',
                'value' => $followUp,
                'description' => 'Older pending requests that need a call, WhatsApp, or quotation update.',
                'route' => route('backend_Service_Booking_Index', ['follow_up' => 1]),
                'tone' => $followUp > 0 ? 'bg-danger' : 'bg-success',
            ],
            [
                'label' => 'Spam Review',
                'value' => $spam,
                'description' => 'Quarantined or spam-marked bookings kept visible for admin review.',
                'route' => route('backend_Service_Booking_Search', ['status' => LeadStatus::STATUS_SPAM]),
                'tone' => $spam > 0 ? 'bg-dark' : 'bg-success',
            ],
        ];
    }

    private function bookingAutomationOptions(int $pending, int $followUp, int $spam): array
    {
        return [
            [
                'title' => 'Booking SLA review',
                'description' => $followUp > 0
                    ? 'Prioritize overdue pending bookings before new intake so high-intent customers are not lost.'
                    : 'Follow-up queue is clear. Keep using status and owner assignment for every new request.',
            ],
            [
                'title' => 'Sales qualification workflow',
                'description' => $pending > 0
                    ? 'Open pending bookings, validate phone/email, assign an owner, and move genuine requests to qualified or quotation flow.'
                    : 'No pending bookings need triage right now. Continue monitoring new submissions by domain source.',
            ],
            [
                'title' => 'Spam quarantine control',
                'description' => $spam > 0
                    ? 'Review spam-marked bookings before deletion. Keep uncertain records quarantined, not permanently removed.'
                    : 'Spam review is clean. Honeypot, CAPTCHA, and duplicate checks remain the first defense layer.',
            ],
        ];
    }

    private function serviceContentHealth(): array
    {
        $services = Service::query()->latest('id')->get();
        $missingDescription = $services->filter(fn (Service $service) => blank($service->description))->count();
        $weakSummary = $services->filter(fn (Service $service) => strlen(strip_tags((string) $service->sort_description)) < 80)->count();
        $weakMetaTitle = $services->filter(fn (Service $service) => strlen((string) $service->meta_title) < 25 || strlen((string) $service->meta_title) > 68)->count();
        $weakMetaDescription = $services->filter(fn (Service $service) => strlen((string) $service->meta_description) < 80 || strlen((string) $service->meta_description) > 170)->count();
        $missingImages = $services->filter(function (Service $service) {
            return blank($service->image) || !File::exists(base_path('media/service/' . $service->image));
        })->count();

        $score = 100
            - min(24, $missingDescription * 4)
            - min(20, $weakSummary * 3)
            - min(18, $weakMetaTitle * 2)
            - min(18, $weakMetaDescription * 2)
            - min(20, $missingImages * 4);

        return [
            'score' => max(0, $score),
            'missing_description' => $missingDescription,
            'weak_summary' => $weakSummary,
            'weak_meta_title' => $weakMetaTitle,
            'weak_meta_description' => $weakMetaDescription,
            'missing_images' => $missingImages,
            'review_items' => $services
                ->filter(fn (Service $service) => blank($service->description) || blank($service->meta_description) || blank($service->sort_description))
                ->take(8)
                ->map(fn (Service $service) => [
                    'id' => $service->id,
                    'title' => $service->title ?: 'Untitled service',
                    'slug' => $service->slug,
                    'edit_url' => route('backend_Services_Edit', $service->id),
                    'recommended_focus' => $this->serviceRecommendedFocus($service),
                ])
                ->values()
                ->all(),
        ];
    }

    private function serviceRecommendedFocus(Service $service): string
    {
        $title = Str::lower((string) $service->title . ' ' . $service->slug . ' ' . $service->categories);

        if (Str::contains($title, ['manpower', 'labour', 'labor', 'worker', 'staff'])) {
            return 'Manpower supply, mobilization, supervision, and Saudi client support.';
        }

        if (Str::contains($title, ['clean', 'housekeeping', 'janitorial'])) {
            return 'Commercial cleaning, housekeeping, hygiene scope, frequency, and facility type.';
        }

        if (Str::contains($title, ['hvac', 'ac', 'mep', 'electrical', 'plumbing', 'maintenance'])) {
            return 'Technical maintenance scope, response path, safety review, and asset/service location.';
        }

        if (Str::contains($title, ['civil', 'renovation', 'contracting', 'construction'])) {
            return 'Civil works, renovation, contracting support, project coordination, and site review.';
        }

        return 'Facility management value, service scope, target sectors, Saudi coverage, and quotation CTA.';
    }
}



