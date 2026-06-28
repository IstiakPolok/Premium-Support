<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\AdminImageUpload;
use App\Support\Branding;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use App\Models\Blog;
use App\Models\SeoAutomationSetting;
use App\Services\PsfmBilingualSeoContentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminBlogsController extends Controller
{
    public function backend_Blogs_Index()
    {
        $blogs = Blog::latest('id')->paginate(10);

        return $this->renderBlogIndex($blogs);
    }

    public function backend_Blogs_Active()
    {
        $blogs = Blog::where('status', 1)->latest('id')->paginate(10);

        return $this->renderBlogIndex($blogs);
    }

    public function backend_Blogs_Pending()
    {
        $blogs = Blog::where('status', 2)->latest('id')->paginate(10);

        return $this->renderBlogIndex($blogs);
    }

    public function backend_Blogs_Drafts()
    {
        $blogs = Blog::where('status', 0)->latest('id')->paginate(10);

        return $this->renderBlogIndex($blogs);
    }

    public function backend_Blogs_Scheduled()
    {
        $blogs = Schema::hasColumn('blogs', 'scheduled_publish_at')
            ? Blog::whereNotNull('scheduled_publish_at')->latest('scheduled_publish_at')->paginate(10)
            : Blog::whereRaw('1 = 0')->paginate(10);

        return $this->renderBlogIndex($blogs);
    }

    public function backend_Blogs_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $query = $request->input('search');
        $blogs = Blog::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderBlogIndex($blogs);
    }

    private function renderBlogIndex($blogs)
    {
        $blog = Blog::count();
        $active_blogs = Blog::where('status', 1)->count();
        $pending_blogs = Blog::where('status', 2)->count();
        $draft_blogs = Blog::where('status', 0)->count();
        $scheduled_blogs = Schema::hasColumn('blogs', 'scheduled_publish_at')
            ? Blog::whereNotNull('scheduled_publish_at')->count()
            : 0;
        $blogContentIntelligence = $this->blogContentIntelligence($blog, $active_blogs, $pending_blogs, $draft_blogs, $scheduled_blogs);
        $blogContentOptions = $this->blogContentOptions($pending_blogs, $draft_blogs);

        return view('backend.blogs.index', compact(
            'blogs',
            'blog',
            'active_blogs',
            'pending_blogs',
            'draft_blogs',
            'scheduled_blogs',
            'blogContentIntelligence',
            'blogContentOptions'
        ));
    }

    public function backend_Blogs_Create()
    {
        return view('backend.blogs.create');
    }

    public function backend_Blogs_Store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'title' => ['required', 'min:1', 'max:255', 'unique:' . Blog::class],
            'title_ar' => ['nullable', 'max:255'],
            'slug_ar' => ['nullable', 'max:255'],
            'description' => ['required', 'min:1', 'max:20000'],
            'description_ar' => ['nullable', 'max:20000'],
            'status' => ['nullable', Rule::in(['0', '1', '2', 0, 1, 2])],
            'scheduled_publish_at' => ['nullable', 'date'],
            'schedule_note' => ['nullable', 'max:1000'],
            // 'categories' => ['required', 'min:1', 'max:255'],

        ]);

        // if ($image = $request->file('image')) {
        //     $imgPath = 'media/blog/';
        //     $proImage = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
        //     # Move the original image to the destination folder
        //     $image->move($imgPath, $proImage);
        //     $img = Image::make($imgPath . $proImage);
        //     $maxFileSize = 100 * 1024;
        //     # Resize Image
        //     $quality = 90;
        //     while (strlen($img->encode('jpg', $quality)) > $maxFileSize && $quality >= 5) {
        //         $quality -= 5;
        //     }
        //     $databadgeImagePath = Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
        //     $compressedImagePath = $imgPath . Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
        //     $img->encode('jpg', $quality)->save($compressedImagePath);
        //     # Delete the original image after compression
        //     if (file_exists($imgPath . $proImage)) {
        //         unlink($imgPath . $proImage);
        //     }
        // }

        // if ($image = $request->file('image')) {
        //     $imgPath = 'media/blog/';
        //     $proImage = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
        //     # Move the original image to the destination folder
        //     $image->move($imgPath, $proImage);
        //     $databadgeImagePath = Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
        //     $compressedImagePath = $imgPath . Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
        // }

        $databadgeImagePath = AdminImageUpload::store($request->file('image'), 'media/blog', $request->title ?: 'blog', 60);

        if ($request->filled('slug_ar') && Schema::hasColumn('blogs', 'slug_ar') && Blog::where('slug_ar', $request->slug_ar)->exists()) {
            return redirect()->back()->with('error_message', 'Arabic blog slug already exists. Please choose a unique Arabic slug.');
        }

        $status = $this->resolvedStatus($request);

        $blog = Blog::create(array_merge([
            'image' => $databadgeImagePath ?? null,
            'title' => $request->title ?? null,
            'title_ar' => $request->title_ar ?? null,
            'slug' => Str::slug($request->title) ?? null,
            'description' => $request->description ?? null,
            'description_ar' => $request->description_ar ?? null,
            'sort_description' => $request->sort_description ?? null,
            'sort_description_ar' => $request->sort_description_ar ?? null,
            'categories' => $request->categories ?? null,
            'status' => $status,

            'video_url' => $request->video_url ?? null,
            'meta_title' => $request->meta_title ?? $request->title,
            'meta_title_ar' => $request->meta_title_ar ?? $request->title_ar,
            'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
            'meta_keywords_ar' => $request->meta_keywords_ar ?? $request->sort_description_ar,
            'meta_description' => $request->meta_description ?? $request->sort_description,
            'meta_description_ar' => $request->meta_description_ar ?? $request->sort_description_ar,
            'focus_keyword' => $request->focus_keyword ?? null,
            'secondary_keywords' => $request->secondary_keywords ?? null,
            'image_alt' => $request->image_alt ?? null,
            'canonical_url' => $request->canonical_url ?? null,
            'og_title' => $request->og_title ?? null,
            'og_description' => $request->og_description ?? null,
            'og_image' => $request->og_image ?? null,
            'twitter_title' => $request->twitter_title ?? null,
            'twitter_description' => $request->twitter_description ?? null,
            'twitter_image' => $request->twitter_image ?? null,
            'schema_json' => $request->schema_json ?? null,
            'meta_robots' => $this->resolvedMetaRobots($request, $status),
            'seo_score' => $request->seo_score ?? null,
        ], $this->scheduleFields($request), $this->bilingualBlogFields($request)));

        return redirect()->back()->with('success_message', 'blog Adding Has Been Successfully');
    }

    public function backend_Blogs_Edit($id)
    {
        $blog = Blog::find($id);
        if (!$blog) {
            abort(404);
        }
        return view('backend.blogs.edit', compact(
            'blog',
        ));
    }

    public function backend_Blogs_Update(Request $request, Blog $blog)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'title' => ['required', 'min:1', 'max:255', 'unique:blogs,title,' . $blog->id],
                'title_ar' => ['nullable', 'max:255'],
                'slug_ar' => ['nullable', 'max:255'],
                'description' => ['required', 'min:1', 'max:20000'],
                'description_ar' => ['nullable', 'max:20000'],
                'status' => ['nullable', Rule::in(['0', '1', '2', 0, 1, 2])],
                'scheduled_publish_at' => ['nullable', 'date'],
                'schedule_note' => ['nullable', 'max:1000'],
                // 'categories' => ['required', 'min:1', 'max:255'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);

            $imageName = $blog->image;

            if ($image = $request->file('image')) {
                $imageName = AdminImageUpload::replace($blog->image, $image, 'media/blog', $request->title ?: 'blog', ['default.png', 'banner.png']);
            }

            if ($request->filled('slug_ar') && Schema::hasColumn('blogs', 'slug_ar') && Blog::where('slug_ar', $request->slug_ar)->whereKeyNot($blog->id)->exists()) {
                return redirect()->back()->with('error_message', 'Arabic blog slug already exists. Please choose a unique Arabic slug.');
            }

            $status = $this->resolvedStatus($request, $blog);

            $dataToUpdate = array_merge([
                'image' => $imageName,
                'title' => $request->title ?? null,
                'title_ar' => $request->title_ar ?? null,
                'slug' => $blog->slug ?: Str::slug($request->title),
                'description' => $request->description ?? null,
                'description_ar' => $request->description_ar ?? null,
                'sort_description' => $request->sort_description ?? null,
                'sort_description_ar' => $request->sort_description_ar ?? null,
                'categories' => $request->categories ?? null,
                'status' => $status,

                'video_url' => $request->video_url ?? null,
                'meta_title' => $request->meta_title ?? $request->title,
                'meta_title_ar' => $request->meta_title_ar ?? $request->title_ar,
                'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
                'meta_keywords_ar' => $request->meta_keywords_ar ?? $request->sort_description_ar,
                'meta_description' => $request->meta_description ?? $request->sort_description,
                'meta_description_ar' => $request->meta_description_ar ?? $request->sort_description_ar,
                'focus_keyword' => $request->focus_keyword ?? null,
                'secondary_keywords' => $request->secondary_keywords ?? null,
                'image_alt' => $request->image_alt ?? null,
                'canonical_url' => $request->canonical_url ?? null,
                'og_title' => $request->og_title ?? null,
                'og_description' => $request->og_description ?? null,
                'og_image' => $request->og_image ?? null,
                'twitter_title' => $request->twitter_title ?? null,
                'twitter_description' => $request->twitter_description ?? null,
                'twitter_image' => $request->twitter_image ?? null,
                'schema_json' => $request->schema_json ?? null,
                'meta_robots' => $this->resolvedMetaRobots($request, $status, $blog),
                'seo_score' => $request->seo_score ?? null,
            ], $this->scheduleFields($request), $this->bilingualBlogFields($request, $blog));

            $value = $blog->update($dataToUpdate);
            if (!$blog) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Blog Adding Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Blogs_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        $blog = Blog::findOrFail($id);
        $metaRobots = ((int) $status === 1) ? ($blog->meta_robots ?: 'index,follow') : 'noindex,follow';

        $data = [
            'status' => $status,
        ];

        if (Schema::hasColumn('blogs', 'meta_robots')) {
            $data['meta_robots'] = $metaRobots;
        }

        $blog->update($data);
        return redirect()->back()->with('success_message', 'Blog Status Change Successfully');
    }

    public function backend_Blogs_Destory($id)
    {
        $blog = Blog::find($id);
        $excludedBanners = [
            "banner.png",
        ];
        if (!in_array($blog->image, $excludedBanners)) {
            $deleteOldImage = 'media/blog/' . $blog->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }
        $blog->delete();
        return redirect()->back()->with('success_message', 'Blog Permanently Delete Successfully');
    }

    private function bilingualBlogFields(Request $request, ?Blog $blog = null): array
    {
        $languageMode = app(PsfmBilingualSeoContentService::class)
            ->normalizeLanguageMode($request->input('language_mode', $blog->language_mode ?? SeoAutomationSetting::LANGUAGE_ENGLISH));
        $slugAr = $request->input('slug_ar');

        if (!$slugAr && $request->filled('title_ar') && (!$blog || $blog->is_generated_draft)) {
            $slugAr = app(PsfmBilingualSeoContentService::class)->slugFor($request->title_ar, 'ar');
        }

        $fields = [
            'language_mode' => $languageMode,
            'slug_ar' => $slugAr,
            'h1' => $request->input('h1'),
            'h1_ar' => $request->input('h1_ar'),
            'focus_keyword_ar' => $request->input('focus_keyword_ar'),
            'secondary_keywords_ar' => $request->input('secondary_keywords_ar'),
            'image_alt_ar' => $request->input('image_alt_ar'),
            'canonical_url_ar' => $request->input('canonical_url_ar'),
            'og_title_ar' => $request->input('og_title_ar'),
            'og_description_ar' => $request->input('og_description_ar'),
            'twitter_title_ar' => $request->input('twitter_title_ar'),
            'twitter_description_ar' => $request->input('twitter_description_ar'),
            'schema_json_ar' => $request->input('schema_json_ar'),
            'seo_score_en' => $request->input('seo_score_en'),
            'seo_score_ar' => $request->input('seo_score_ar'),
        ];

        return collect($fields)
            ->filter(fn ($value, string $column) => Schema::hasColumn('blogs', $column))
            ->all();
    }

    private function scheduleFields(Request $request): array
    {
        $scheduledAt = $request->input('scheduled_publish_at');
        $fields = [
            'scheduled_publish_at' => $scheduledAt ?: null,
            'schedule_status' => $scheduledAt ? 'draft_scheduled_for_review' : null,
            'schedule_note' => $request->input('schedule_note'),
        ];

        return collect($fields)
            ->filter(fn ($value, string $column) => Schema::hasColumn('blogs', $column))
            ->all();
    }

    private function resolvedStatus(Request $request, ?Blog $blog = null): int
    {
        $status = (int) $request->input('status', $blog?->status ?? 0);

        if ($request->filled('scheduled_publish_at') && $status === 1) {
            return 2;
        }

        return in_array($status, [0, 1, 2], true) ? $status : 0;
    }

    private function resolvedMetaRobots(Request $request, int $status, ?Blog $blog = null): string
    {
        if ($status !== 1) {
            return 'noindex,follow';
        }

        if ($request->filled('meta_robots')) {
            return (string) $request->input('meta_robots');
        }

        return $blog?->meta_robots ?: 'index,follow';
    }

    private function blogContentIntelligence(int $total, int $active, int $pending, int $draft, int $scheduled): array
    {
        return [
            [
                'label' => 'Blog Library',
                'value' => $total,
                'description' => 'All blog records available for PSFM thought leadership and SEO support.',
                'route' => route('backend_Blogs_Index'),
                'tone' => 'bg-primary',
                'badge' => 'Library',
            ],
            [
                'label' => 'Published Content',
                'value' => $active,
                'description' => 'Active articles currently supporting authority and search visibility.',
                'route' => route('backend_Blogs_Active'),
                'tone' => 'bg-success',
                'badge' => 'Live',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending articles requiring editorial, SEO, or Arabic readiness review.',
                'route' => route('backend_Blogs_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
                'badge' => 'Review',
            ],
            [
                'label' => 'Draft Pipeline',
                'value' => $draft,
                'description' => 'Draft articles that can be refined before manual publication.',
                'route' => route('backend_Blogs_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
                'badge' => 'Noindex',
            ],
            [
                'label' => 'Scheduled Review',
                'value' => $scheduled,
                'description' => 'Draft or pending posts with a target review date; nothing publishes automatically.',
                'route' => route('backend_Blogs_Scheduled'),
                'tone' => $scheduled > 0 ? 'bg-info' : 'bg-success',
                'badge' => 'Calendar',
            ],
        ];
    }

    private function blogContentOptions(int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Editorial SEO review',
                'description' => $pending > 0
                    ? 'Review pending blogs for service intent, Saudi relevance, internal links, image alt text, and Arabic support before publishing.'
                    : 'No pending articles need review. Keep future content aligned with PSFM service authority and GCC corporate tone.',
            ],
            [
                'title' => 'Draft-to-publish discipline',
                'description' => $draft > 0
                    ? 'Use SEO Automation drafts as review material only; publish manually after title, metadata, and factual checks.'
                    : 'Draft pipeline is clear. Generate new content only from approved PSFM topics and keep public publishing human-reviewed.',
            ],
            [
                'title' => 'Backlink-safe content planning',
                'description' => 'Avoid auto backlink creation. Use review-only partner, supplier, press, and directory outreach recommendations for authority building.',
            ],
        ];
    }
}



