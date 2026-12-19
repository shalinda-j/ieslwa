@extends('admin.layouts.app')

@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')
<div class="max-w-4xl space-y-6">
    <!-- Status Messages -->
    @if(session('status') === 'profile-updated')
    <div class="bg-green-50 border border-green-200 rounded-xl p-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-3" aria-hidden="true"></i>
            <p class="text-green-700 font-medium">Your profile has been updated successfully.</p>
        </div>
    </div>
    @endif

    @if(session('status') === 'cancellation-requested')
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
        <div class="flex items-center">
            <i class="fas fa-clock text-yellow-500 mr-3" aria-hidden="true"></i>
            <p class="text-yellow-700 font-medium">Membership cancellation request submitted. Admin will review your request.</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle text-red-500 mr-3" aria-hidden="true"></i>
            <p class="text-red-700 font-medium">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <!-- Profile Information -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6" x-data="{ loading: false }">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800">
                    <i class="fas fa-user-circle text-blue-600 mr-2" aria-hidden="true"></i>
                    Profile Information
                </h3>
                <p class="text-sm text-slate-500 mt-1">Update your account's profile information and email address.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}" @submit="loading = true">
            @csrf
            @method('patch')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                        Full Name <span class="text-red-500" aria-label="required">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           autocomplete="name"
                           aria-required="true"
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('name') border-red-500 @enderror"
                           placeholder="Enter your full name">
                    @error('name')
                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        Email Address <span class="text-red-500" aria-label="required">*</span>
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           autocomplete="email"
                           aria-required="true"
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('email') border-red-500 @enderror"
                           placeholder="Enter your email address">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                    @if($user->email_verified_at === null)
                    <p class="mt-2 text-sm text-yellow-600">
                        <i class="fas fa-exclamation-triangle mr-1" aria-hidden="true"></i>
                        Your email address is unverified.
                    </p>
                    @endif
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-save mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Save Changes</span>
                    <span x-show="loading" style="display: none;">Saving...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Update Password -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6" x-data="{ loading: false }">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800">
                    <i class="fas fa-lock text-blue-600 mr-2" aria-hidden="true"></i>
                    Update Password
                </h3>
                <p class="text-sm text-slate-500 mt-1">Ensure your account is using a long, random password to stay secure.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('password.update') }}" @submit="loading = true">
            @csrf
            @method('patch')

            <div class="grid grid-cols-1 gap-6">
                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700 mb-2">
                        Current Password <span class="text-red-500" aria-label="required">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               required
                               autocomplete="current-password"
                               aria-required="true"
                               class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('current_password') border-red-500 @enderror"
                               placeholder="Enter current password">
                        <button type="button"
                                onclick="togglePasswordField('current_password')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                aria-label="Toggle current password visibility">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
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
                               class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('password') border-red-500 @enderror"
                               placeholder="Enter new password (min 8 characters)">
                        <button type="button"
                                onclick="togglePasswordField('password')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                aria-label="Toggle new password visibility">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">
                        Confirm Password <span class="text-red-500" aria-label="required">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               required
                               autocomplete="new-password"
                               aria-required="true"
                               class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                               placeholder="Confirm new password">
                        <button type="button"
                                onclick="togglePasswordField('password_confirmation')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                aria-label="Toggle confirm password visibility">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-6 flex items-center gap-4">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="loading">
                    <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                    <i class="fas fa-key mr-2" x-show="!loading" aria-hidden="true"></i>
                    <span x-show="!loading">Update Password</span>
                    <span x-show="loading" style="display: none;">Updating...</span>
                </button>
            </div>
        </form>
    </div>

    @if($user->member)
    <!-- Membership Information -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-800">
                <i class="fas fa-id-card text-blue-600 mr-2" aria-hidden="true"></i>
                Membership Information
            </h3>
            <p class="text-sm text-slate-500 mt-1">Your membership details.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-500 mb-1">Membership Number</label>
                <p class="text-slate-800 font-medium">{{ $user->member->membership_number ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-500 mb-1">Membership Type</label>
                <p class="text-slate-800 font-medium">{{ $user->member->membershipType?->name ?? 'N/A' }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-500 mb-1">Status</label>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($user->member->status === 'approved') bg-green-100 text-green-800
                    @elseif($user->member->status === 'pending') bg-yellow-100 text-yellow-800
                    @elseif($user->member->status === 'cancel_requested') bg-orange-100 text-orange-800
                    @else bg-slate-100 text-slate-800
                    @endif">
                    {{ str_replace('_', ' ', ucfirst($user->member->status)) }}
                </span>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-500 mb-1">Joined Date</label>
                <p class="text-slate-800 font-medium">{{ $user->member->created_at->format('M d, Y') }}</p>
            </div>
        </div>

        @if($user->member->status === 'approved')
        <!-- Request Cancellation -->
        <div class="mt-6 pt-6 border-t border-slate-200">
            <form method="POST" action="{{ route('admin.profile.cancel-membership') }}" x-data="{ showReason: false, loading: false }">
                @csrf
                <div class="flex items-start gap-4">
                    <button type="button"
                            @click="showReason = true"
                            class="bg-red-50 hover:bg-red-100 text-red-600 px-4 py-2 rounded-lg transition text-sm font-medium border border-red-200">
                        <i class="fas fa-times-circle mr-2" aria-hidden="true"></i>
                        Request Membership Cancellation
                    </button>
                </div>

                <div x-show="showReason" x-transition class="mt-4">
                    <label for="reason" class="block text-sm font-medium text-slate-700 mb-2">
                        Reason for Cancellation
                    </label>
                    <textarea id="reason"
                              name="reason"
                              rows="3"
                              class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                              placeholder="Please provide a reason for your cancellation request..."></textarea>
                    <div class="mt-3 flex gap-3">
                        <button type="submit"
                                @click="loading = true"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition text-sm font-medium disabled:opacity-50"
                                :disabled="loading">
                            <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                            <span x-show="!loading">Submit Request</span>
                            <span x-show="loading" style="display: none;">Submitting...</span>
                        </button>
                        <button type="button"
                                @click="showReason = false"
                                class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg transition text-sm font-medium">
                            Cancel
                        </button>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>
    @endif

    <!-- Delete Account -->
    <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-red-600">
                <i class="fas fa-exclamation-triangle mr-2" aria-hidden="true"></i>
                Delete Account
            </h3>
            <p class="text-sm text-slate-500 mt-1">Permanently delete your account and all associated data. This action cannot be undone.</p>
        </div>

        <form method="POST" action="{{ route('admin.profile.destroy') }}" x-data="{ confirmed: false, loading: false }">
            @csrf
            @method('delete')

            <div class="mb-4">
                <label for="delete_password" class="block text-sm font-medium text-slate-700 mb-2">
                    Password <span class="text-red-500" aria-label="required">*</span>
                </label>
                <div class="relative">
                    <input type="password"
                           id="delete_password"
                           name="password"
                           required
                           autocomplete="current-password"
                           aria-required="true"
                           x-model="deletePassword"
                           class="w-full border border-slate-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-red-500 focus:border-transparent transition"
                           placeholder="Enter your password to confirm deletion">
                    <button type="button"
                            onclick="togglePasswordField('delete_password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                            aria-label="Toggle password visibility">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center gap-3 mb-4">
                <input type="checkbox"
                       id="confirm_delete"
                       x-model="confirmed"
                       class="w-4 h-4 text-red-600 border-slate-300 rounded focus:ring-red-500">
                <label for="confirm_delete" class="text-sm text-slate-700">
                    I understand this action is permanent and cannot be undone.
                </label>
            </div>

            <button type="submit"
                    @click="loading = true"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="!confirmed || loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <i class="fas fa-trash mr-2" x-show="!loading" aria-hidden="true"></i>
                <span x-show="!loading">Delete Account</span>
                <span x-show="loading" style="display: none;">Deleting...</span>
            </button>
        </form>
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
@endsection