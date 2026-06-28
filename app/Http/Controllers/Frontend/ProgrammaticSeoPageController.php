<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProgrammaticSeoPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProgrammaticSeoPageController extends Controller
{
    public function show(Request $request, string $city, string $service)
    {
        $path = '/' . trim($request->path(), '/');
        $page = $this->publishedPageForPath($path);

        if (!$page && $redirect = $this->legacyServiceRedirect($request, $city, $service)) {
            return $redirect;
        }

        abort_unless($page, 404);

        $matchedArabicPath = Schema::hasColumn('programmatic_seo_pages', 'url_path_ar') && $page->url_path_ar === $path;

        if ($matchedArabicPath && !$page->shouldExposeLocale('ar') && $page->shouldExposeLocale('en')) {
            return redirect()->to($page->publicUrl('en'));
        }

        if (!$matchedArabicPath && !$page->shouldExposeLocale('en') && $page->shouldExposeLocale('ar')) {
            return redirect()->to($page->publicUrl('ar'));
        }

        if ($matchedArabicPath) {
            app()->setLocale('ar');
            session(['site_locale' => 'ar']);
            view()->share('currentLocale', 'ar');
            view()->share('isRtl', true);
        }

        return view('frontend.seo.programmatic-page', compact('page'));
    }

    private function publishedPageForPath(string $path): ?ProgrammaticSeoPage
    {
        return ProgrammaticSeoPage::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('index_status')
                    ->orWhere('index_status', 'not like', '%noindex%');
            })
            ->where(function ($query) use ($path) {
                $query->where('url_path', $path);

                if (Schema::hasColumn('programmatic_seo_pages', 'url_path_en')) {
                    $query->orWhere('url_path_en', $path);
                }

                if (Schema::hasColumn('programmatic_seo_pages', 'url_path_ar')) {
                    $query->orWhere('url_path_ar', $path);
                }
            })
            ->first();
    }

    private function legacyServiceRedirect(Request $request, string $city, string $service): ?\Illuminate\Http\RedirectResponse
    {
        $aliases = [
            'facility-management' => 'facilities-management',
            'facility-management-services' => 'facilities-management',
        ];

        $canonicalService = $aliases[$service] ?? null;

        if (!$canonicalService) {
            return null;
        }

        $queryString = $request->getQueryString();
        $canonicalPath = "/locations/{$city}/{$canonicalService}";

        if ($page = $this->publishedPageForPath($canonicalPath)) {
            $target = $page->publicUrl();
        } else {
            $target = route('frontend_Locations_Single', ['location' => $city], false);
        }

        return redirect($target . ($queryString ? '?' . $queryString : ''), 301);
    }
}
