<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Exception;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        abort_unless(config('psfm.security.social_login_enabled'), 404);

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        abort_unless(config('psfm.security.social_login_enabled'), 404);

        try {
            $user = Socialite::driver('google')->user();
            // dd($user);
            $finduser = User::where('google_id', $user->id)->first();

            if (!is_null($finduser)) {
                Auth::login($finduser);

                return redirect()->intended(route('home_Index', absolute: false));
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'password' => Hash::make('12345678'),
                    'password_confirmation' => '12345678',
                ]);

                Auth::login($newUser);
                return redirect()->intended(route('home_Index', absolute: false));
            }

        } catch (Exception $e) {
            $e->getMessage();
        }
    }
}
