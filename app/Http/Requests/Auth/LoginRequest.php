<?php

namespace App\Http\Requests\Auth;

use App\Models\PortalLoginActivity;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'login' => ['nullable', 'required_without:email', 'string'],
            'email' => ['nullable', 'required_without:login', 'string', 'email'],
            'password' => ['required', 'string'],
            'intended_portal' => ['nullable', 'string', 'in:customer,employee,client,vendor,support'],
            'two_factor_code' => ['nullable', 'string', 'max:12'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    // public function authenticate(): void
    // {
    //     $this->ensureIsNotRateLimited();

    //     // Retrieve credentials from the request
    //     $login = $this->input('login');
    //     $password = $this->input('password');
    //     $remember = $this->boolean('remember');

    //     // Determine if the login type is email or username or number
    //     $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : (is_numeric($login) ? 'number' : 'username');

    //     // Attempt to authenticate with the determined field
    //     if (!Auth::attempt([$fieldType => $login, 'password' => $password], $remember)) {
    //         RateLimiter::hit($this->throttleKey());

    //         throw ValidationException::withMessages([
    //             'login' => trans('auth.failed'),
    //         ]);
    //     }

    //     RateLimiter::clear($this->throttleKey());
    // }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login = $this->input('login') ?: $this->input('email');
        $password = $this->input('password');
        $remember = $this->boolean('remember');

        // Determine if login is email, number, or username
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : (is_numeric($login) ? 'number' : 'username');

        // Find user based on login field
        $user = User::where($fieldType, $login)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($this->throttleKey());
            $this->recordActivity($user, 'failed', 'Invalid login credentials.');

            throw ValidationException::withMessages([
                'login' => trans('auth.failed'),
            ]);
        }

        if ((string) $user->status !== '1') {
            RateLimiter::hit($this->throttleKey());
            $this->recordActivity($user, 'blocked', 'Inactive account blocked from portal login.');

            throw ValidationException::withMessages([
                'login' => 'Your account is not active for portal access.',
            ]);
        }

        $intendedPortal = $this->input('intended_portal');

        if (in_array($intendedPortal, ['employee', 'vendor'], true) && ($user->portal_type ?: 'customer') !== $intendedPortal) {
            RateLimiter::hit($this->throttleKey());
            $this->recordActivity($user, 'blocked', 'Portal type mismatch.');

            throw ValidationException::withMessages([
                'login' => 'This account is not approved for the selected portal.',
            ]);
        }

        $this->verifyTwoFactorIfEnabled($user);

        // Authenticate the user
        Auth::login($user, $remember);
        $this->recordActivity($user, 'success', 'Portal login accepted.');

        RateLimiter::clear($this->throttleKey());
    }


    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        // return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
        return Str::lower($this->input('login') ?: $this->input('email')) . '|' . $this->ip();
    }

    private function verifyTwoFactorIfEnabled(User $user): void
    {
        if (!Schema::hasColumn('users', 'two_factor_enabled') || !$user->two_factor_enabled) {
            return;
        }

        $submittedCode = preg_replace('/\D+/', '', (string) $this->input('two_factor_code'));
        $hasActiveCode = $user->two_factor_code && $user->two_factor_expires_at && $user->two_factor_expires_at->isFuture();

        if (!$hasActiveCode) {
            $plainCode = (string) random_int(100000, 999999);
            $user->forceFill([
                'two_factor_code' => Hash::make($plainCode),
                'two_factor_expires_at' => now()->addMinutes(10),
            ])->save();

            try {
                Mail::raw("Your PSFM portal verification code is {$plainCode}. It expires in 10 minutes.", function ($message) use ($user) {
                    $message->to($user->email)->subject('PSFM Portal Verification Code');
                });
            } catch (\Throwable $exception) {
                Log::warning('PSFM portal 2FA email failed', [
                    'user_id' => $user->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        if ($submittedCode === '') {
            $this->recordActivity($user, '2fa_required', 'Two-factor verification code requested.');

            throw ValidationException::withMessages([
                'two_factor_code' => 'A portal verification code was sent to the account email. Enter the code to continue.',
            ]);
        }

        if (!$user->two_factor_code || !Hash::check($submittedCode, $user->two_factor_code) || !$user->two_factor_expires_at?->isFuture()) {
            RateLimiter::hit($this->throttleKey());
            $this->recordActivity($user, '2fa_failed', 'Invalid or expired two-factor code.');

            throw ValidationException::withMessages([
                'two_factor_code' => 'The portal verification code is invalid or expired.',
            ]);
        }

        $user->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
            'two_factor_verified_at' => now(),
        ])->save();
    }

    private function recordActivity(?User $user, string $status, string $message): void
    {
        try {
            if (!Schema::hasTable('portal_login_activities')) {
                return;
            }

            PortalLoginActivity::create([
                'user_id' => $user?->id,
                'portal_type' => $user?->portal_type ?: $this->input('intended_portal'),
                'login_identifier' => (string) ($this->input('login') ?: $this->input('email')),
                'status' => $status,
                'message' => $message,
                'ip_address' => $this->ip(),
                'user_agent' => substr((string) $this->userAgent(), 0, 1000),
            ]);
        } catch (\Throwable $exception) {
            Log::warning('PSFM portal login activity could not be recorded', [
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
