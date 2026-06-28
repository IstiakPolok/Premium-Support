<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use App\Models\Bank;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBankController extends Controller
{
    public function backend_Bank_Index()
    {
        $banks = Bank::paginate(20);
        $bank = Bank::count();
        $active_banks = Bank::where('status', 1)->count();
        $pending_banks = Bank::where('status', 2)->count();
        $draft_banks = Bank::where('status', 0)->count();

        return view('backend.bank.index', compact(
            'banks',
            'bank',
            'active_banks',
            'pending_banks',
            'draft_banks',
        ));
    }

    public function backend_Bank_Active()
    {
        $banks = Bank::where('status', 1)->paginate(20);
        $bank = Bank::count();
        $active_banks = Bank::where('status', 1)->count();
        $pending_banks = Bank::where('status', 2)->count();
        $draft_banks = Bank::where('status', 0)->count();

        return view('backend.bank.index', compact(
            'banks',
            'bank',
            'active_banks',
            'pending_banks',
            'draft_banks',
        ));
    }

    public function backend_Bank_Pending()
    {
        $banks = Bank::where('status', 2)->paginate(20);
        $bank = Bank::count();
        $active_banks = Bank::where('status', 1)->count();
        $pending_banks = Bank::where('status', 2)->count();
        $draft_banks = Bank::where('status', 0)->count();

        return view('backend.bank.index', compact(
            'banks',
            'bank',
            'active_banks',
            'pending_banks',
            'draft_banks',
        ));
    }

    public function backend_Bank_Drafts()
    {
        $banks = Bank::where('status', 0)->paginate(20);
        $bank = Bank::count();
        $active_banks = Bank::where('status', 1)->count();
        $pending_banks = Bank::where('status', 2)->count();
        $draft_banks = Bank::where('status', 0)->count();

        return view('backend.bank.index', compact(
            'banks',
            'bank',
            'active_banks',
            'pending_banks',
            'draft_banks',
        ));
    }

    public function backend_Bank_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $banks = Bank::where('id', 'like', '%' . $query . '%')
            ->orWhere('name', 'like', '%' . $query . '%')
            ->orWhere('account_name', 'like', '%' . $query . '%')
            ->orWhere('account_number', 'like', '%' . $query . '%')
            ->paginate(20);

        $bank = Bank::count();
        $active_banks = Bank::where('status', 1)->count();
        $pending_banks = Bank::where('status', 2)->count();
        $draft_banks = Bank::where('status', 0)->count();

        return view('backend.bank.index', compact(
            'banks',
            'bank',
            'active_banks',
            'pending_banks',
            'draft_banks',
        ));
    }

    public function backend_Bank_Create()
    {
        return view('backend.bank.create');
    }

    public function backend_Bank_Store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'min:1', 'max:255'],
            'account_name' => ['required', 'min:1', 'max:255'],
            'account_number' => ['required', 'min:1', 'max:255'],
            'account_logo' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'status' => ['required', 'min:1', 'max:255'],
        ]);

        if ($image = $request->file('account_logo')) {
            $imgPath = 'media/bank/';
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

        $bank = Bank::create([
            'account_logo' => $databadgeImagePath ?? "default.png",
            'name' => $request->name ?? null,
            'account_name' => $request->account_name ?? null,
            'account_number' => $request->account_number ?? null,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->back()->with('success_message', 'Bank Adding Has Been Successfully');
    }

    public function backend_Bank_Edit($id)
    {
        $bank = Bank::find($id);

        # If the product is not found, redirect to 404 page
        if (!$bank) {
            abort(404);
        }

        return view('backend.bank.edit', compact(
            'bank',
        ));
    }

    public function backend_Bank_Update(Request $request, Bank $bank)
    {
        try {
            $request->validate([
                'name' => ['required', 'min:1', 'max:255'],
                'account_name' => ['required', 'min:1', 'max:255'],
                'account_number' => ['required', 'min:1', 'max:255'],
                'account_logo' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'status' => ['required', 'min:1', 'max:255'],
            ]);

            $input = $request->all();
            if ($image = $request->file('account_logo')) {
                $deleteOldImage = 'media/bank/' . $bank->account_logo;
                if (File::exists($deleteOldImage)) {
                    File::delete($deleteOldImage);
                }
                $imgPath = 'media/bank/';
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
                $input['account_logo'] = $compressedImagePath; # Store the original image name
            } else {
                $existingImage = 'media/bank/' . $bank->account_logo;
                $newImageName = Str::slug($request->name) . '-' . Branding::fileToken() . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
                if ($bank->account_logo !== $newImageName && File::exists($existingImage)) {
                    File::move($existingImage, 'media/bank/' . $newImageName);
                }
                $input['account_logo'] = $newImageName;
            }


            $dataToUpdate = [
                // 'account_logo' => $proImage ?? $newImageName,
                'account_logo' => $databadgeImagePath ?? $newImageName ?? null,
                'name' => $request->name ?? null,
                'account_name' => $request->account_name ?? null,
                'account_number' => $request->account_number ?? null,
                'status' => $request->status ?? 1,
            ];

            $value = $bank->update($dataToUpdate);
            return redirect()->back()->with('success_message', 'Bank Adding Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Bank_Status(Request $request, $id)
    {
        $status = $request->input('status');
        # Perform validation to ensure $status is a valid value (e.g., 1, 2, or 3)
        Bank::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'Bank Status Change Successfully');
    }

    public function backend_Bank_Destory($id)
    {
        $bank = Bank::find($id);
        $deleteOldImage = 'media/bank/' . $bank->account_logo;
        if (File::exists($deleteOldImage)) {
            File::delete($deleteOldImage);
        }
        $bank->delete();
        return redirect()->back()->with('success_message', 'Bank Permanently Delete Successfully');
    }
}



