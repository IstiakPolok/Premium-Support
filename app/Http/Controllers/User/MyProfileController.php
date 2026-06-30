<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MyProfileController extends Controller
{

    public function user_My_profile(Request $request)
    {
        $authUser = Auth::user();
        return view('frontend.user.my-profile', compact(
            'authUser',
        ));
    }

    public function user_My_Manage_Profile_Update(Request $request, User $user)
    {
        try {
            $request->validate([
                'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
                // 'username' => ['required', 'string', 'max:255'],
                'name' => ['required', 'string', 'max:255'],
                // 'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
                'email' => [
                    'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore(auth()->user()->id),
                ],
                // 'country' => ['required', 'string', 'max:255'],
                'number' => ['required', 'string', 'max:40', 'regex:/^\+?[0-9\s\-()]{7,24}$/'],
                // 'address' => ['required', 'string', 'max:255'],
                // 'state' => ['required', 'string', 'max:255'],
                // 'zipcode' => ['required', 'string', 'max:255'],
                // 'city' => ['required', 'string', 'max:255'],
            ]);

            $authUser = Auth::user();
            $avatarName = $authUser->avatar ?: 'avatar.png';

            if ($avatar = $request->file('avatar')) {
                if ($authUser->avatar !== "avatar.png") {
                    $deleteOldImage = 'media/profile/' . $authUser->avatar;
                    if (File::exists($deleteOldImage)) {
                        File::delete($deleteOldImage);
                    }
                }
                $imgPath = 'media/profile/';
                $proImage = Str::slug($request->name) . '.' . $avatar->getClientOriginalExtension();

                # Move the original image to the destination folder
                $avatar->move($imgPath, $proImage);

                # Load the original image based on its format
                $imgExtension = strtolower($avatar->getClientOriginalExtension());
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
                $avatarName = $databadgeImagePath;
            }

            $dataToUpdate = [
                'avatar' => $avatarName,
                // 'avatar' => $proImage ?? $newImageName,
                'name' => $request->name,
                'email' => $request->email,
                'number' => $request->number,
            ];

            foreach ([
                'username',
                'organisation_name',
                'country',
                'address',
                'state',
                'zipcode',
                'city',
            ] as $optionalProfileField) {
                if (Schema::hasColumn('users', $optionalProfileField)) {
                    $dataToUpdate[$optionalProfileField] = $request->input($optionalProfileField);
                }
            }

            if (Schema::hasColumn('users', 'preferred_locale')) {
                $dataToUpdate['preferred_locale'] = in_array($request->preferred_locale, ['en', 'ar'], true)
                    ? $request->preferred_locale
                    : ($authUser->preferred_locale ?: 'en');
            }

            $value = $authUser->update($dataToUpdate);
            if (!$authUser) {
                abort(404);
            }

            return redirect()->back()->with('success_message', 'Profile Update Has Been Successfully');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function user_My_Change_Password(Request $request)
    {
        $authUser = Auth::user();

        return view('frontend.user.my-change-password', compact(
            'authUser',
        ));
    }

    public function user_My_Change_Password_Update(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user(); # Retrieve the authenticated user

        if (!Hash::check($request->input('current_password'), $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The provided current password is incorrect.'],
            ]);
        }

        $user->password = Hash::make($request->input('password'));
        $user->password_confirmation = null;
        if (Schema::hasColumn('users', 'password_changed_at')) {
            $user->password_changed_at = now();
        }
        $user->save();

        return redirect()->back()->with('success_message', 'Password updated successfully.');
    }


}



