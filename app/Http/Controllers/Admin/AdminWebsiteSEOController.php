<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use App\Models\WebsiteSeo;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminWebsiteSEOController extends Controller
{

    public function backend_Seo_Index()
    {
        $seo = WebsiteSeo::first();
        return view('backend.seo.index', compact(
            'seo',
        ));
    }

    public function backend_Seo_Edit()
    {
        $seo = WebsiteSeo::first();
        if (!$seo) {
            abort(404);
        }
        return view('backend.seo.edit', compact(
            'seo',
        ));
    }

    public function backend_Seo_Update(Request $request)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'title' => ['required', 'min:1', 'max:20000'],
                // 'slug' => ['required', 'min:1', 'max:20000'],
                'description' => ['required', 'min:1', 'max:20000'],
                'keywords' => ['required', 'min:1', 'max:20000'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);
            $seo = WebsiteSeo::first();

            $input = $request->all();

            if ($images = $request->file('image')) {
                if ($seo->image != "imagee.png") {
                    $deleteOldImage = 'media/about/' . $seo->image;
                    if (File::exists($deleteOldImage)) {
                        File::delete($deleteOldImage);
                    }
                }
                $imgPath = 'media/about/';
                $proImage = date('YmdHis') . "-image-" . Branding::fileToken() . "." . $images->getClientOriginalExtension();
                $images->move($imgPath, $proImage);
                $input['image'] = "$proImage";
            } else {
                unset($input['image']);
            }

            $seo->update([
                'image' => $input['image'] ?? $seo->image,
                'title' => $request->title ?? null,
                'slug' => Str::slug($request->title) ?? null,
                'description' => $request->description ?? null,
                'keywords' => $request->keywords ?? null,
                'status' => $request->status ?? 1,
            ]);

            return redirect()->back()->with('success_message', 'SEO Update Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }
}



