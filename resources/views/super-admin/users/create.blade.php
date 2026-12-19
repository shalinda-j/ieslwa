@extends('admin.layouts.app')

@section('title', 'Create User')
@section('page-title', 'Create New User')

@section('content')
<x-super-admin-breadcrumbs :items="[['title' => 'Admins', 'url' => route('super-admin.users.index')], ['title' => 'Create User']]" />

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
    <form action="{{ route('super-admin.users.store') }}" method="POST" x-data="{ loading: false }">
        @csrf
        
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
            <input type="text" id="name" name="name" class="input" required aria-describedby="name-hint">
            <p id="name-hint" class="mt-1 text-xs text-slate-500">Enter the user's full name as it will appear in the system.</p>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
            <input type="email" id="email" name="email" class="input" required aria-describedby="email-hint">
            <p id="email-hint" class="mt-1 text-xs text-slate-500">This will be used for login and notifications.</p>
        </div>

        <div class="mb-4">
            <label for="role" class="block text-sm font-bold text-slate-700 mb-2">Role</label>
            <select id="role" name="role" class="input" aria-describedby="role-hint">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                @endforeach
            </select>
            <p id="role-hint" class="mt-1 text-xs text-slate-500">Select the appropriate permission level for this user.</p>
        </div>

        <div class="mb-6 grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                <input type="password" id="password" name="password" class="input" required aria-describedby="password-requirements">
                <p id="password-requirements" class="mt-1 text-xs text-slate-500">Min 8 characters, including uppercase, lowercase, number, and special character.</p>
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-2">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="input" required aria-describedby="confirm-hint">
                <p id="confirm-hint" class="mt-1 text-xs text-slate-500">Re-enter the password to confirm.</p>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('super-admin.users.index') }}" class="px-4 py-2 text-slate-600 hover:text-slate-800 font-medium">Cancel</a>
            <button type="submit" class="btn btn-primary disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading" @click="loading = true">
                <span x-show="!loading">Create User</span>
                <span x-show="loading" class="flex items-center">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Creating...
                </span>
            </button>
        </div>
    </form>
</div>
@endsection
