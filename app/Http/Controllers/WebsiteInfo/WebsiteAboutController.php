<?php

namespace App\Http\Controllers\WebsiteInfo;

use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteAboutController extends Controller
{
    public function Website_About_Index()
    {
        $about = About::first();

        return view('website-info.abouts.index', compact(
            'about',
        ));
    }


    public function Website_About_Edit()
    {
        $about = About::first();

        # If the Item is not found, redirect to 404 page
        if (!$about) {
            abort(404);
        }

        return view('website-info.abouts.edit', compact(
            'about',
        ));
    }

    public function Website_About_Update(Request $request)
    {
        try {

            $about = About::first();

            $request->validate([
                // 'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                // 'status' => ['required', 'min:1', 'max:20000'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);

            // $input = $request->all();

            // if ($image = $request->file('image')) {
            //     $deleteOldImage = 'media/about/' . $about->image;
            //     if (File::exists($deleteOldImage)) {
            //         File::delete($deleteOldImage);
            //     }
            //     $imgPath = 'media/about/';
            //     $proImage = date('YmdHis') . '.' . $image->getClientOriginalExtension();

            //     # Move the original image to the destination folder
            //     $image->move($imgPath, $proImage);

            //     # Load the original image based on its format
            //     $imgExtension = strtolower($image->getClientOriginalExtension());
            //     switch ($imgExtension) {
            //         case 'png':
            //             $img = imagecreatefrompng($imgPath . $proImage);
            //             break;
            //         case 'jpeg':
            //         case 'jpg':
            //             $img = imagecreatefromjpeg($imgPath . $proImage);
            //             break;
            //         case 'gif':
            //             $img = imagecreatefromgif($imgPath . $proImage);
            //             break;
            //         case 'webp':
            //             $img = imagecreatefromwebp($imgPath . $proImage);
            //             break;
            //         default:
            //             // Unsupported format
            //             // Handle the error or return a response
            //             unlink($imgPath . $proImage); // Delete the uploaded file
            //             return redirect()->back()->with('error_message', 'Unsupported image format');
            //     }

            //     # Set compression quality
            //     $quality = 50; # Adjust quality as needed (0 - 100)

            //     $databadgeImagePath = date('YmdHis') . '-' . 'psfm' . '.jpg';
            //     $compressedImagePath = $imgPath . date('YmdHis') . '-' . 'psfm' . '.jpg';
            //     # Compress the image
            //     imagejpeg($img, $compressedImagePath, $quality);

            //     # Delete the original image after compression
            //     if (file_exists($imgPath . $proImage)) {
            //         unlink($imgPath . $proImage);
            //     }
            //     $input['image'] = $compressedImagePath; # Store the original image name
            // } else {
            //     $existingImage = 'media/about/' . $about->image;
            //     $newImageName = date('YmdHis') . '-psfm' . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
            //     if ($about->image !== $newImageName && File::exists($existingImage)) {
            //         File::move($existingImage, 'media/about/' . $newImageName);
            //     }
            //     $input['image'] = $newImageName;
            // }

            $dataToUpdate = [
                // 'image' => $proImage,
                // 'image' => $databadgeImagePath ?? $newImageName ?? 'default.png',
                'description' => $request->description ?? null,
                // 'title' => $request->title ?? null,
                // 'video_url' => $request->video_url ?? null,
                // 'website_url' => $request->website_url ?? null,
                'status' => $request->status ?? 0,
            ];

            $about->update($dataToUpdate);
            if (!$about) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'About Update Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('success_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function Website_About_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        About::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'About Status Change Successfully');
    }
}
