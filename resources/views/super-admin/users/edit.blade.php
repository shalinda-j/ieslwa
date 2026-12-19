@extends('admin.layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User: ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-slate-100 p-6" x-data="{ loading: false }">
    <form action="{{ route('super-admin.users.update', $user) }}" method="POST" @submit="loading = true">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-bold text-slate-700 mb-2">Email Address</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-bold text-slate-700 mb-2">Role</label>
            <select name="role" class="w-full border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="p-4 bg-slate-50 rounded-lg mb-6 border border-slate-100">
            <h4 class="font-bold text-slate-700 mb-4 text-sm uppercase">Change Password (Optional)</h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-500 mb-2">New Password</label>
                    <input type="password" name="password" class="w-full border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-500 mb-2">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="w-full border-slate-200 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('super-admin.users.index') }}" class="px-4 py-2 text-slate-600 hover:text-slate-800 font-medium">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-bold transition disabled:opacity-50 disabled:cursor-not-allowed" :disabled="loading">
                <i class="fas fa-spinner fa-spin mr-2" x-show="loading" style="display: none;"></i>
                <span x-show="!loading">Update User</span>
                <span x-show="loading" style="display: none;">Updating...</span>
            </button>
        </div>
    </form>
</div>
@endsection
