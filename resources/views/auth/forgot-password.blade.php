<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-key text-blue-500 text-2xl" aria-hidden="true"></i>
        </div>
        <h2 class="text-2xl font-display font-bold text-gray-800">Reset Password</h2>
        <p class="text-gray-500 text-sm mt-2 max-w-sm mx-auto leading-relaxed">
            Enter your email address and we'll send you a link to reset your password.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
            <div class="relative">
                <i class="fas fa-envelope input-icon" aria-hidden="true"></i>
                <input id="email" class="auth-input"
                    type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                    placeholder="you@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Submit Button -->
        <div class="mb-6" x-data="{ loading: false }">
            <button type="submit" class="auth-btn disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading" @click="loading = true">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <i class="fas fa-paper-plane mr-2" x-show="!loading" aria-hidden="true"></i>
                <span x-show="!loading">{{ __('Send Reset Link') }}</span>
                <span x-show="loading" style="display: none;">Sending...</span>
            </button>
        </div>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2" aria-hidden="true"></i>
                Back to login
            </a>
        </div>
    </form>
</x-guest-layout>
