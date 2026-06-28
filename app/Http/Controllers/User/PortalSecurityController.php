<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PortalInvite;
use App\Models\PortalRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PortalSecurityController extends Controller
{
    public function acceptInvite(string $token): View
    {
        $invite = $this->findUsableInvite($token);

        abort_unless($invite, 404);

        return view('auth.portal-invite', [
            'invite' => $invite->load('user'),
            'token' => $token,
        ]);
    }

    public function completeInvite(Request $request, string $token): RedirectResponse
    {
        $invite = $this->findUsableInvite($token);

        abort_unless($invite, 404);

        $request->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $invite->user;

        $user->forceFill([
            'password' => Hash::make($request->input('password')),
            'password_confirmation' => null,
            'force_password_reset' => false,
            'password_changed_at' => now(),
            'status' => 1,
        ])->save();

        $invite->forceFill(['accepted_at' => now()])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route($user->portal_type === 'vendor' ? 'supplier_Portal' : ($user->portal_type === 'employee' ? 'employee_Portal' : 'dashboard'))
            ->with('success_message', 'Portal password created successfully.');
    }

    public function passwordResetForm(Request $request): View
    {
        return view('auth.portal-password-reset', [
            'user' => $request->user(),
        ]);
    }

    public function passwordResetUpdate(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();
        $user->forceFill([
            'password' => Hash::make($request->input('password')),
            'password_confirmation' => null,
            'force_password_reset' => false,
            'password_changed_at' => now(),
        ])->save();

        return redirect()
            ->route($user->portal_type === 'vendor' ? 'supplier_Portal' : ($user->portal_type === 'employee' ? 'employee_Portal' : 'dashboard'))
            ->with('success_message', 'Your portal password has been updated.');
    }

    public function storePortalRequest(Request $request): RedirectResponse
    {
        $user = $request->user();
        $portalType = $user->portal_type ?: 'customer';

        abort_unless(in_array($portalType, ['employee', 'vendor'], true), 403);

        $allowedTypes = $portalType === 'vendor'
            ? ['supplier_document']
            : ['employee_leave', 'payroll_review', 'employee_document'];

        $validated = $request->validate([
            'request_type' => ['required', 'string', 'in:' . implode(',', $allowedTypes)],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['nullable', 'string', 'max:2000'],
            'document_type' => ['nullable', 'string', 'max:120'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $filePath = null;
        if ($request->hasFile('document')) {
            $filePath = $request->file('document')->store('portal-requests', 'local');
        }

        $defaultSubject = match ($validated['request_type']) {
            'supplier_document' => 'Supplier document submission',
            'employee_leave' => 'Employee leave request',
            'payroll_review' => 'Payroll review request',
            default => 'Employee document update',
        };

        PortalRequest::create([
            'user_id' => $user->id,
            'portal_type' => $portalType,
            'request_type' => $validated['request_type'],
            'subject' => $validated['subject'] ?: $defaultSubject,
            'message' => $validated['message'] ?? null,
            'status' => 'submitted',
            'document_type' => $validated['document_type'] ?? null,
            'file_path' => $filePath,
            'date_from' => $validated['date_from'] ?? null,
            'date_to' => $validated['date_to'] ?? null,
        ]);

        return redirect()->back()->with('success_message', 'Your portal request has been submitted for admin review.');
    }

    private function findUsableInvite(string $token): ?PortalInvite
    {
        if (!Schema::hasTable('portal_invites')) {
            return null;
        }

        $invite = PortalInvite::where('token_hash', hash('sha256', $token))->first();

        return $invite?->isUsable() ? $invite : null;
    }
}
