@extends('admin.layouts.app')

@section('title', 'Edit Member')
@section('page-title', 'Edit Member Application')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.members.show', $member->id) }}" class="text-slate-500 hover:text-slate-700 flex items-center transition">
        <i class="fas fa-arrow-left mr-2"></i> Back to Details
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6" x-data="{ loading: false }">
    <form action="{{ route('admin.members.update', $member->id) }}" method="POST" @submit="loading = true">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Personal Info -->
            <div class="md:col-span-2">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Personal Information</h3>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Membership Type
                    <x-help-tip title="Membership Type" text="The tier this member belongs to. Determines fees and benefits shown to them." />
                </label>
                <select name="membership_type_id" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                    @foreach($membershipTypes as $type)
                        <option value="{{ $type->id }}" {{ old('membership_type_id', $member->membership_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('membership_type_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                <select name="title" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                    @foreach(['Mr', 'Mrs', 'Miss', 'Ms', 'Dr', 'Prof', 'Rev'] as $title)
                        <option value="{{ $title }}" {{ old('title', $member->title) == $title ? 'selected' : '' }}>{{ $title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" required>
                @error('first_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" required>
                @error('last_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $member->email) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500" required>
                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

             <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

             <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mobile</label>
                <input type="text" name="mobile" value="{{ old('mobile', $member->mobile) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $member->date_of_birth?->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Address</label>
                <div x-data="characterCounter(500)">
                    <textarea name="address" rows="3" maxlength="500" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">{{ old('address', $member->address) }}</textarea>
                    <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                        {{ strlen(old('address', $member->address)) }}/500
                    </span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $member->city) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Country</label>
                <input type="text" name="country" value="{{ old('country', $member->country) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <!-- Professional Info -->
            <div class="md:col-span-2 mt-4">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Professional Information</h3>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Qualification</label>
                <input type="text" name="qualification" value="{{ old('qualification', $member->qualification) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Institution</label>
                <input type="text" name="institution" value="{{ old('institution', $member->institution) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Current Employer</label>
                <input type="text" name="current_employer" value="{{ old('current_employer', $member->current_employer) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Job Title</label>
                <input type="text" name="job_title" value="{{ old('job_title', $member->job_title) }}" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <!-- Admin Only -->
            <div class="md:col-span-2 mt-4">
                <h3 class="text-lg font-semibold text-slate-800 mb-4 border-b border-slate-100 pb-2">Admin Section</h3>
            </div>

             <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status
                    <x-help-tip title="Member Status" text="Approved grants full member access. Suspended blocks login but keeps the record." tone="warn" />
                </label>
                <select name="status" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">
                    @foreach(\App\Enums\MemberStatus::cases() as $statusOption)
                        <option value="{{ $statusOption->value }}" {{ old('status', $member->status) == $statusOption->value ? 'selected' : '' }}>{{ $statusOption->label() }}</option>
                    @endforeach
                </select>
                @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Internal Notes
                    <x-help-tip title="Internal Notes" text="Admin-only notes. Never shown to the member or on the public site." />
                </label>
                <div x-data="characterCounter(1000)">
                    <textarea name="notes" rows="4" maxlength="1000" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $member->notes) }}</textarea>
                    <span class="char-counter text-xs mt-1 block text-gray-400" :class="getCounterClass()">
                        {{ strlen(old('notes', $member->notes)) }}/1000
                    </span>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t border-slate-100">
            <button type="button" onclick="history.back()" class="bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50 transition mr-4">
                Cancel
            </button>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <span x-show="!loading">Save Changes</span>
                <span x-show="loading" style="display: none;">Saving...</span>
            </button>
        </div>
    </form>
</div>
@endsection
