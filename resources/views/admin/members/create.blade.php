@extends('admin.layouts.app')

@section('title', 'Add Member')
@section('page-title', 'Add Member')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['title' => 'Members', 'url' => route('admin.members.index')],
        ['title' => 'Add Member']
    ]" />
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Add Member</h1>
        <p class="text-sm text-slate-500 mt-1">Create a new member record with profile, professional details and membership status.</p>
    </div>
    <a href="{{ route('admin.members.index') }}"
       class="inline-flex items-center gap-2 px-3 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold rounded-xl transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
        <i class="fas fa-arrow-left" aria-hidden="true"></i> Back to members
    </a>
</div>

@if($errors->any())
<div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg mb-6" role="alert">
    <p class="font-semibold flex items-center gap-2"><i class="fas fa-exclamation-circle" aria-hidden="true"></i> Please fix the errors below</p>
</div>
@endif

<form action="{{ route('admin.members.store') }}"
      method="POST"
      x-data="{ dirty: false }"
      @input.once="dirty = true"
      @change.once="dirty = true"
      @submit="dirty = false"
      @beforeunload.window="if (dirty) $event.preventDefault()"
      class="space-y-6">
    @csrf

    {{-- Personal --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Personal Information</h2>
        </div>
        <fieldset class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <legend class="sr-only">Personal Information</legend>

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Title</label>
                <select id="title" name="title" class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    <option value="">—</option>
                    @foreach(['Mr','Mrs','Miss','Ms','Dr','Prof','Rev'] as $t)
                        <option value="{{ $t }}" @selected(old('title') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div></div>

            <div>
                <label for="first_name" class="block text-sm font-medium text-slate-700 mb-1">First name <span class="text-red-500">*</span></label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 @error('first_name') border-red-400 @enderror">
                @error('first_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="last_name" class="block text-sm font-medium text-slate-700 mb-1">Last name <span class="text-red-500">*</span></label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 @error('last_name') border-red-400 @enderror">
                @error('last_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="date_of_birth" class="block text-sm font-medium text-slate-700 mb-1">Date of birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="gender" class="block text-sm font-medium text-slate-700 mb-1">Gender</label>
                <select id="gender" name="gender" class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    <option value="">—</option>
                    @foreach(['male','female','other'] as $g)
                        <option value="{{ $g }}" @selected(old('gender') === $g)>{{ ucfirst($g) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="nationality" class="block text-sm font-medium text-slate-700 mb-1">Nationality</label>
                <input type="text" id="nationality" name="nationality" value="{{ old('nationality') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
        </fieldset>
    </div>

    {{-- Contact --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Contact</h2>
        </div>
        <fieldset class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <legend class="sr-only">Contact</legend>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 @error('email') border-red-400 @enderror">
                @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="mobile" class="block text-sm font-medium text-slate-700 mb-1">Mobile</label>
                <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div></div>

            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Address</label>
                <textarea id="address" name="address" rows="2" class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('address') }}</textarea>
            </div>

            <div>
                <label for="city" class="block text-sm font-medium text-slate-700 mb-1">City</label>
                <input type="text" id="city" name="city" value="{{ old('city') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="state" class="block text-sm font-medium text-slate-700 mb-1">State</label>
                <input type="text" id="state" name="state" value="{{ old('state') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="postal_code" class="block text-sm font-medium text-slate-700 mb-1">Postal code</label>
                <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="country" class="block text-sm font-medium text-slate-700 mb-1">Country</label>
                <input type="text" id="country" name="country" value="{{ old('country') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
        </fieldset>
    </div>

    {{-- Professional --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Professional</h2>
        </div>
        <fieldset class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <legend class="sr-only">Professional</legend>

            <div>
                <label for="qualification" class="block text-sm font-medium text-slate-700 mb-1">Qualification</label>
                <input type="text" id="qualification" name="qualification" value="{{ old('qualification') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="institution" class="block text-sm font-medium text-slate-700 mb-1">Institution</label>
                <input type="text" id="institution" name="institution" value="{{ old('institution') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="year_of_graduation" class="block text-sm font-medium text-slate-700 mb-1">Year of graduation</label>
                <input type="number" id="year_of_graduation" name="year_of_graduation" min="1900" max="{{ date('Y') + 10 }}"
                       value="{{ old('year_of_graduation') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div></div>

            <div>
                <label for="current_employer" class="block text-sm font-medium text-slate-700 mb-1">Current employer</label>
                <input type="text" id="current_employer" name="current_employer" value="{{ old('current_employer') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="job_title" class="block text-sm font-medium text-slate-700 mb-1">Job title</label>
                <input type="text" id="job_title" name="job_title" value="{{ old('job_title') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div class="md:col-span-2">
                <label for="professional_experience" class="block text-sm font-medium text-slate-700 mb-1">Professional experience</label>
                <textarea id="professional_experience" name="professional_experience" rows="3"
                          class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('professional_experience') }}</textarea>
            </div>
        </fieldset>
    </div>

    {{-- Membership / Admin --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-900">Membership</h2>
        </div>
        <fieldset class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <legend class="sr-only">Membership</legend>

            <div>
                <label for="membership_type_id" class="block text-sm font-medium text-slate-700 mb-1">Membership type <span class="text-red-500">*</span></label>
                <select id="membership_type_id" name="membership_type_id" required
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 @error('membership_type_id') border-red-400 @enderror">
                    <option value="">— Select —</option>
                    @foreach($membershipTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('membership_type_id') == $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('membership_type_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status <span class="text-red-500">*</span></label>
                <select id="status" name="status" required
                        class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 @error('status') border-red-400 @enderror">
                    @foreach(\App\Enums\MemberStatus::cases() as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected(old('status', 'pending') === $statusOption->value)>{{ $statusOption->label() }}</option>
                    @endforeach
                </select>
                @error('status')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-slate-500 mt-1">Approval will record approver and timestamp automatically.</p>
            </div>

            <div>
                <label for="application_date" class="block text-sm font-medium text-slate-700 mb-1">Application date</label>
                <input type="date" id="application_date" name="application_date" value="{{ old('application_date', now()->format('Y-m-d')) }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="approval_date" class="block text-sm font-medium text-slate-700 mb-1">Approval date</label>
                <input type="date" id="approval_date" name="approval_date" value="{{ old('approval_date') }}"
                       class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Internal notes</label>
                <textarea id="notes" name="notes" rows="4"
                          class="w-full rounded-xl border-slate-300 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('notes') }}</textarea>
                <p class="text-xs text-slate-500 mt-1">Visible to administrators only.</p>
            </div>
        </fieldset>
    </div>

    {{-- Footer actions --}}
    <div class="flex flex-col sm:flex-row sm:justify-end gap-3">
        <a href="{{ route('admin.members.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-sm font-semibold rounded-xl transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            Cancel
        </a>
        <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
            <i class="fas fa-save" aria-hidden="true"></i> Create member
        </button>
    </div>
</form>
@endsection
