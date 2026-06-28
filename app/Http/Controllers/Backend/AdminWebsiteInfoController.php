<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\AdminImageUpload;
use App\Support\Branding;
use App\Models\WebsiteInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AdminWebsiteInfoController extends Controller
{

    public function backend_Website_Info_Index()
    {
        $websiteinfo = WebsiteInfo::first();
        if (!$websiteinfo) {
            abort(404);
        }
        return view('backend.website-info.index', compact(
            'websiteinfo',
        ));
    }

    public function backend_Website_Info_Update(Request $request)
    {
        try {

            $websiteinfo = WebsiteInfo::first();

            $request->validate([
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'whatsapp_channel' => ['nullable', 'url', 'max:255', function ($attribute, $value, $fail): void {
                    $host = strtolower((string) parse_url($value, PHP_URL_HOST));
                    $path = trim((string) parse_url($value, PHP_URL_PATH), '/');

                    if (!in_array($host, ['whatsapp.com', 'www.whatsapp.com'], true) || !str_starts_with($path, 'channel/')) {
                        $fail('Please enter a valid WhatsApp Channel URL, for example https://whatsapp.com/channel/...');
                    }
                }],
            ]);

            $imageName = $websiteinfo->image ?: 'default.png';

            if ($image = $request->file('image')) {
                $imageName = AdminImageUpload::replace($websiteinfo->image, $image, 'media/about', $request->website_name ?: Branding::displayName());
            }

            $dataToUpdate = [
                'image' => $imageName,
                'website_name' => $request->website_name ?? Branding::displayName(),
                'welcome_message' => $request->welcome_message ?? 'Welcome to ' . Branding::displayName(),
                'language_switcher' => $request->language_switcher ?? null, 
                'custom_css' => $request->custom_css ?? null,
                'custom_js' => $request->custom_js ?? null,

                # Website Info
                'number' => $request->number ?? null,
                'wattsup_number' => $request->wattsup_number ?? null,
                'email' => $request->email ?? null,
                'address' => $request->address ?? null,

                # Experience Info
                'years_of_experience' => $request->years_of_experience ?? null,
                'project_complete' => $request->project_complete ?? null,
                'awards_won' => $request->awards_won ?? null,
                'total_client' => $request->total_client ?? null,
                'happy_client' => $request->happy_client ?? null,
                'total_themes' => $request->total_themes ?? null,
                'total_complete_themes' => $request->total_complete_themes ?? null,
                'experience_description' => $request->experience_description ?? null,

                # Social Media
                'facebook' => $request->facebook ?? null,
                'messenger' => $request->messenger ?? null,
                'instagram' => $request->instagram ?? null,
                'twitter' => $request->twitter ?? null,
                'linkdin' => $request->linkdin ?? null,
                'radit' => $request->radit ?? null,
                'tiktok' => $request->tiktok ?? null,
                'pintarest' => $request->pintarest ?? null,
                'tumblr' => $request->tumblr ?? null,
                'ok_ru' => $request->ok_ru ?? null,
                'dribbble' => $request->dribbble ?? null,
                'fiverr' => $request->fiverr ?? null,
                'upwork' => $request->upwork ?? null,
                'freelancer' => $request->freelancer ?? null,
                'peopleperhour' => $request->peopleperhour ?? null,
                'youtube' => $request->youtube ?? null,
                'sort_descroption' => $request->sort_descroption ?? null,
            ];

            if (Schema::hasColumn('website_infos', 'whatsapp_channel')) {
                $dataToUpdate['whatsapp_channel'] = $request->whatsapp_channel ?: null;
            }

            $websiteinfo->update($dataToUpdate);
            if (!$websiteinfo) {
                abort(404);
            }
            return redirect()->back()->with('success_message', 'WebsiteInfo Update Successfully');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()->with('success_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Website_Info_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        WebsiteInfo::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'WebsiteInfo Status Change Successfully');
    }
}



