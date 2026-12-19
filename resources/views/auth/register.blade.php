<x-guest-layout>
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-2xl font-display font-bold text-gray-800">Create Account</h2>
        <p class="text-gray-500 text-sm mt-2">Join the IESL WA community</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <x-spam-protection />

        <!-- Name -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Full Name <span class="text-red-500" aria-label="required field">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-user input-icon" aria-hidden="true"></i>
                <input id="name" class="auth-input pl-10"
                    type="text" name="name" value="{{ old('name') }}" required autofocus
                    autocomplete="name"
                    aria-required="true"
                    placeholder="John Doe" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email Address <span class="text-red-500" aria-label="required field">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-envelope input-icon" aria-hidden="true"></i>
                <input id="email" class="auth-input pl-10"
                    type="email" name="email" value="{{ old('email') }}" required
                    autocomplete="username"
                    aria-required="true"
                    placeholder="you@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                Password <span class="text-red-500" aria-label="required field">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                <input id="password" class="auth-input pl-10 pr-10"
                    type="password" name="password" required
                    autocomplete="new-password"
                    aria-required="true"
                    minlength="8"
                    placeholder="Create a strong password (min 8 chars)" />
                <button type="button"
                        onclick="togglePasswordField('password')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:text-brand-600 transition-colors"
                        aria-label="Toggle password visibility">
                    <i class="fas fa-eye" id="password-toggle-icon" aria-hidden="true"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                Confirm Password <span class="text-red-500" aria-label="required field">*</span>
            </label>
            <div class="relative">
                <i class="fas fa-shield-alt input-icon" aria-hidden="true"></i>
                <input id="password_confirmation" class="auth-input pl-10 pr-10"
                    type="password" name="password_confirmation" required
                    autocomplete="new-password"
                    aria-required="true"
                    placeholder="Confirm your password" />
                <button type="button"
                        onclick="togglePasswordField('password_confirmation')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:text-brand-600 transition-colors"
                        aria-label="Toggle password visibility">
                    <i class="fas fa-eye" id="password_confirmation-toggle-icon" aria-hidden="true"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-recaptcha />

        <!-- Submit Button -->
        <div class="mb-6" x-data="{ loading: false }">
            <button type="submit" class="auth-btn disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading" @click="loading = true">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <i class="fas fa-user-plus mr-2" x-show="!loading" aria-hidden="true"></i>
                <span x-show="!loading">{{ __('Create Account') }}</span>
                <span x-show="loading" style="display: none;">Creating...</span>
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="auth-link font-semibold">
                    Sign in
                </a>
            </p>
        </div>
    </form>

    @push('scripts')
    <script>
        function togglePasswordField(fieldId) {
            const field = document.getElementById(fieldId);
            const iconId = fieldId + '-toggle-icon';
            const icon = document.getElementById(iconId);

            if (field && icon) {
                if (field.type === 'password') {
                    field.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    field.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        }
    </script>
    @endpush
</x-guest-layout>