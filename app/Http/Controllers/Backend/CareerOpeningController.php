<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CareerOpening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class CareerOpeningController extends Controller
{
    public function backend_Career_Index()
    {
        return $this->renderCareerIndex(CareerOpening::latest('id')->paginate(10));
    }

    public function backend_Career_Active()
    {
        return $this->renderCareerIndex(CareerOpening::where('status', 1)->latest('id')->paginate(10));
    }

    public function backend_Career_Pending()
    {
        return $this->renderCareerIndex(CareerOpening::where('status', 2)->latest('id')->paginate(10));
    }

    public function backend_Career_Drafts()
    {
        return $this->renderCareerIndex(CareerOpening::where('status', 0)->latest('id')->paginate(10));
    }

    public function backend_Career_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $query = $request->input('search');

        $careers = CareerOpening::where('title', 'like', '%' . $query . '%')
            ->orWhere('reference_code', 'like', '%' . $query . '%')
            ->orWhere('department', 'like', '%' . $query . '%')
            ->orWhere('location', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderCareerIndex($careers);
    }

    public function backend_Career_Create()
    {
        return view('backend.careers.create');
    }

    public function backend_Career_Store(Request $request)
    {
        $validated = $this->validatedData($request);
        $validated['image'] = $this->storeCareerImage($request);

        CareerOpening::create($validated);

        return redirect()->route('backend_Career_Index')->with('success_message', 'Career opening has been saved successfully.');
    }

    public function backend_Career_Edit(CareerOpening $career)
    {
        return view('backend.careers.edit', compact('career'));
    }

    public function backend_Career_Update(Request $request, CareerOpening $career)
    {
        $validated = $this->validatedData($request, $career->id);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeCareerImage($request, $career);
        }

        $career->update($validated);

        return redirect()->back()->with('success_message', 'Career opening has been updated successfully.');
    }

    public function backend_Career_Status(Request $request, CareerOpening $career)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['0', '1'])],
        ]);

        $career->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success_message', 'Career opening status has been updated.');
    }

    public function backend_Career_Destory(CareerOpening $career)
    {
        $this->deleteCareerImage($career->image);

        $career->delete();

        return redirect()->back()->with('success_message', 'Career opening has been deleted successfully.');
    }

    private function renderCareerIndex($careers)
    {
        $careerCount = CareerOpening::count();
        $activeCareers = CareerOpening::where('status', 1)->count();
        $pendingCareers = CareerOpening::where('status', 2)->count();
        $draftCareers = CareerOpening::where('status', 0)->count();
        $careerContentIntelligence = $this->careerContentIntelligence($careerCount, $activeCareers, $pendingCareers, $draftCareers);
        $careerContentOptions = $this->careerContentOptions($activeCareers, $pendingCareers, $draftCareers);

        return view('backend.careers.index', compact(
            'careers',
            'careerCount',
            'activeCareers',
            'pendingCareers',
            'draftCareers',
            'careerContentIntelligence',
            'careerContentOptions',
        ));
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $slug = Str::slug((string) $request->input('title'));

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255', 'unique:career_openings,title,' . $ignoreId],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'reference_code' => ['nullable', 'string', 'max:255'],
            'department' => ['required', 'string', 'min:2', 'max:255'],
            'department_ar' => ['nullable', 'string', 'max:255'],
            'location' => ['required', 'string', 'min:2', 'max:255'],
            'location_ar' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'string', 'min:2', 'max:255'],
            'employment_type_ar' => ['nullable', 'string', 'max:255'],
            'experience_level' => ['required', 'string', 'min:2', 'max:255'],
            'experience_level_ar' => ['nullable', 'string', 'max:255'],
            'vacancies' => ['required', 'integer', 'min:1'],
            'summary' => ['required', 'string', 'min:40', 'max:2000'],
            'summary_ar' => ['nullable', 'string', 'max:2000'],
            'responsibilities' => ['required', 'string', 'min:40', 'max:10000'],
            'responsibilities_ar' => ['nullable', 'string', 'max:10000'],
            'requirements' => ['required', 'string', 'min:40', 'max:10000'],
            'requirements_ar' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['0', '1'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'status.in' => 'Career status must be Draft or Active.',
            'image.max' => 'Career image must not be larger than 2 MB.',
            'summary.min' => 'Opening summary should clearly describe the role in at least 40 characters.',
            'responsibilities.min' => 'Key responsibilities should be at least 40 characters.',
            'requirements.min' => 'Core requirements should be at least 40 characters.',
        ]);

        $validated['slug'] = $this->uniqueSlug($slug, $ignoreId);
        $validated['vacancies'] = $validated['vacancies'] ?? 1;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }

    private function storeCareerImage(Request $request, ?CareerOpening $career = null): ?string
    {
        $image = $request->file('image');

        if (!$image || !$image->isValid()) {
            return $career?->image;
        }

        $uploadPath = public_path('uploads/careers');
        if (!File::isDirectory($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $extension = strtolower($image->getClientOriginalExtension());
        $filename = Str::slug($request->input('title', 'career-opening')) . '-' . now()->format('YmdHis') . '-' . Str::random(10) . '.' . $extension;

        $image->move($uploadPath, $filename);

        if ($career) {
            $this->deleteCareerImage($career->image);
        }

        return $filename;
    }

    private function deleteCareerImage(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        $path = public_path('uploads/careers/' . basename($filename));
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = $slug ?: Str::random(10);
        $candidate = $base;
        $counter = 2;

        while (CareerOpening::where('slug', $candidate)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base . '-' . $counter++;
        }

        return $candidate;
    }

    private function careerContentIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Role Library',
                'value' => $total,
                'description' => 'All career openings managed for PSFM recruitment campaigns.',
                'route' => route('backend_Career_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Public Openings',
                'value' => $active,
                'description' => 'Active roles currently allowing public job applications.',
                'route' => route('backend_Career_Active'),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending roles needing HR, department, or Arabic content review.',
                'route' => route('backend_Career_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Openings',
                'value' => $draft,
                'description' => 'Unpublished roles kept in draft until hiring need is approved.',
                'route' => route('backend_Career_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function careerContentOptions(int $active, int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Public recruitment readiness',
                'description' => $active > 0
                    ? 'Public applications are enabled. Keep each active role accurate, current, and aligned with real hiring demand.'
                    : 'No active opening is live. Publish at least one approved role only when PSFM is ready to receive applications.',
            ],
            [
                'title' => 'Role quality review',
                'description' => $pending > 0
                    ? 'Review pending roles for department, location, experience level, responsibilities, requirements, and Arabic readiness.'
                    : 'No pending role review backlog. Keep future openings complete before activation.',
            ],
            [
                'title' => 'Workforce planning control',
                'description' => $draft > 0
                    ? 'Use draft openings for manpower planning and future campaigns; avoid publishing roles without approved vacancies.'
                    : 'Draft pipeline is clean. Add draft roles when planning future manpower needs or recruitment campaigns.',
            ],
        ];
    }
}
