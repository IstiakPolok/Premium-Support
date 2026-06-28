<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Country;
use App\Models\WebsiteRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function admin_Login(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();

            $request->validate([
                'login' => ['required', 'string', 'max:255'],
                'password' => ['required', 'string', 'max:255'],
            ]);

            $throttleKey = $this->adminLoginThrottleKey($request);

            if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
                throw ValidationException::withMessages([
                    'login' => 'Too many admin login attempts. Please wait before trying again.',
                ]);
            }

            $loginField = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            $credentials = [
                $loginField => $data['login'],
                'password' => $data['password'],
                'status' => 1,
            ];

            if (Auth::guard('admin')->attempt($credentials)) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                return redirect()->route('backend_Home_Index');
            } else {
                RateLimiter::hit($throttleKey, 60);

                return redirect()->back()->with('error_message', 'Invalid Email/Username or Password');
            }
        }

        return view('backend.auth.login');
    }

    public function admin_Register()
    {
        $countries = Country::where('status', 1)->get();
        return view('backend.auth.register', compact(
            'countries'
        ));
    }

    public function admin_Register_DB(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admins'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Admin::create([
            'name' => $request->name,
            'username' => $request->username,
            'country' => $request->country,
            'phonecode' => $request->phonecode,
            'mobile' => $request->mobile,
            'email' => $request['email'],
            'type' => 'limited',
            'status' => 0 ?? 0,
            'password_confirmation' => $request->password_confirmation ?? null,
            'password' => Hash::make($request['password']),
        ]);

        return redirect()->back()->with('success_message', 'Registerd Successfully');
    }

    public function admin_Logout(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect()->route(Auth::guard('admin')->check() ? 'backend_Home_Index' : 'admin_Login')
                ->with('error_message', 'Secure sign out requires the admin Sign Out button.');
        }

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin_Login');
    }

    private function adminLoginThrottleKey(Request $request): string
    {
        return Str::lower((string) $request->input('login')) . '|' . $request->ip();
    }
}
