<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\AdminImageUpload;
use Illuminate\Support\Facades\File;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBannersController extends Controller
{
    public function backend_Banners_Index()
    {
        $banners = Banner::latest('id')->paginate(10);

        return $this->renderBannerIndex($banners);
    }

    public function backend_Banners_Active()
    {
        $banners = Banner::where('status', 1)->latest('id')->paginate(10);

        return $this->renderBannerIndex($banners);
    }

    public function backend_Banners_Pending()
    {
        $banners = Banner::where('status', 2)->latest('id')->paginate(10);

        return $this->renderBannerIndex($banners);
    }

    public function backend_Banners_Drafts()
    {
        $banners = Banner::where('status', 3)->latest('id')->paginate(10);

        return $this->renderBannerIndex($banners);
    }

    public function backend_Banners_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $query = $request->input('search');
        $banners = Banner::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderBannerIndex($banners);
    }

    private function renderBannerIndex($banners)
    {
        $banner = Banner::count();
        $active_banners = Banner::where('status', 1)->count();
        $pending_banners = Banner::where('status', 2)->count();
        $draft_banners = Banner::where('status', 0)->count();
        $bannerIntelligence = $this->bannerIntelligence($banner, $active_banners, $pending_banners, $draft_banners);
        $bannerOptions = $this->bannerOptions($active_banners, $pending_banners, $draft_banners);

        return view('backend.banners.index', compact(
            'banners',
            'banner',
            'active_banners',
            'pending_banners',
            'draft_banners',
            'bannerIntelligence',
            'bannerOptions'
        ));
    }

    private function bannerIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Banner Library',
                'value' => $total,
                'description' => 'All banner assets available for homepage and campaign presentation.',
                'route' => route('backend_Banners_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Active Banners',
                'value' => $active,
                'description' => 'Published visual assets currently supporting public conversion.',
                'route' => route('backend_Banners_Active'),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending banners needing copy, image, CTA, or mobile-fit review.',
                'route' => route('backend_Banners_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Banners',
                'value' => $draft,
                'description' => 'Unpublished visual assets kept in draft until approved.',
                'route' => route('backend_Banners_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function bannerOptions(int $active, int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Hero asset quality',
                'description' => 'Keep banner images sharp, compressed, brand-aligned, and suitable for both desktop and mobile first screens.',
            ],
            [
                'title' => 'CTA and claim review',
                'description' => $pending > 0
                    ? 'Review pending banners for safe claims, clear CTA intent, and service relevance before activation.'
                    : 'No pending banner review backlog. Keep future banners aligned with PSFM conversion priorities.',
            ],
            [
                'title' => 'Visual rotation control',
                'description' => $active > 0
                    ? 'Keep active banners limited to the strongest corporate, service, manpower, and maintenance messages.'
                    : 'No active banners are visible. Activate only approved hero assets.',
            ],
            [
                'title' => 'Draft cleanup',
                'description' => $draft > 0
                    ? 'Approve, update, or remove draft banners after checking image fit and message quality.'
                    : 'Draft banner backlog is clear.',
            ],
        ];
    }

    public function backend_Banners_Create()
    {
        return view('backend.banners.create');
    }

    public function backend_Banners_Store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            // 'title' => ['required', 'min:1', 'max:255'],
            // 'description' => ['required', 'min:1', 'max:20000'],
            // 'categories' => ['required', 'min:1', 'max:255'],

        ]);

        $imageName = $request->hasFile('image')
            ? AdminImageUpload::store($request->file('image'), 'media/banner', $request->title ?: 'banner')
            : null;

        $banner = Banner::create([
            'image' => $imageName,
            'title' => $request->title ?? null,
            'slug' => Str::slug($request->title) ?? null,
            // 'description' => $request->description ?? null,
            'sort_description' => $request->sort_description ?? null,
            // 'categories' => $request->categories ?? null,
            'status' => $request->status ?? 1,

            // 'video_url' => $request->video_url ?? null,
            // 'meta_title' => $request->meta_title ?? $request->title,
            // 'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
            // 'meta_description' => $request->meta_description ?? $request->sort_description,
        ]);

        return redirect()->back()->with('success_message', 'Banner Adding Has Been Successfully');
    }

    public function backend_Banners_Edit($id)
    {
        $banner = Banner::find($id);
        if (!$banner) {
            abort(404);
        }
        return view('backend.banners.edit', compact(
            'banner',
        ));
    }

    public function backend_Banners_Update(Request $request, Banner $banner)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                // 'title' => ['required', 'min:1', 'max:255'],
                // 'description' => ['required', 'min:1', 'max:20000'],
                // 'categories' => ['required', 'min:1', 'max:255'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);

            $imageName = $banner->image;

            if ($image = $request->file('image')) {
                $imageName = AdminImageUpload::replace($banner->image, $image, 'media/banner', $request->title ?: 'banner');
            }

            $dataToUpdate = [
                'image' => $imageName,
                'title' => $request->title ?? null,
                'slug' => Str::slug($request->title) ?? null,
                // 'description' => $request->description ?? null,
                'sort_description' => $request->sort_description ?? null,
                // 'categories' => $request->categories ?? null,
                'status' => $request->status ?? 0,

                // 'video_url' => $request->video_url ?? null,
                // 'meta_title' => $request->meta_title ?? $request->title,
                // 'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
                // 'meta_description' => $request->meta_description ?? $request->sort_description,
            ];

            $value = $banner->update($dataToUpdate);
            if (!$banner) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Banner Update Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Banners_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Banner::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Banner Status Change Successfully');
    }

    public function backend_Banners_Destory($id)
    {
        $banner = Banner::find($id);
        $excludedBanners = [
            "banner.png",
        ];
        if (!in_array($banner->image, $excludedBanners)) {
            $deleteOldImage = 'media/banner/' . $banner->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }
        $banner->delete();
        return redirect()->back()->with('success_message', 'Banner Permanently Delete Successfully');
    }
}



