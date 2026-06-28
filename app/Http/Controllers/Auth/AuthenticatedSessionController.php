<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        return $this->portalLoginView($request);
    }

    public function employee(Request $request): View
    {
        return $this->portalLoginView($request, 'employee');
    }

    public function supplier(Request $request): View
    {
        return $this->portalLoginView($request, 'vendor');
    }

    public function support(Request $request): View
    {
        return $this->portalLoginView($request, 'support');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        if (Schema::hasColumn('users', 'last_login_at')) {
            $request->user()?->forceFill(['last_login_at' => now()])->save();
        }

        $user = $request->user();

        if ($user && Schema::hasColumn('users', 'force_password_reset') && $user->force_password_reset) {
            return redirect()->route('portal_Password_Reset_Required');
        }

        if ($user && $user->portal_type === 'employee') {
            return redirect()->intended(route('employee_Portal', absolute: false));
        }

        if ($user && $user->portal_type === 'vendor') {
            return redirect()->intended(route('supplier_Portal', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function portalLoginView(Request $request, ?string $portal = null): View
    {
        $requestedPortal = $portal ?: $request->query('portal');
        $portal = in_array($requestedPortal, ['employee', 'vendor', 'client', 'customer', 'support'], true)
            ? $requestedPortal
            : 'customer';

        return view('auth.login', [
            'intendedPortal' => $portal,
        ]);
    }
}
