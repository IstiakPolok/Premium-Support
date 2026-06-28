<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    private const BLOG_INDEX_CACHE_SECONDS = 600;

    public function frontend_Blog_Index()
    {
        # Page Name
        $pageName = "Blog";

        # All blogs
        $page = max(1, (int) request()->query('page', 1));
        $blogPage = Cache::remember(
            "psfm.blog.index.rows.page.{$page}",
            self::BLOG_INDEX_CACHE_SECONDS,
            function () use ($page) {
                $paginator = Blog::where('status', 1)->latest('id')->paginate(12, ['*'], 'page', $page);

                return [
                    'items' => $paginator->getCollection(),
                    'total' => $paginator->total(),
                    'per_page' => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                ];
            }
        );
        $blogs = new LengthAwarePaginator(
            $blogPage['items'],
            $blogPage['total'],
            $blogPage['per_page'],
            $page,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
        $blogs->withQueryString();

        return view('frontend.blog.index', compact(
            'pageName',
            'blogs',
        ));
    }

    public function frontend_Blog_Single($slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 1)->first();
        $matchedArabicSlug = false;

        if (!$blog && Schema::hasColumn('blogs', 'slug_ar')) {
            $blog = Blog::where('slug_ar', $slug)->where('status', 1)->first();
            $matchedArabicSlug = (bool) $blog;
        }

        if (!$blog) {
            return redirect()->route('frontend_Blog_Index')->with('error_message', 'Blog not found.');
        }

        if ($matchedArabicSlug && !$blog->shouldExposeLocale('ar') && $blog->shouldExposeLocale('en')) {
            return redirect()->to($blog->publicUrl('en'));
        }

        if (!$matchedArabicSlug && !$blog->shouldExposeLocale('en') && $blog->shouldExposeLocale('ar')) {
            return redirect()->to($blog->publicUrl('ar'));
        }

        if ($matchedArabicSlug) {
            app()->setLocale('ar');
            session(['site_locale' => 'ar']);
            view()->share('currentLocale', 'ar');
            view()->share('isRtl', true);
        }

        # Related blogs
        $blogs = Blog::where('status', 1)->latest('id')->paginate(9);

        # Blog Single Page Name
        $pageName = $blog->localized('title');
        $relatedServices = $this->relatedServicesForBlog($blog);
        $relatedLocationPages = $this->relatedLocationPagesForBlog($blog);

        return view('frontend.blog.single', compact(
            'pageName',
            'blog',
            'blogs',
            'relatedServices',
            'relatedLocationPages',
        ));
    }

    protected function relatedServicesForBlog(Blog $blog): Collection
    {
        $content = Str::lower(strip_tags(implode(' ', [
            $blog->title,
            $blog->sort_description,
            $blog->description,
            $blog->meta_title,
            $blog->meta_description,
            $blog->meta_keywords,
        ])));

        $keywordMap = [
            'facilities-management' => ['facility', 'facilities', 'fm', 'property', 'building', 'maintenance'],
            'manpower-supply-services' => ['manpower', 'labour', 'labor', 'workforce', 'staffing', 'staff'],
            'specialized-cleaning-services' => ['cleaning', 'janitorial', 'hygiene', 'sanitation'],
            'soft-services-housekeeping' => ['housekeeping', 'soft service', 'hospitality', 'hotel'],
            'maintenance-operation-services' => ['hvac', 'ac ', 'air conditioning', 'maintenance', 'operation'],
            'mep-contracting' => ['mep', 'electrical', 'plumbing', 'mechanical'],
            'civil-construction' => ['civil', 'construction', 'fit-out', 'contracting'],
            'industrial-services' => ['industrial', 'warehouse', 'logistics', 'factory', 'plant'],
            'loading-unloading-labour-ksa' => ['loading', 'unloading', 'material handling'],
            'warehouse-logistics-manpower' => ['warehouse', 'logistics', 'distribution'],
            'event-management' => ['event', 'events'],
            'regarding-garments' => ['uniform', 'workwear', 'garment'],
            'carpet-cleaning' => ['carpet', 'upholstery', 'rug'],
            'recruitment' => ['recruitment', 'hiring', 'sourcing'],
        ];

        $matchedSlugs = collect($keywordMap)
            ->filter(fn (array $keywords) => collect($keywords)->contains(fn (string $keyword) => Str::contains($content, $keyword)))
            ->keys()
            ->take(4)
            ->values();

        if ($matchedSlugs->isEmpty()) {
            $matchedSlugs = collect(['facilities-management', 'manpower-supply-services', 'specialized-cleaning-services']);
        }

        $services = Service::publiclyVisible()
            ->whereIn('slug', $matchedSlugs)
            ->get()
            ->keyBy('slug');

        return $matchedSlugs
            ->map(fn (string $slug) => $services->get($slug))
            ->filter()
            ->values();
    }

    protected function relatedLocationPagesForBlog(Blog $blog): Collection
    {
        $content = Str::lower(strip_tags(implode(' ', [
            $blog->title,
            $blog->sort_description,
            $blog->description,
            $blog->meta_title,
            $blog->meta_description,
            $blog->meta_keywords,
        ])));

        $localSeoPages = collect(config('psfm_seo.local_seo_pages', []));
        $priority = [
            'jeddah' => ['jeddah'],
            'riyadh' => ['riyadh'],
            'dammam' => ['dammam', 'khobar', 'eastern'],
            'jubail' => ['jubail', 'industrial'],
            'saudi-arabia' => ['saudi', 'ksa', 'kingdom'],
        ];

        $matched = collect($priority)
            ->filter(fn (array $keywords) => collect($keywords)->contains(fn (string $keyword) => Str::contains($content, $keyword)))
            ->keys();

        $pages = $localSeoPages->filter(function (array $page, string $slug) use ($matched) {
            if ($matched->isEmpty()) {
                return in_array($slug, [
                    'facility-management-company-jeddah',
                    'facility-management-company-riyadh',
                    'facility-management-services-saudi-arabia',
                ], true);
            }

            return $matched->contains(fn (string $locationKeyword) => Str::contains($slug, $locationKeyword));
        })->take(3);

        return $pages->isNotEmpty()
            ? $pages
            : $localSeoPages->only([
                'facility-management-company-jeddah',
                'facility-management-company-riyadh',
                'facility-management-services-saudi-arabia',
            ]);
    }

    public function frontend_Project_Index()
    {
        $pageName = "Project";
        $projects = Project::where('status', 1)->latest('id')->paginate(12);

        return view('frontend.project.index', compact(
            'pageName',
            'projects',
        ));
    }

    public function frontend_Project_Single($project)
    {
        $routeKey = (string) $project;
        $project = Project::where('slug', $routeKey)->where('status', 1)->first();

        if (!$project && ctype_digit($routeKey)) {
            $project = Project::whereKey((int) $routeKey)->where('status', 1)->first();

            if ($project && !empty($project->slug)) {
                return redirect()->route('frontend_Project_Single', $project->slug)->setStatusCode(301);
            }
        }

        if (!$project) {
            return redirect()->route('frontend_Project_Index')->with('error_message', 'Project not found.');
        }

        # Related projects
        $relatedProjects = Project::where('status', 1)->where('id', '!=', $project->id)->latest('id')->paginate(9);

        # Project Single Page Name
        $pageName = $project->title;
        $projectRouteKey = $this->projectPublicRouteKey($project);

        return view('frontend.project.single', compact(
            'pageName',
            'project',
            'projectRouteKey',
            'relatedProjects',
        ));
    }

    protected function projectPublicRouteKey(Project $project): string
    {
        return $project->slug ?: (string) $project->id;
    }
}
