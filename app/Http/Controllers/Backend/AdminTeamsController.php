<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminTeamsController extends Controller
{
    public function backend_Teams_Index()
    {
        $teams = Team::latest('id')->paginate(10);

        return $this->renderTeamIndex($teams);
    }

    public function backend_Teams_Active()
    {
        $teams = Team::where('status', 1)->latest('id')->paginate(10);

        return $this->renderTeamIndex($teams);
    }

    public function backend_Teams_Pending()
    {
        $teams = Team::where('status', 2)->latest('id')->paginate(10);

        return $this->renderTeamIndex($teams);
    }

    public function backend_Teams_Drafts()
    {
        $teams = Team::where('status', 3)->latest('id')->paginate(10);

        return $this->renderTeamIndex($teams);
    }

    public function backend_Teams_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $teams = Team::where('id', 'like', '%' . $query . '%')
            ->orWhere('name', 'like', '%' . $query . '%')
            ->paginate(10);

        return $this->renderTeamIndex($teams);
    }

    private function renderTeamIndex($teams)
    {
        $team = Team::count();
        $active_teams = Team::where('status', 1)->count();
        $pending_teams = Team::where('status', 2)->count();
        $draft_teams = Team::where('status', 0)->count();
        $teamTrustIntelligence = $this->teamTrustIntelligence($team, $active_teams, $pending_teams, $draft_teams);
        $teamTrustOptions = $this->teamTrustOptions($active_teams, $pending_teams, $draft_teams);

        return view('backend.teams.index', compact(
            'teams',
            'team',
            'active_teams',
            'pending_teams',
            'draft_teams',
            'teamTrustIntelligence',
            'teamTrustOptions',
        ));
    }

    private function teamTrustIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Team Library',
                'value' => $total,
                'description' => 'All team profile records managed for leadership and service credibility.',
                'route' => route('backend_Teams_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Published Profiles',
                'value' => $active,
                'description' => 'Active team profiles currently supporting brand trust.',
                'route' => route('backend_Teams_Active'),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending profiles requiring photo, title, biography, or permission review.',
                'route' => route('backend_Teams_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Profiles',
                'value' => $draft,
                'description' => 'Unpublished team profiles kept in draft until approved.',
                'route' => route('backend_Teams_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function teamTrustOptions(int $active, int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Leadership trust quality',
                'description' => 'Team profiles should use approved photos, accurate titles, and professional PSFM wording suitable for GCC clients.',
            ],
            [
                'title' => 'Profile review discipline',
                'description' => $pending > 0
                    ? 'Review pending team profiles for image quality, role accuracy, and public-display permission before activation.'
                    : 'No pending team profiles need review. Keep future team updates approved and brand-consistent.',
            ],
            [
                'title' => 'Sales confidence support',
                'description' => $active > 0
                    ? 'Use active leadership and operations profiles to reinforce proposal confidence where appropriate.'
                    : 'No active team profiles are visible. Add approved leadership or operations profiles when ready.',
            ],
            [
                'title' => 'Draft cleanup',
                'description' => $draft > 0
                    ? 'Clear draft profiles by approving, updating, or removing outdated records after HR/management review.'
                    : 'Draft team profile backlog is clear.',
            ],
        ];
    }

    public function backend_Teams_Create()
    {
        return view('backend.teams.create');
    }

    public function backend_Teams_Store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'name' => ['required', 'min:1', 'max:255'],
            // 'description' => ['required', 'min:1', 'max:20000'],
        ]);

        if ($image = $request->file('image')) {
            $imgPath = 'media/team/';
            $proImage = Str::slug($request->name) . '.' . $image->getClientOriginalExtension();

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
                    # Unsupported format
                    # Handle the error or return a response
                    unlink($imgPath . $proImage); // Delete the uploaded file
                    return redirect()->back()->with('error_message', 'Unsupported image format');
            }

            # Set compression quality
            $quality = 50; # Adjust quality as needed (0 - 100)

            $databadgeImagePath = Str::slug($request->name) . '-' . Branding::fileToken() . '.jpg';
            $compressedImagePath = $imgPath . Str::slug($request->name) . '-' . Branding::fileToken() . '.jpg';
            # Compress the image
            imagejpeg($img, $compressedImagePath, $quality);

            # Delete the original image after compression
            if (file_exists($imgPath . $proImage)) {
                unlink($imgPath . $proImage);
            }
        }

        Team::create([
            'image' => $databadgeImagePath ?? null,
            'name' => $request->name ?? null,
            'slug' => Str::slug($request->name) ?? null,
            'description' => $request->description ?? null,
            'sort_description' => $request->sort_description ?? null,
            'type' => $request->type ?? null,
            'status' => $request->status ?? 1,

            'video_url' => $request->video_url ?? null,
            'meta_title' => $request->meta_title ?? $request->name,
            'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
            'meta_description' => $request->meta_description ?? $request->sort_description,
        ]);

        return redirect()->back()->with('success_message', 'Team Adding Has Been Successfully');
    }

    public function backend_Teams_Edit($id)
    {
        $team = Team::find($id);
        if (!$team) {
            abort(404);
        }

        return view('backend.teams.edit', compact(
            'team',
        ));
    }

    public function backend_Teams_Update(Request $request, Team $team)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
                'name' => ['required', 'min:1', 'max:255'],
                // 'description' => ['required', 'min:1', 'max:20000'],
                // 'status' => ['required', 'min:1', 'max:255'],
            ]);

            $input = $request->all();
            if ($image = $request->file('image')) {
                $deleteOldImage = 'media/team/' . $team->image;
                if (File::exists($deleteOldImage)) {
                    File::delete($deleteOldImage);
                }
                $imgPath = 'media/team/';
                $proImage = Str::slug($request->name) . '.' . $image->getClientOriginalExtension();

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

                $databadgeImagePath = Str::slug($request->name) . '-' . Branding::fileToken() . '.jpg';
                $compressedImagePath = $imgPath . Str::slug($request->name) . '-' . Branding::fileToken() . '.jpg';
                # Compress the image
                imagejpeg($img, $compressedImagePath, $quality);

                # Delete the original image after compression
                if (file_exists($imgPath . $proImage)) {
                    unlink($imgPath . $proImage);
                }
                $input['image'] = $compressedImagePath; # Store the original image name
            } else {
                $existingImage = 'media/team/' . $team->image;
                $newImageName = Str::slug($request->name) . '-' . Branding::fileToken() . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
                if ($team->image !== $newImageName && File::exists($existingImage)) {
                    File::move($existingImage, 'media/team/' . $newImageName);
                }
                $input['image'] = $newImageName;
            }

            $dataToUpdate = [
                // 'image' => $proImage ?? $newImageName,
                'image' => $databadgeImagePath ?? $newImageName,
                'name' => $request->name ?? null,
                'slug' => Str::slug($request->name) ?? null,
                'type' => $request->type ?? null,
                'description' => $request->description ?? null,
                'sort_description' => $request->sort_description ?? null,
                'status' => $request->status ?? 0,

                'video_url' => $request->video_url ?? null,
                'meta_title' => $request->meta_title ?? $request->name,
                'meta_keywords' => $request->meta_keywords ?? $request->sort_description,
                'meta_description' => $request->meta_description ?? $request->sort_description,
            ];

            $value = $team->update($dataToUpdate);
            if (!$team) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'Team Adding Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Teams_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Team::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Team Status Change Successfully');
    }

    public function backend_Teams_Destory($id)
    {
        $team = Team::find($id);
        $excludedBanners = [
            "banner.png",
        ];
        if (!in_array($team->image, $excludedBanners)) {
            $deleteOldImage = 'media/team/' . $team->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }
        $team->delete();
        return redirect()->back()->with('success_message', 'Team Permanently Delete Successfully');
    }
}



