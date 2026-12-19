<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-8">
        @if(isset($siteSettings['site_logo']) && $siteSettings['site_logo'])
            <div class="mx-auto mb-4">
                <img src="{{ asset('storage/' . $siteSettings['site_logo']) }}"
                     alt="{{ $siteSettings['site_name'] ?? 'IESL WA' }}"
                     class="h-16 w-auto object-contain mx-auto">
            </div>
        @else
            <div class="w-16 h-16 bg-gradient-to-br from-brand-500 to-brand-700 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-brand-500/30">
                <span class="text-white font-display font-bold text-2xl">IE</span>
            </div>
        @endif
        <h2 class="text-2xl font-display font-bold text-gray-800">Welcome Back</h2>
        <p class="text-gray-500 text-sm mt-2">Sign in to access your IESL WA member account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
            <div class="relative">
                <i class="fas fa-envelope input-icon"></i>
                <input id="email" class="auth-input"
                    type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="you@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
            <div class="relative">
                <i class="fas fa-lock input-icon"></i>
                <input id="password" class="auth-input"
                    type="password" name="password" required autocomplete="current-password"
                    placeholder="Enter your password" />
                <button type="button" onclick="togglePassword()" class="absolute right-4 top-3.5 text-gray-400 hover:text-gray-600 transition-colors" aria-label="Toggle password visibility">
                    <i class="fas fa-eye text-sm" id="password-toggle-icon" aria-hidden="true"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="auth-checkbox" name="remember">
                <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-800 transition-colors">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link text-sm font-medium" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <x-recaptcha form="login" />

        <!-- Submit Button -->
        <div class="mb-6">
            <button type="submit"
                    @if(\App\Services\RecaptchaService::isEnabled('login') && \App\Services\RecaptchaService::getSiteKey()) disabled data-recaptcha-submit aria-disabled="true" @endif
                    class="auth-btn group disabled:opacity-60 disabled:cursor-not-allowed">
                <i class="fas fa-sign-in-alt mr-2 group-hover:translate-x-1 transition-transform"></i>
                {{ __('Sign In') }}
            </button>
        </div>


    </form>
</x-guest-layout>
