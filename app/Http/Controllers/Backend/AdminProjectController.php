<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\AdminImageUpload;
use App\Models\Project;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProjectController extends Controller
{
    public function backend_Project_Index()
    {
        $projects = Project::latest('id')->paginate(10);

        return $this->renderProjectIndex($projects);
    }

    public function backend_Project_Active()
    {
        $projects = Project::where('status', 1)->latest('id')->paginate(10);

        return $this->renderProjectIndex($projects);
    }

    public function backend_Project_Pending()
    {
        $projects = Project::where('status', 2)->latest('id')->paginate(10);

        return $this->renderProjectIndex($projects);
    }

    public function backend_Project_Drafts()
    {
        $projects = Project::where('status', 3)->latest('id')->paginate(10);

        return $this->renderProjectIndex($projects);
    }

    public function backend_Project_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $query = $request->input('search');
        $projects = Project::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderProjectIndex($projects);
    }

    private function renderProjectIndex($projects)
    {
        $project = Project::count();
        $active_projects = Project::where('status', 1)->count();
        $pending_projects = Project::where('status', 2)->count();
        $draft_projects = Project::where('status', 0)->count();
        $projectTrustIntelligence = $this->projectTrustIntelligence($project, $active_projects, $pending_projects, $draft_projects);
        $projectTrustOptions = $this->projectTrustOptions($active_projects, $pending_projects, $draft_projects);

        return view('backend.project.index', compact(
            'projects',
            'project',
            'active_projects',
            'pending_projects',
            'draft_projects',
            'projectTrustIntelligence',
            'projectTrustOptions'
        ));
    }

    private function projectTrustIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Project Library',
                'value' => $total,
                'description' => 'All project records available for capability proof and case-study development.',
                'route' => route('backend_Project_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Published Projects',
                'value' => $active,
                'description' => 'Active project proof currently supporting PSFM commercial credibility.',
                'route' => route('backend_Project_Active'),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending project records needing client, scope, media, or Arabic review.',
                'route' => route('backend_Project_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Projects',
                'value' => $draft,
                'description' => 'Unpublished project proof kept in draft until approved.',
                'route' => route('backend_Project_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function projectTrustOptions(int $active, int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Case-study proof quality',
                'description' => 'Keep project records factual: client type, location, service scope, and outcome wording should be accurate and approved.',
            ],
            [
                'title' => 'Project review pipeline',
                'description' => $pending > 0
                    ? 'Review pending projects for image quality, service relevance, metadata, and safe public claims before activation.'
                    : 'No pending project backlog. Continue validating project details before publishing.',
            ],
            [
                'title' => 'Sales proposal support',
                'description' => $active > 0
                    ? 'Use active projects as proposal proof points for matching sectors such as corporate, retail, hospitality, residential, and project sites.'
                    : 'No active projects are visible. Add approved proof assets to strengthen proposals and tenders.',
            ],
            [
                'title' => 'Draft governance',
                'description' => $draft > 0
                    ? 'Move approved draft projects into active status only after scope and visual proof are confirmed.'
                    : 'Draft project backlog is clear.',
            ],
        ];
    }

    public function backend_Project_Create()
    {
        return view('backend.project.create');
    }

    public function backend_Project_Store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'title' => ['required', 'min:1', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'min:1', 'max:20000'],
            'description_ar' => ['nullable', 'string', 'max:20000'],
            // 'categories' => ['required', 'min:1', 'max:255'],

        ]);

        $imageName = AdminImageUpload::store($request->file('image'), 'media/project', $request->title ?: 'project');

        $project = Project::create([
            'image' => $imageName,
            'title' => $request->title ?? null,
            'title_ar' => $request->title_ar ?? null,
            'slug' => $this->uniqueProjectSlug($request->title),
            'description' => $request->description ?? null,
            'description_ar' => $request->description_ar ?? null,
            'sort_description' => $request->sort_description ?? null,
            'sort_description_ar' => $request->sort_description_ar ?? null,
            'categories' => $request->categories ?? null,
            'categories_ar' => $request->categories_ar ?? null,
            'status' => $request->status ?? 1,

            'video_url' => $request->video_url ?? null,
            'meta_title' => $request->meta_title ?? $request->title,
            'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
            'meta_description' => $request->meta_description ?? $request->sort_description,
            'meta_title_ar' => $request->meta_title_ar ?? $request->title_ar,
            'meta_keywords_ar' => $request->meta_keywords_ar ?? $request->sort_description_ar,
            'meta_description_ar' => $request->meta_description_ar ?? $request->sort_description_ar,
        ]);

        return redirect()->back()->with('success_message', 'Project Adding Has Been Successfully');
    }

    public function backend_Project_Edit($id)
    {
        $project = Project::find($id);
        if (!$project) {
            abort(404);
        }
        return view('backend.project.edit', compact(
            'project',
        ));
    }

    public function backend_Project_Update(Request $request, Project $project)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'title' => ['required', 'min:1', 'max:255'],
                'title_ar' => ['nullable', 'string', 'max:255'],
                'description' => ['required', 'min:1', 'max:20000'],
                'description_ar' => ['nullable', 'string', 'max:20000'],
                // 'categories' => ['required', 'min:1', 'max:255'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);

            $imageName = $project->image;

            if ($image = $request->file('image')) {
                $imageName = AdminImageUpload::replace($project->image, $image, 'media/project', $request->title ?: 'project');
            }

            $dataToUpdate = [
                'image' => $imageName,
                'title' => $request->title ?? null,
                'title_ar' => $request->title_ar ?? null,
                'slug' => $this->uniqueProjectSlug($request->title, $project),
                'description' => $request->description ?? null,
                'description_ar' => $request->description_ar ?? null,
                'sort_description' => $request->sort_description ?? null,
                'sort_description_ar' => $request->sort_description_ar ?? null,
                'categories' => $request->categories ?? null,
                'categories_ar' => $request->categories_ar ?? null,
                'status' => $request->status ?? $project->status,

                'video_url' => $request->video_url ?? null,
                'meta_title' => $request->meta_title ?? $request->title,
                'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
                'meta_description' => $request->meta_description ?? $request->sort_description,
                'meta_title_ar' => $request->meta_title_ar ?? $request->title_ar,
                'meta_keywords_ar' => $request->meta_keywords_ar ?? $request->sort_description_ar,
                'meta_description_ar' => $request->meta_description_ar ?? $request->sort_description_ar,
            ];

            $value = $project->update($dataToUpdate);
            if (!$project) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Project Adding Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Project_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Project::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Project Status Change Successfully');
    }

    public function backend_Project_Destory($id)
    {
        $project = Project::find($id);
        $excludedBanners = [
            "banner.png",
        ];
        if (!in_array($project->image, $excludedBanners)) {
            $deleteOldImage = 'media/project/' . $project->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }
        $project->delete();
        return redirect()->back()->with('success_message', 'Project Permanently Delete Successfully');
    }

    protected function uniqueProjectSlug(?string $title, ?Project $project = null): string
    {
        $baseSlug = Str::slug($title ?: 'psfm-project') ?: 'psfm-project';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Project::where('slug', $slug)
                ->when($project, fn ($query) => $query->whereKeyNot($project->id))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}



