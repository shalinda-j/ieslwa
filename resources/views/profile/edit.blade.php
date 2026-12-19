<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Profile Information -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-user-circle text-brand-600 mr-2" aria-hidden="true"></i>
                        Profile Information
                    </h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Update your account's profile information and email address.
                    </p>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <!-- Name -->
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Full Name <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   required
                                   autocomplete="name"
                                   aria-required="true"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('name') border-red-500 @enderror"
                                   placeholder="Enter your full name">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   required
                                   autocomplete="email"
                                   aria-required="true"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('email') border-red-500 @enderror"
                                   placeholder="Enter your email address">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center gap-4">
                            <button type="submit"
                                    class="inline-flex items-center px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-lg transition focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
                                    x-data="{ loading: false }"
                                    @click="loading = true"
                                    :disabled="loading"
                                    :class="{ 'opacity-50 cursor-not-allowed': loading }">
                                <i class="fas fa-save mr-2" aria-hidden="true"></i>
                                <span x-text="loading ? 'Saving...' : 'Save Changes'">Save Changes</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Password -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-lock text-brand-600 mr-2" aria-hidden="true"></i>
                        Update Password
                    </h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Ensure your account is using a long, random password to stay secure.
                    </p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('patch')

                        <!-- Current Password -->
                        <div class="mb-6">
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Current Password <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="current_password"
                                       name="current_password"
                                       required
                                       autocomplete="current-password"
                                       aria-required="true"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('current_password') border-red-500 @enderror"
                                       placeholder="Enter current password">
                                <button type="button"
                                        onclick="togglePasswordField('current_password')"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        aria-label="Toggle current password visibility">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                New Password <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       required
                                       autocomplete="new-password"
                                       aria-required="true"
                                       minlength="8"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition @error('password') border-red-500 @enderror"
                                       placeholder="Enter new password (min 8 characters)">
                                <button type="button"
                                        onclick="togglePasswordField('password')"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        aria-label="Toggle new password visibility">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                Confirm Password <span class="text-red-500" aria-label="required">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       required
                                       autocomplete="new-password"
                                       aria-required="true"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition"
                                       placeholder="Confirm new password">
                                <button type="button"
                                        onclick="togglePasswordField('password_confirmation')"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                                        aria-label="Toggle confirm password visibility">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center gap-4">
                            <button type="submit"
                                    class="inline-flex items-center px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-lg transition focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
                                    x-data="{ loading: false }"
                                    @click="loading = true"
                                    :disabled="loading"
                                    :class="{ 'opacity-50 cursor-not-allowed': loading }">
                                <i class="fas fa-key mr-2" aria-hidden="true"></i>
                                <span x-text="loading ? 'Updating...' : 'Update Password'">Update Password</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Browser Sessions (if available) -->
            @if(class_exists(\Laravel\Jetstream\Jetstream::class))
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-desktop text-brand-600 mr-2" aria-hidden="true"></i>
                        Browser Sessions
                    </h3>
                    <p class="text-sm text-gray-600 mb-6">
                        Manage and log out your active sessions on other browsers and devices.
                    </p>
                    <!-- Browser sessions content would go here -->
                </div>
            </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script>
        function togglePasswordField(fieldId) {
            const field = document.getElementById(fieldId);
            const button = field.nextElementSibling;
            const icon = button.querySelector('i');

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
    </script>
    @endpush
</x-app-layout>