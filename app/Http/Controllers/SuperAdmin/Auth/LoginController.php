<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginActivity;
use App\Services\RecaptchaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Maximum login attempts per minute.
     */
    protected int $maxAttempts = 5;

    /**
     * Number of minutes to lock out after max attempts.
     */
    protected int $decayMinutes = 1;

    public function showLoginForm()
    {
        return view('super-admin.auth.login');
    }

    public function login(Request $request)
    {
        $this->ensureIsNotRateLimited($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (RecaptchaService::isEnabled('login')
            && ! RecaptchaService::verify($request->input('g-recaptcha-response'), $request->ip())) {
            RateLimiter::hit($this->throttleKey($request), $this->decayMinutes * 60);

            throw ValidationException::withMessages([
                'g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.',
            ]);
        }

        if (Auth::guard('super_admin')->attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($this->throttleKey($request));
            $request->session()->regenerate();

            // Log successful login
            LoginActivity::log(auth()->guard('super_admin')->id(), \App\Models\SuperAdmin::class, 'login');

            return redirect()->intended(route('super-admin.dashboard'));
        }

        RateLimiter::hit($this->throttleKey($request), $this->decayMinutes * 60);

        // Log failed login attempt
        LoginActivity::log(null, \App\Models\SuperAdmin::class, 'failed_login', [
            'email' => $request->email,
            'ip' => $request->ip(),
        ]);

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function logout(Request $request)
    {
        // Log logout
        if (Auth::guard('super_admin')->check()) {
            LoginActivity::log(auth()->guard('super_admin')->id(), \App\Models\SuperAdmin::class, 'logout');
        }

        Auth::guard('super_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super-admin.login');
    }

    /**
     * Ensure the login request is not rate limited.
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), $this->maxAttempts)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(Request $request): string
    {
        return mb_strtolower($request->input('email')).'|'.$request->ip();
    }
}
