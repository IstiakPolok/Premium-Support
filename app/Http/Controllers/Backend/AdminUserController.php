<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Support\Branding;
use App\Models\Country;
use App\Models\PortalInvite;
use App\Models\PortalLoginActivity;
use App\Models\PortalRequest;
use App\Models\PsfmEmployee;
use App\Models\PsfmErpClient;
use App\Models\PsfmVendor;
use App\Models\User;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function backend_Users_Index()
    {
        $users = User::latest('id')->paginate(20);
        $user = User::count();
        $active_users = User::where('status', 1)->count();
        $pending_users = User::where('status', 2)->count();
        $draft_users = User::where('status', 0)->count();
        $portalSignals = $this->portalAdminSignals();

        return view('backend.users.index', array_merge(compact(
            'users',
            'user',
            'active_users',
            'pending_users',
            'draft_users',
        ), $portalSignals));
    }

    public function backend_Users_Active()
    {
        $users = User::where('status', 1)->latest('id')->paginate(20);
        $user = User::count();
        $active_users = User::where('status', 1)->count();
        $pending_users = User::where('status', 2)->count();
        $draft_users = User::where('status', 0)->count();
        $portalSignals = $this->portalAdminSignals();

        return view('backend.users.index', array_merge(compact(
            'users',
            'user',
            'active_users',
            'pending_users',
            'draft_users',
        ), $portalSignals));
    }

    public function backend_Users_Pending()
    {
        $users = User::where('status', 2)->latest('id')->paginate(20);
        $user = User::count();
        $active_users = User::where('status', 1)->count();
        $pending_users = User::where('status', 2)->count();
        $draft_users = User::where('status', 0)->count();
        $portalSignals = $this->portalAdminSignals();

        return view('backend.users.index', array_merge(compact(
            'users',
            'user',
            'active_users',
            'pending_users',
            'draft_users',
        ), $portalSignals));
    }

    public function backend_Users_Drafts()
    {
        $users = User::where('status', 0)->latest('id')->paginate(20);
        $user = User::count();
        $active_users = User::where('status', 1)->count();
        $pending_users = User::where('status', 2)->count();
        $draft_users = User::where('status', 0)->count();
        $portalSignals = $this->portalAdminSignals();

        return view('backend.users.index', array_merge(compact(
            'users',
            'user',
            'active_users',
            'pending_users',
            'draft_users',
        ), $portalSignals));
    }

    public function backend_Users_Search(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);
        $query = $request->input('search');
        $users = User::where('id', 'like', '%' . $query . '%')
            ->orWhere('name', 'like', '%' . $query . '%')
            ->orWhere('username', 'like', '%' . $query . '%')
            ->orWhere('number', 'like', '%' . $query . '%')
            ->paginate(20);

        $user = User::count();
        $active_users = User::where('status', 1)->count();
        $pending_users = User::where('status', 2)->count();
        $draft_users = User::where('status', 0)->count();
        $portalSignals = $this->portalAdminSignals();

        return view('backend.users.index', array_merge(compact(
            'users',
            'user',
            'active_users',
            'pending_users',
            'draft_users',
        ), $portalSignals));
    }

    public function backend_Users_Create()
    {
        $countries = Country::where('status', 1)->get();
        $portalOptions = $this->portalOptions();
        return view('backend.users.create', compact(
            'countries',
            'portalOptions',
        ));
    }

    public function backend_Users_Store(Request $request)
    {
        $request->validate([
            'avatar' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
            'name' => ['required', 'min:1', 'max:255'],
            'username' => ['max:255'],
            'country' => ['max:255'],
            'number' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9\s\-()]{7,24}$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'min:8', 'max:255'],
            'status' => ['required', Rule::in(['0', '1', '2'])],
            'portal_type' => ['nullable', Rule::in(['customer', 'employee', 'client', 'vendor'])],
            'psfm_employee_id' => ['nullable', 'required_if:portal_type,employee', 'exists:psfm_employees,id'],
            'psfm_erp_client_id' => ['nullable', 'required_if:portal_type,client', 'exists:psfm_erp_clients,id'],
            'psfm_vendor_id' => ['nullable', 'required_if:portal_type,vendor', 'exists:psfm_vendors,id'],
            'department' => ['nullable', 'string', 'max:160'],
            'designation' => ['nullable', 'string', 'max:160'],
            'company_name' => ['nullable', 'string', 'max:180'],
            'preferred_locale' => ['nullable', Rule::in(['en', 'ar'])],
            'force_password_reset' => ['nullable', 'boolean'],
            'two_factor_enabled' => ['nullable', 'boolean'],
        ]);

        if ($image = $request->file('avatar')) {
            $imgPath = 'media/profile/';
            $proImage = Str::slug($request->name) . date('YmdHis') . '.' . $image->getClientOriginalExtension();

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

            $databadgeImagePath = Str::slug($request->name) . date('YmdHis') . '-' . Branding::fileToken() . '.jpg';
            $compressedImagePath = $imgPath . Str::slug($request->name) . date('YmdHis') . '-' . Branding::fileToken() . '.jpg';
            # Compress the image
            imagejpeg($img, $compressedImagePath, $quality);

            # Delete the original image after compression
            if (file_exists($imgPath . $proImage)) {
                unlink($imgPath . $proImage);
            }
        }

        $user = User::create($this->normalizePortalData($request, [
            'avatar' => $databadgeImagePath ?? 'avatar.png',
            'name' => $request->name ?? null,
            'username' => Str::slug($request->username ?: $request->name),
            'country' => $request->country ?? null,
            'number' => $request->number ?? null,
            'email' => $request->email ?? null,
            'password' => Hash::make($request->password) ?? null,
            'password_confirmation' => null,
            'status' => $request->status ?? 1,
        ]));

        return redirect()->back()->with('success_message', 'User Adding Has Been Successfully');
    }

    public function backend_Users_Edit($id)
    {
        $user = User::find($id);

        # If the product is not found, redirect to 404 page
        if (!$user) {
            abort(404);
        }

        $countries = Country::where('status', 1)->get();
        $portalOptions = $this->portalOptions();

        return view('backend.users.edit', compact(
            'user',
            'countries',
            'portalOptions',
        ));
    }

    public function backend_Users_Update(Request $request, User $user)
    {
        try {
            $request->validate([
                'avatar' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:20480'],
                'name' => ['required', 'min:1', 'max:255'],
                'username' => ['max:255'],
                'country' => ['max:255'],
                'number' => ['nullable', 'string', 'max:40', 'regex:/^\+?[0-9\s\-()]{7,24}$/'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
                'password' => ['nullable', 'min:8', 'max:255'],
            'status' => ['required', Rule::in(['0', '1', '2'])],
            'portal_type' => ['nullable', Rule::in(['customer', 'employee', 'client', 'vendor'])],
            'psfm_employee_id' => ['nullable', 'required_if:portal_type,employee', 'exists:psfm_employees,id'],
            'psfm_erp_client_id' => ['nullable', 'required_if:portal_type,client', 'exists:psfm_erp_clients,id'],
            'psfm_vendor_id' => ['nullable', 'required_if:portal_type,vendor', 'exists:psfm_vendors,id'],
                'department' => ['nullable', 'string', 'max:160'],
                'designation' => ['nullable', 'string', 'max:160'],
                'company_name' => ['nullable', 'string', 'max:180'],
                'preferred_locale' => ['nullable', Rule::in(['en', 'ar'])],
                'force_password_reset' => ['nullable', 'boolean'],
                'two_factor_enabled' => ['nullable', 'boolean'],
            ]);

            $input = $request->all();

            if ($image = $request->file('avatar')) {
                $deleteOldImage = 'media/profile/' . $user->avatar;
                if (File::exists($deleteOldImage)) {
                    File::delete($deleteOldImage);
                }
                $imgPath = 'media/profile/';
                $proImage = Str::slug($request->name) . date('YmdHis') . '.' . $image->getClientOriginalExtension();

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

                $databadgeImagePath = Str::slug($request->name) . date('YmdHis') . '-' . Branding::fileToken() . '.jpg';
                $compressedImagePath = $imgPath . Str::slug($request->name) . date('YmdHis') . '-' . Branding::fileToken() . '.jpg';
                # Compress the image
                imagejpeg($img, $compressedImagePath, $quality);

                # Delete the original image after compression
                if (file_exists($imgPath . $proImage)) {
                    unlink($imgPath . $proImage);
                }
                $input['avatar'] = $compressedImagePath; # Store the original image name
            } else {
                $existingImage = 'media/profile/' . $user->avatar;
                $newImageName = Str::slug($request->name) . date('YmdHis') . '-' . Branding::fileToken() . '.' . pathinfo($existingImage, PATHINFO_EXTENSION);
                if ($user->avatar !== $newImageName && File::exists($existingImage)) {
                    File::move($existingImage, 'media/profile/' . $newImageName);
                }
                $input['avatar'] = $newImageName;
            }

            $dataToUpdate = $this->normalizePortalData($request, [
                'avatar' => $databadgeImagePath ?? $newImageName ?? 'default.png',
                'name' => $request->name ?? null,
                'username' => Str::slug($request->username ?: $request->name),
                'country' => $request->country ?? null,
                'number' => $request->number ?? null,
                'email' => $request->email ?? null,
                'status' => $request->status ?? 1,
            ]);

            if (filled($request->password)) {
                $dataToUpdate['password'] = Hash::make($request->password);
                $dataToUpdate['password_confirmation'] = null;
                if (Schema::hasColumn('users', 'password_changed_at')) {
                    $dataToUpdate['password_changed_at'] = now();
                }
            }

            $value = $user->update($dataToUpdate);
            return redirect()->back()->with('success_message', 'User Update Has Been Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_message', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function backend_Users_Status(Request $request, $id)
    {
        if (!$request->isMethod('post')) {
            return redirect()->back()->with('error_message', 'For account safety, status changes must be confirmed with the secure admin action button.');
        }

        $request->validate([
            'status' => ['required', Rule::in(['0', '1', '2'])],
        ]);

        $status = $request->input('status');
        User::where('id', $id)->update([
            'status' => $status,
        ]);
        return redirect()->back()->with('success_message', 'User Status Change Successfully');
    }

    public function backend_Users_Destory($id)
    {
        if (!request()->isMethod('post')) {
            return redirect()->back()->with('error_message', 'For account safety, user deletion must be confirmed with the secure admin action button.');
        }

        $user = User::find($id);
        if (!$user) {
            abort(404);
        }

        $deleteOldImage = 'media/profile/' . $user->avatar;
        # Check if the file exists and its name is not "avatar.png"
        if (File::exists($deleteOldImage) && $user->avatar != 'avatar.png') {
            File::delete($deleteOldImage);
        }
        $user->delete();
        return redirect()->back()->with('success_message', 'User archived successfully. The account can be restored from the database if needed.');
    }

    public function backend_Users_Send_Portal_Invite(Request $request, User $user)
    {
        if (!Schema::hasTable('portal_invites')) {
            return redirect()->back()->with('error_message', 'Portal invite table is not available. Run the portal workflow migration first.');
        }

        $portalType = $user->portal_type ?: 'customer';
        if (!in_array($portalType, ['employee', 'vendor'], true)) {
            return redirect()->back()->with('error_message', 'Portal invites are available only for employee and supplier accounts.');
        }

        if ((string) $user->status !== '1') {
            return redirect()->back()->with('error_message', 'Activate this portal user before sending an invite.');
        }

        if (blank($user->email)) {
            return redirect()->back()->with('error_message', 'This portal user needs an email address before an invite can be sent.');
        }

        $token = Str::random(48);
        $invite = PortalInvite::create([
            'user_id' => $user->id,
            'portal_type' => $portalType,
            'token_hash' => hash('sha256', $token),
            'email' => $user->email,
            'expires_at' => now()->addDays(7),
            'sent_at' => now(),
            'created_by_admin_id' => Auth::guard('admin')->id(),
        ]);

        $user->forceFill(array_filter([
            'force_password_reset' => Schema::hasColumn('users', 'force_password_reset') ? true : null,
            'last_portal_invite_sent_at' => Schema::hasColumn('users', 'last_portal_invite_sent_at') ? now() : null,
        ], fn ($value) => !is_null($value)))->save();

        $inviteUrl = route('portal_Invite_Accept', ['token' => $token]);
        $portalLabel = $portalType === 'vendor' ? 'supplier portal' : 'employee portal';

        try {
            Mail::raw(
                "Dear {$user->name},\n\nPSFM has prepared access for your {$portalLabel}.\n\nCreate or reset your password here:\n{$inviteUrl}\n\nThis secure invite expires in 7 days.\n\nPremium Support Facility Management Company Ltd.",
                function ($message) use ($user, $portalLabel) {
                    $message->to($user->email)->subject('PSFM ' . Str::headline($portalLabel) . ' Invite');
                }
            );
        } catch (\Throwable $exception) {
            Log::warning('PSFM portal invite email failed', [
                'user_id' => $user->id,
                'invite_id' => $invite->id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()->back()->with('error_message', 'Invite was created, but SMTP could not send the email. Check mail settings before resending.');
        }

        return redirect()->back()->with('success_message', 'Portal invite sent successfully. The user must set a new password on first access.');
    }

    private function portalOptions(): array
    {
        return [
            'employees' => Schema::hasTable('psfm_employees')
                ? PsfmEmployee::orderBy('full_name')->get(['id', 'employee_id', 'full_name', 'department', 'designation'])
                : collect(),
            'clients' => Schema::hasTable('psfm_erp_clients')
                ? PsfmErpClient::orderBy('company_name')->get(['id', 'client_code', 'company_name', 'sector'])
                : collect(),
            'vendors' => Schema::hasTable('psfm_vendors')
                ? PsfmVendor::orderBy('company_name')->get(['id', 'vendor_code', 'company_name', 'category'])
                : collect(),
        ];
    }

    private function normalizePortalData(Request $request, array $base): array
    {
        $portalType = $request->input('portal_type', 'customer') ?: 'customer';

        $base['portal_type'] = $portalType;
        $base['psfm_employee_id'] = $portalType === 'employee' ? $request->input('psfm_employee_id') : null;
        $base['psfm_erp_client_id'] = $portalType === 'client' ? $request->input('psfm_erp_client_id') : null;
        $base['psfm_vendor_id'] = $portalType === 'vendor' ? $request->input('psfm_vendor_id') : null;
        $base['department'] = $request->input('department');
        $base['designation'] = $request->input('designation');
        $base['company_name'] = $request->input('company_name');
        $base['preferred_locale'] = $request->input('preferred_locale', 'en') ?: 'en';

        if (Schema::hasColumn('users', 'force_password_reset')) {
            $base['force_password_reset'] = $request->boolean('force_password_reset');
            if (!$base['force_password_reset'] && Schema::hasColumn('users', 'password_changed_at') && !array_key_exists('password_changed_at', $base)) {
                $base['password_changed_at'] = now();
            }
        }

        if (Schema::hasColumn('users', 'two_factor_enabled')) {
            $base['two_factor_enabled'] = $request->boolean('two_factor_enabled');
        }

        if ($portalType === 'employee' && $base['psfm_employee_id']) {
            $employee = PsfmEmployee::find($base['psfm_employee_id']);
            $base['department'] = $base['department'] ?: $employee?->department;
            $base['designation'] = $base['designation'] ?: $employee?->designation;
        }

        if ($portalType === 'client' && $base['psfm_erp_client_id']) {
            $client = PsfmErpClient::find($base['psfm_erp_client_id']);
            $base['company_name'] = $base['company_name'] ?: $client?->company_name;
        }

        if ($portalType === 'vendor' && $base['psfm_vendor_id']) {
            $vendor = PsfmVendor::find($base['psfm_vendor_id']);
            $base['company_name'] = $base['company_name'] ?: $vendor?->company_name;
        }

        return $base;
    }

    private function portalAdminSignals(): array
    {
        return [
            'portalLoginActivities' => Schema::hasTable('portal_login_activities')
                ? PortalLoginActivity::with('user')->latest('id')->take(10)->get()
                : collect(),
            'portalRequests' => Schema::hasTable('portal_requests')
                ? PortalRequest::with('user')->latest('id')->take(8)->get()
                : collect(),
        ];
    }
}



