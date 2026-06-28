<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminReviewController extends Controller
{
    public function backend_Review_Index()
    {
        $reviews = Review::latest('id')->paginate(10);

        return $this->renderReviewIndex($reviews);
    }

    public function backend_Review_Active()
    {
        $reviews = Review::where('status', 1)->latest('id')->paginate(10);

        return $this->renderReviewIndex($reviews);
    }

    public function backend_Review_Pending()
    {
        $reviews = Review::where('status', 2)->latest('id')->paginate(10);

        return $this->renderReviewIndex($reviews);
    }

    public function backend_Review_Drafts()
    {
        $reviews = Review::where('status', 0)->latest('id')->paginate(10);

        return $this->renderReviewIndex($reviews);
    }

    public function backend_Review_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $query = $request->input('search');
        $reviews = Review::where('id', 'like', '%' . $query . '%')
            ->orWhere('title', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderReviewIndex($reviews);
    }

    private function renderReviewIndex($reviews)
    {
        $review = Review::count();
        $active_reviews = Review::where('status', 1)->count();
        $pending_reviews = Review::where('status', 2)->count();
        $draft_reviews = Review::where('status', 0)->count();
        $reviewTrustIntelligence = $this->reviewTrustIntelligence($review, $active_reviews, $pending_reviews, $draft_reviews);
        $reviewTrustOptions = $this->reviewTrustOptions($active_reviews, $pending_reviews, $draft_reviews);

        return view('backend.reviews.index', compact(
            'reviews',
            'review',
            'active_reviews',
            'pending_reviews',
            'draft_reviews',
            'reviewTrustIntelligence',
            'reviewTrustOptions'
        ));
    }

    private function reviewTrustIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Review Library',
                'value' => $total,
                'description' => 'All testimonial and review records managed for trust sections.',
                'route' => route('backend_Review_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Published Reviews',
                'value' => $active,
                'description' => 'Active review proof currently supporting conversion trust.',
                'route' => route('backend_Review_Active'),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending reviews that require source, wording, or permission review.',
                'route' => route('backend_Review_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Reviews',
                'value' => $draft,
                'description' => 'Unpublished testimonial records kept in draft until approved.',
                'route' => route('backend_Review_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function reviewTrustOptions(int $active, int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Review authenticity safety',
                'description' => 'Publish only genuine, approved review content. Do not add fake ratings, invented clients, or unsupported claims.',
            ],
            [
                'title' => 'Trust wording review',
                'description' => $pending > 0
                    ? 'Review pending testimonials for accuracy, permission, language quality, and claim safety before activation.'
                    : 'No pending review backlog. Keep new testimonials factual and professionally worded.',
            ],
            [
                'title' => 'Conversion proof usage',
                'description' => $active > 0
                    ? 'Use active reviews to support relevant service, proposal, and landing-page trust sections.'
                    : 'No active reviews are visible. Add approved testimonials when genuine client feedback is available.',
            ],
            [
                'title' => 'Draft testimonial cleanup',
                'description' => $draft > 0
                    ? 'Approve, rewrite, or archive draft reviews after management review.'
                    : 'Draft review backlog is clear.',
            ],
        ];
    }

    public function backend_Review_Create()
    {
        return view('backend.reviews.create');
    }

    public function backend_Review_Store(Request $request)
    {
        $request->validate([
            'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'title' => ['required', 'min:1', 'max:255', 'unique:' . Review::class],
            'categories' => ['nullable', 'string', 'max:255'],

        ]);

        if ($image = $request->file('image')) {
            $imgPath = 'media/review/';
            $proImage = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();

            // Move the original image to the destination folder
            $image->move($imgPath, $proImage);

            # Load the original image based on its format
            $imgExtension = strtolower($image->getClientOriginalExtension());
            switch ($imgExtension) {
                case 'png':
                    $img = imagecreatefrompng($imgPath . $proImage);
                    break;
                case 'jpeg':
                case 'jpg':
                    $img = imagecreatefromjpeg($imgPath . $proImage);
                    break;
                case 'gif':
                    $img = imagecreatefromgif($imgPath . $proImage);
                    break;
                case 'webp':
                    $img = imagecreatefromwebp($imgPath . $proImage);
                    break;
                default:
                    # Unsupported format
                    # Handle the error or return a response
                    unlink($imgPath . $proImage); // Delete the uploaded file
                    return redirect()->back()->with('error_message', 'Unsupported image format');
            }

            # Set compression quality
            $quality = 50; # Adjust quality as needed (0 - 100)

            $databadgeImagePath = Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
            $compressedImagePath = $imgPath . Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
            # Compress the image
            imagejpeg($img, $compressedImagePath, $quality);

            # Delete the original image after compression
            if (file_exists($imgPath . $proImage)) {
                unlink($imgPath . $proImage);
            }
        }

        Review::create([
            'image' => $databadgeImagePath ?? null,
            'title' => $request->title ?? null,
            'slug' => Str::slug($request->title) ?? null,
            'description' => $request->description ?? null,
            'sort_description' => $request->sort_description ?? null,
            'categories' => $request->categories ?? null,
            'status' => $request->status ?? 1,

            'video_url' => $request->video_url ?? null,
            'meta_title' => $request->meta_title ?? $request->title,
            'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
            'meta_description' => $request->meta_description ?? $request->sort_description,
        ]);

        return redirect()->back()->with('success_message', 'Review Adding Has Been Successfully');
    }

    public function backend_Review_Edit($id)
    {
        $review = Review::find($id);
        if (!$review) {
            abort(404);
        }
        return view('backend.reviews.edit', compact(
            'review',
        ));
    }

    public function backend_Review_Update(Request $request, Review $review)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'title' => ['required', 'min:1', 'max:255', 'unique:reviews,title,' . $review->id],
                'categories' => ['nullable', 'string', 'max:255'],
            ]);

            $input = $request->all();
            if ($image = $request->file('image')) {
                $deleteOldImage = 'media/review/' . $review->image;
                if (File::exists($deleteOldImage)) {
                    File::delete($deleteOldImage);
                }
                $imgPath = 'media/review/';
                $proImage = Str::slug($request->title) . '.' . $image->getClientOriginalExtension();

                # Move the original image to the destination folder
                $image->move($imgPath, $proImage);

                # Load the original image based on its format
                $imgExtension = strtolower($image->getClientOriginalExtension());
                switch ($imgExtension) {
                    case 'png':
                        $img = imagecreatefrompng($imgPath . $proImage);
                        break;
                    case 'jpeg':
                    case 'jpg':
                        $img = imagecreatefromjpeg($imgPath . $proImage);
                        break;
                    case 'gif':
                        $img = imagecreatefromgif($imgPath . $proImage);
                        break;
                    case 'webp':
                        $img = imagecreatefromwebp($imgPath . $proImage);
                        break;
                    default:
                        // Unsupported format
                        // Handle the error or return a response
                        unlink($imgPath . $proImage); // Delete the uploaded file
                        return redirect()->back()->with('error_message', 'Unsupported image format');
                }

                # Set compression quality
                $quality = 50; # Adjust quality as needed (0 - 100)

                $databadgeImagePath = Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
                $compressedImagePath = $imgPath . Str::slug($request->title) . '-' . Branding::fileToken() . '.jpg';
                # Compress the image
                imagejpeg($img, $compressedImagePath, $quality);

                # Delete the original image after compression
                if (file_exists($imgPath . $proImage)) {
                    unlink($imgPath . $proImage);
                }

                $input['image'] = $compressedImagePath; # Store the original image name
            } else {
                $existingImage = 'media/review/' . $review->image;
                $newImageName = Str::slug($request->title) . '-' . Branding::fileToken() . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
                if ($review->image !== $newImageName && File::exists($existingImage)) {
                    File::move($existingImage, 'media/review/' . $newImageName);
                }
                $input['image'] = $newImageName;
            }

            $dataToUpdate = [
                'image' => $databadgeImagePath ?? $newImageName,
                'title' => $request->title ?? null,
                'slug' => Str::slug($request->title) ?? null,
                'description' => $request->description ?? null,
                'sort_description' => $request->sort_description ?? null,
                'categories' => $request->categories ?? null,
                'status' => $request->status ?? 0,

                'video_url' => $request->video_url ?? null,
                'meta_title' => $request->meta_title ?? $request->title,
                'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
                'meta_description' => $request->meta_description ?? $request->sort_description,
            ];

            $review->update($dataToUpdate);
            if (!$review) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Review Adding Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Review_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Review::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Review Status Change Successfully');
    }

    public function backend_Review_Destory($id)
    {
        $review = Review::find($id);
        $excludedBanners = [
            "banner.png",
        ];
        if (!in_array($review->image, $excludedBanners)) {
            $deleteOldImage = 'media/review/' . $review->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }
        $review->delete();
        return redirect()->back()->with('success_message', 'Review Permanently Delete Successfully');
    }
}



