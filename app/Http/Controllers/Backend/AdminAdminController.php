<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use App\Models\Admin;
use App\Models\AdminPermissionAuditLog;
use App\Models\Country;
use App\Support\AdminPermissions;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminAdminController extends Controller
{
    public function backend_Admins_Index()
    {
        $admins = Admin::paginate(20);
        $admin = Admin::count();
        $active_admins = Admin::where('status', 1)->count();
        $pending_admins = Admin::where('status', 2)->count();
        $draft_admins = Admin::where('status', 0)->count();

        return view('backend.admins.index', compact(
            'admins',
            'admin',
            'active_admins',
            'pending_admins',
            'draft_admins',
        ));
    }

    public function backend_Admins_Active()
    {
        $admins = Admin::where('status', 1)->paginate(20);
        $admin = Admin::count();
        $active_admins = Admin::where('status', 1)->count();
        $pending_admins = Admin::where('status', 2)->count();
        $draft_admins = Admin::where('status', 0)->count();

        return view('backend.admins.index', compact(
            'admins',
            'admin',
            'active_admins',
            'pending_admins',
            'draft_admins',
        ));
    }

    public function backend_Admins_Pending()
    {
        $admins = Admin::where('status', 2)->paginate(20);
        $admin = Admin::count();
        $active_admins = Admin::where('status', 1)->count();
        $pending_admins = Admin::where('status', 2)->count();
        $draft_admins = Admin::where('status', 0)->count();

        return view('backend.admins.index', compact(
            'admins',
            'admin',
            'active_admins',
            'pending_admins',
            'draft_admins',
        ));
    }

    public function backend_Admins_Drafts()
    {
        $admins = Admin::where('status', 0)->paginate(20);
        $admin = Admin::count();
        $active_admins = Admin::where('status', 1)->count();
        $pending_admins = Admin::where('status', 2)->count();
        $draft_admins = Admin::where('status', 0)->count();

        return view('backend.admins.index', compact(
            'admins',
            'admin',
            'active_admins',
            'pending_admins',
            'draft_admins',
        ));
    }

    public function backend_Admins_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $admins = Admin::where('id', 'like', '%' . $query . '%')
            ->orWhere('name', 'like', '%' . $query . '%')
            ->orWhere('username', 'like', '%' . $query . '%')
            ->orWhere('type', 'like', '%' . $query . '%')
            ->orWhere('mobile', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->orWhere('country', 'like', '%' . $query . '%')
            ->paginate(20);

        $admin = Admin::count();
        $active_admins = Admin::where('status', 1)->count();
        $pending_admins = Admin::where('status', 2)->count();
        $draft_admins = Admin::where('status', 0)->count();

        return view('backend.admins.index', compact(
            'admins',
            'admin',
            'active_admins',
            'pending_admins',
            'draft_admins',
        ));
    }

    public function backend_Admins_Create()
    {
        $countries = Country::where('status', 1)->get();
        $permissionGroups = AdminPermissions::groups();
        $rolePresets = AdminPermissions::presets();

        return view('backend.admins.create', compact(
            'countries',
            'permissionGroups',
            'rolePresets',
        ));
    }

    public function backend_Admins_Store(Request $request)
    {
        $request->validate([
            'avatar' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'name' => ['required', 'min:1', 'max:255'],
            'username' => ['required', 'string', 'lowercase', 'max:255', 'unique:' . Admin::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Admin::class],
            'type' => ['required', 'min:1', 'max:255'],
            // 'country' => ['required', 'min:1', 'max:255'],
            // 'phonecode' => ['required', 'min:1', 'max:255'],
            // 'mobile' => ['required', 'min:1', 'max:255'],
            'password' => ['required', 'min:1', 'max:255'],
            // 'password_confirmation' => ['required', 'min:1', 'max:255'],
            'status' => ['required', 'integer', Rule::in([0, 1, 2])],
            'role_preset' => ['nullable', 'string', Rule::in(array_keys(AdminPermissions::presets()))],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_merge(AdminPermissions::allKeys(), [AdminPermissions::ALL]))],
        ]);

        if ($image = $request->file('avatar')) {
            $imgPath = 'media/admin/';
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

        $permissions = AdminPermissions::normalize($request->input('permissions', []));
        $rolePreset = $request->input('role_preset', 'full_admin');

        if ($rolePreset !== 'custom') {
            $permissions = AdminPermissions::normalize(AdminPermissions::presetPermissions($rolePreset));
        }

        $admin = Admin::create([
            'avatar' => $databadgeImagePath ?? 'avatar.png',
            'name' => $request->name ?? null,
            'username' => Str::slug($request->username)  ?? Str::slug($request->name),
            'type' => $rolePreset === 'full_admin' ? 'admin' : 'limited',
            'role_preset' => $rolePreset,
            'permissions' => $permissions,
            'country' => $request->country ?? null,
            'phonecode' => $request->phonecode ?? null,
            'mobile' => $request->mobile ?? null,
            'email' => $request->email ?? null,
            'password' => Hash::make($request->password) ?? null,
            'password_confirmation' => $request->password ?? null,
            'status' => $request->status ?? 1,
        ]);

        $this->recordPermissionAudit($request, $admin, 'created', null, null, $rolePreset, $permissions);

        return redirect()->back()->with('success_message', 'Admin Adding Has Been Successfully');
    }

    public function backend_Admins_Edit($id)
    {
        $admin = Admin::find($id);

        # If the product is not found, redirect to 404 page
        if (!$admin) {
            abort(404);
        }

        $countries = Country::where('status', 1)->get();
        $permissionGroups = AdminPermissions::groups();
        $rolePresets = AdminPermissions::presets();

        return view('backend.admins.edit', compact(
            'admin',
            'countries',
            'permissionGroups',
            'rolePresets',
        ));
    }


    public function backend_Auth_Admins_Edit()
    {
        $admin = auth()->guard('admin')->user();
        $countries = Country::where('status', 1)->get();

        return view('backend.admins.info-update', compact('admin', 'countries'));
    }


    public function backend_Auth_Admins_Update(Request $request)
    {
        try {
            $admin = auth()->guard('admin')->user();

            $request->validate([
                // 'avatar' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'name' => ['required', 'min:1', 'max:255'],
                'username' => ['required', 'string', 'lowercase', 'max:255', Rule::unique('admins')->ignore($admin->id),],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('admins')->ignore($admin->id),],
                // 'mobile' => ['required', 'min:1', 'max:255'],
                'password' => ['required', 'min:1', 'max:255'],
                // 'password_confirmation' => ['required', 'min:1', 'max:255'],
                'status' => ['required', 'integer', Rule::in([0, 1, 2])],
                'role_preset' => ['nullable', 'string', Rule::in(array_keys(AdminPermissions::presets()))],
                'permissions' => ['nullable', 'array'],
                'permissions.*' => ['string', Rule::in(array_merge(AdminPermissions::allKeys(), [AdminPermissions::ALL]))],
            ]);

            $input = $request->all();

            if ($image = $request->file('avatar')) {
                $deleteOldImage = 'media/admin/' . $admin->avatar;
                if (File::exists($deleteOldImage)) {
                    File::delete($deleteOldImage);
                }
                $imgPath = 'media/admin/';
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
                $input['avatar'] = $compressedImagePath; # Store the original image name
            } else {
                $existingImage = 'media/admin/' . $admin->avatar;
                $newImageName = $admin->avatar ?: 'default.png';

                if ($admin->avatar && File::exists($existingImage)) {
                    $renamedImageName = Str::slug($request->name) . '-' . Branding::fileToken() . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);

                    if ($admin->avatar !== $renamedImageName) {
                        File::move($existingImage, 'media/admin/' . $renamedImageName);
                        $newImageName = $renamedImageName;
                    }
                }

                $input['avatar'] = $newImageName;
            }

            $admin->update([
                'avatar' => $databadgeImagePath ?? $newImageName ?? 'default.png',
                'name' => $request->name ?? null,
                'username' => Str::slug($request->username)  ?? Str::slug($request->name),
                'mobile' => $request->mobile ?? null,
                'email' => $request->email ?? null,
                'password' => Hash::make($request->password) ?? null,
                'password_confirmation' => $request->password ?? null,
                'status' => $request->status ?? 1,
            ]);


            return redirect()->back()->with('success_message', 'My Profile  Update Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }




    public function backend_Admins_Update(Request $request, Admin $admin)
    {
        try {
            $request->validate([
                // 'avatar' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'name' => ['required', 'min:1', 'max:255'],
                'username' => ['required', 'string', 'lowercase', 'max:255', Rule::unique('admins')->ignore($admin->id),],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('admins')->ignore($admin->id),],
                'type' => ['nullable', 'string', 'max:255'],
                // 'country' => ['required', 'min:1', 'max:255'],
                // 'phonecode' => ['required', 'min:1', 'max:255'],
                // 'mobile' => ['required', 'min:1', 'max:255'],
                'password' => ['nullable', 'string', 'max:255'],
                // 'password_confirmation' => ['required', 'min:1', 'max:255'],
                'status' => ['required', 'integer', Rule::in([0, 1, 2])],
                'role_preset' => ['nullable', 'string', Rule::in(array_keys(AdminPermissions::presets()))],
                'permissions' => ['nullable', 'array'],
                'permissions.*' => ['string', Rule::in(array_merge(AdminPermissions::allKeys(), [AdminPermissions::ALL]))],
            ]);

            $input = $request->all();
            $oldRolePreset = $admin->role_preset;
            $oldPermissions = (array) $admin->permissions;

            if ($image = $request->file('avatar')) {
                $deleteOldImage = 'media/admin/' . $admin->avatar;
                if (File::exists($deleteOldImage)) {
                    File::delete($deleteOldImage);
                }
                $imgPath = 'media/admin/';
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
                $input['avatar'] = $compressedImagePath; # Store the original image name
            } else {
                $existingImage = 'media/admin/' . $admin->avatar;
                $newImageName = Str::slug($request->name) . '-' . Branding::fileToken() . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
                if ($admin->avatar !== $newImageName && File::exists($existingImage)) {
                    File::move($existingImage, 'media/admin/' . $newImageName);
                }
                $input['avatar'] = $newImageName;
            }

            $permissions = AdminPermissions::normalize($request->input('permissions', []));
            $rolePreset = $request->input('role_preset', 'full_admin');

            if ($rolePreset !== 'custom') {
                $permissions = AdminPermissions::normalize(AdminPermissions::presetPermissions($rolePreset));
            }

            $dataToUpdate = [
                'avatar' => $databadgeImagePath ?? $newImageName ?? 'default.png',
                'name' => $request->name ?? null,
                'username' => Str::slug($request->username)  ?? Str::slug($request->name),
                'type' => $rolePreset === 'full_admin' ? 'admin' : 'limited',
                'role_preset' => $rolePreset,
                'permissions' => $permissions,
                'country' => $request->country ?? null,
                'phonecode' => $request->phonecode ?? null,
                'mobile' => $request->mobile ?? null,
                'email' => $request->email ?? null,
                'status' => $request->status ?? 1,
            ];

            if (filled($request->input('password'))) {
                $dataToUpdate['password'] = Hash::make($request->input('password'));
                $dataToUpdate['password_confirmation'] = $request->input('password');
            }

            $value = $admin->update($dataToUpdate);
            $this->recordPermissionAudit($request, $admin, 'updated', $oldRolePreset, $oldPermissions, $rolePreset, $permissions);
            return redirect()->back()->with('success_message', 'Admin Update Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Admins_Status(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', Rule::in([0, 1, 2])],
        ]);

        Admin::where('id', $id)->update([
            'status' => $validated['status'],
        ]);
        return redirect()->back()->with('success_message', 'Admin Status Change Successfully');
    }

    public function backend_Admins_Destory($id)
    {
        $admin = Admin::find($id);
        $deleteOldImage = 'media/admin/' . $admin->avatar;
        # Check if the file exists and its name is not "avatar.png"
        if (File::exists($deleteOldImage) && $admin->avatar != 'avatar.png') {
            File::delete($deleteOldImage);
        }
        $admin->delete();
        return redirect()->back()->with('success_message', 'Admin Permanently Delete Successfully');
    }

    private function recordPermissionAudit(
        Request $request,
        Admin $targetAdmin,
        string $action,
        ?string $oldRolePreset,
        ?array $oldPermissions,
        ?string $newRolePreset,
        array $newPermissions
    ): void {
        if (!Schema::hasTable('admin_permission_audit_logs')) {
            return;
        }

        $oldNormalized = AdminPermissions::normalize($oldPermissions ?? []);
        $newNormalized = AdminPermissions::normalize($newPermissions);
        sort($oldNormalized);
        sort($newNormalized);

        if ($action === 'updated' && $oldRolePreset === $newRolePreset && $oldNormalized === $newNormalized) {
            return;
        }

        AdminPermissionAuditLog::create([
            'actor_admin_id' => auth()->guard('admin')->id(),
            'target_admin_id' => $targetAdmin->id,
            'action' => $action,
            'old_role_preset' => $oldRolePreset,
            'new_role_preset' => $newRolePreset,
            'old_permissions' => $oldPermissions,
            'new_permissions' => $newPermissions,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
        ]);
    }
}



