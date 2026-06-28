<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountCreatedMail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            // 'username' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            // 'number' => ['nullable', 'numeric'],
            // 'number' => ['required', 'numeric'],
            'number' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $referCode = strtoupper(substr($request->name, 0, 5)) . date('YmdHis') . mt_rand(100, 999);

        $user = User::create([
            'name' => $request->name ?? null,
            'username' => $request->username ?? Str::slug($request->name),
            'organisation_name' => $request->organisation_name ?? null,
            'email' => $request->email ?? null,
            'number' => $request->number ?? null,
            'address' => $request->address ?? null,
            'refer_code' => $referCode ?? null,
            'password' => Hash::make($request->password),
            'password_confirmation' => $request->password_confirmation ?? $request->password,
        ]);

        // Mail::to($user->email)->send(new AccountCreatedMail($user));

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('home_Index', absolute: false));
    }
}
