<?php

namespace App\Http\Controllers\WebsiteInfo;

use App\Http\Controllers\Controller;
use App\Models\TermsCondition;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteTermsConditionController extends Controller
{
    public function Website_TermsCondition_Index()
    {
        $privacyPolicy = TermsCondition::first();

        return view('website-info.terms-conditions.index', compact(
            'privacyPolicy',
        ));
    }


    public function Website_TermsCondition_Edit()
    {
        $privacyPolicy = TermsCondition::first();

        if (!$privacyPolicy) {
            abort(404);
        }

        return view('website-info.terms-conditions.edit', compact(
            'privacyPolicy',
        ));
    }

    public function Website_TermsCondition_Update(Request $request)
    {
        try {

            $privacyPolicy = TermsCondition::first();

            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                // 'status' => ['required', 'min:1', 'max:20000'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);

            $input = $request->all();

            // if ($image = $request->file('image')) {
            //     $deleteOldImage = 'media/about/' . $privacyPolicy->image;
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
            //             # Unsupported format
            //             # Handle the error or return a response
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
            //     $existingImage = 'media/about/' . $privacyPolicy->image;
            //     $newImageName = date('YmdHis') . '-psfm' . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
            //     if ($privacyPolicy->image !== $newImageName && File::exists($existingImage)) {
            //         File::move($existingImage, 'media/about/' . $newImageName);
            //     }
            //     $input['image'] = $newImageName;
            // }

            // if ($image = $request->file('image')) {
            //     $deleteOldImage = 'media/about/' . $about->image;
            //     if (File::exists($deleteOldImage)) {
            //         File::delete($deleteOldImage);
            //     }
            //     $imgPath = 'media/about/';
            //     $proImage = date('YmdHis') . "-image-psfm." . $image->getClientOriginalExtension();
            //     $image->move($imgPath, $proImage);
            //     $input['image'] = "$proImage";
            // } else {
            //     unset($input['image']);
            // }

            $dataToUpdate = [
                // 'image' => $proImage,
                'image' => $databadgeImagePath ?? $newImageName ?? 'default.png',
                'description' => $request->description ?? null,
                'title' => $request->title ?? null,
                'video_url' => $request->video_url ?? null,
                'website_url' => $request->website_url ?? null,
                'status' => $request->status ?? 0,
            ];

            $value = $privacyPolicy->update($dataToUpdate);
            if (!$privacyPolicy) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Return Refund Policy Update Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function Website_TermsCondition_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        TermsCondition::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Return Refund Policy Status Change Successfully');
    }
}
