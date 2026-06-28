<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\WebsiteInfo;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BackendClientController extends Controller
{
    public function backend_Client_Index()
    {
        $items = Client::latest('id')->paginate(20);

        return $this->renderClientIndex($items);
    }

    public function backend_Client_Active()
    {
        $items = Client::where('status', 1)->latest('id')->paginate(20);

        return $this->renderClientIndex($items);
    }

    public function backend_Client_Pending()
    {
        $items = Client::where('status', 2)->latest('id')->paginate(20);

        return $this->renderClientIndex($items);
    }

    public function backend_Client_Drafts()
    {
        $items = Client::where('status', 0)->latest('id')->paginate(20);

        return $this->renderClientIndex($items);
    }

    public function backend_Client_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $items = Client::where('id', 'like', '%' . $query . '%')
            ->orWhere('image', 'like', '%' . $query . '%')
            ->paginate(20);

        return $this->renderClientIndex($items);
    }

    private function renderClientIndex($items)
    {
        $itemCount = Client::count();
        $active_Item_Count = Client::where('status', 1)->count();
        $pending_Item_Count = Client::where('status', 2)->count();
        $draft_Item_Count = Client::where('status', 0)->count();
        $clientTrustIntelligence = $this->clientTrustIntelligence($itemCount, $active_Item_Count, $pending_Item_Count, $draft_Item_Count);
        $clientTrustOptions = $this->clientTrustOptions($active_Item_Count, $pending_Item_Count, $draft_Item_Count);

        return view('backend.clients.index', compact(
            'items',
            'itemCount',
            'active_Item_Count',
            'pending_Item_Count',
            'draft_Item_Count',
            'clientTrustIntelligence',
            'clientTrustOptions',
        ));
    }

    private function clientTrustIntelligence(int $total, int $active, int $pending, int $draft): array
    {
        return [
            [
                'label' => 'Client Proof Library',
                'value' => $total,
                'description' => 'All client logo records available for trust-building sections.',
                'route' => route('backend_Client_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Published Clients',
                'value' => $active,
                'description' => 'Active client logos currently supporting PSFM credibility.',
                'route' => route('backend_Client_Active'),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Review Queue',
                'value' => $pending,
                'description' => 'Pending client assets needing brand, link, or permission review.',
                'route' => route('backend_Client_Pending'),
                'tone' => $pending > 0 ? 'bg-warning text-dark' : 'bg-success',
            ],
            [
                'label' => 'Draft Logos',
                'value' => $draft,
                'description' => 'Draft client assets kept unpublished until approved.',
                'route' => route('backend_Client_Drafts'),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
        ];
    }

    private function clientTrustOptions(int $active, int $pending, int $draft): array
    {
        return [
            [
                'title' => 'Client proof safety',
                'description' => 'Publish only approved client logos and links. Avoid implying endorsements, ratings, or certifications that are not documented.',
            ],
            [
                'title' => 'Brand credibility review',
                'description' => $pending > 0
                    ? 'Review pending client assets for logo clarity, valid URL, and permission before activation.'
                    : 'No pending client assets need review. Keep future uploads clean, compressed, and professionally presented.',
            ],
            [
                'title' => 'Sales enablement readiness',
                'description' => $active > 0
                    ? 'Use active client proof in proposals and sales decks where it accurately reflects PSFM experience.'
                    : 'No active client proof is visible. Add verified clients when approved for public display.',
            ],
            [
                'title' => 'Draft cleanup',
                'description' => $draft > 0
                    ? 'Convert approved draft logos to active or remove outdated assets after admin review.'
                    : 'Draft client asset backlog is clear.',
            ],
        ];
    }

    public function backend_Client_Create()
    {
        return view('backend.clients.create');
    }

    public function backend_Client_Store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:12240'],
            'url' => ['required', 'min:1', 'max:255'],
            'status' => ['required', 'min:1', 'max:255'],
        ]);

        # Website Name
        $websiteName = WebsiteInfo::first()->website_name ?? "MaRT";

        # Adding Image
        if ($image = $request->file('image')) {
            $imgPath = 'media/client/';
            $proImage = date('YmdHis') . '-' . Str::slug($websiteName) . '.' . $image->getClientOriginalExtension();
            # Move the original image to the destination folder
            $image->move($imgPath, $proImage);
        }

        Client::create([
            'image' => $proImage ?? 'default.png',
            'url' => $request->url ?? null,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->back()->with('success_message', 'Client Adding Has Been Successfully');
    }

    public function backend_Client_Edit($id)
    {
        $client = Client::find($id);

        # If the product is not found, redirect to 404 page
        if (!$client) {
            abort(404);
        }

        return view('backend.clients.edit', compact(
            'client',
        ));
    }

    public function backend_Client_Update(Request $request, Client $client)
    {
        try {
            $request->validate([
                'image' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:12240'],
                'url' => ['required', 'min:1', 'max:255'],
                'status' => ['required', 'min:1', 'max:255'],
            ]);

            $input = $request->all();

            # Website Name
            $websiteName = WebsiteInfo::first()->website_name ?? "MaRT";

            # Update Existing Image
            if ($image = $request->file('image')) {
                if ($client->image != "default.png") {
                    $deleteOldImage = 'media/client/' . $client->image;
                    if (File::exists($deleteOldImage)) {
                        File::delete($deleteOldImage);
                    }
                }
                $imgPath = 'media/client/';
                $proImage = date('YmdHis') . '-' . Str::slug($websiteName) . '.' . $image->getClientOriginalExtension();
                $image->move($imgPath, $proImage);
                $input['image'] = $proImage;
            } else {
                // Preserve the old image if no new image is uploaded
                $input['image'] = $client->image;
            }

            $dataToUpdate = [
                'image' => $input['image'],
                'url' => $request->url ?? null,
                'status' => $request->status ?? 1,
            ];

            $client->update($dataToUpdate);
            return redirect()->back()->with('success_message', 'Client Update Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Client_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Client::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Client Status Change Successfully');
    }

    public function backend_Client_Destory($id)
    {
        $itemclient = Client::find($id);
        $excludedBanners = [
            "default.png",
        ];
        if (!in_array($itemclient->image, $excludedBanners)) {
            $deleteOldImage = 'media/client/' . $itemclient->image;
            if (File::exists($deleteOldImage)) {
                File::delete($deleteOldImage);
            }
        }

        $itemclient->delete();
        return redirect()->back()->with('success_message', 'Client Permanently Delete Successfully');
    }

    public function backend_Client_Bulk_Delete(Request $request)
    {
        $selectedIds = $request->input('selectedItems', []);

        if (!empty($selectedIds)) {
            foreach ($selectedIds as $id) {
                $itemclient = Client::find($id);

                if ($itemclient) {

                    $excludedBanners = [
                        "default.png",
                    ];
                    if (!in_array($itemclient->image, $excludedBanners)) {
                        $deleteOldImage = 'media/client/' . $itemclient->image;
                        if (File::exists($deleteOldImage)) {
                            File::delete($deleteOldImage);
                        }
                    }

                    # Delete the client
                    $itemclient->delete();
                }
            }

            return redirect()->back()->with('success_message', 'Selected items deleted successfully.');
        }

        return redirect()->back()->with('error_message', 'No items selected for deletion.');
    }
}
