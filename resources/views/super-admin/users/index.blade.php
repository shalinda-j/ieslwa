@extends('admin.layouts.app')

@section('title', 'Manage Admins')
@section('page-title', 'Manage System Users')

@section('content')
<div x-data="{ showDeleteModal: false, userToDelete: null }">
<x-super-admin-breadcrumbs :items="[['title' => 'Admins']]" />

<!-- Delete Confirmation Modal -->
<div class="fixed inset-0 z-50 overflow-y-auto" x-show="showDeleteModal" x-cloak>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity" x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-gray-500 opacity-75" @click="showDeleteModal = false"></div>
        </div>
        <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl" x-show="showDeleteModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 rounded-full">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl" aria-hidden="true"></i>
            </div>
            <div class="mt-3 text-center sm:mt-5">
                <h3 class="text-lg font-bold leading-6 text-slate-900">Delete User</h3>
                <div class="mt-2">
                    <p class="text-sm text-slate-500">Are you sure you want to delete this user? This action cannot be undone. The user will permanently lose access to the system.</p>
                </div>
            </div>
            <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3">
                <button type="button" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-slate-700 bg-white border border-slate-300 rounded-lg shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:col-start-1 sm:text-sm" @click="showDeleteModal = false">
                    Cancel
                </button>
                <form :action="userToDelete" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-lg shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm">
                        Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center">
        <h2 class="font-bold text-slate-800">System Users</h2>
        <div class="flex items-center gap-3">
            <button type="button" id="bulk-delete-btn" onclick="openBulkDeleteModal()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm font-medium inline-flex items-center disabled:opacity-50 disabled:cursor-not-allowed" disabled title="Select users to enable bulk delete">
                <i class="fas fa-trash mr-2" aria-hidden="true"></i> Delete Selected (<span id="bulk-count">0</span>)
            </button>
            <a href="{{ route('super-admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium inline-flex items-center">
                <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add New User
            </a>
        </div>
    </div>
    
    @if($users->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-700 uppercase font-bold text-xs">
                <tr>
                    <th scope="col" class="px-6 py-4 w-12">
                        <input type="checkbox" id="select-all" aria-label="Select all users" class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer">
                    </th>
                    <th scope="col" class="px-6 py-4">Name</th>
                    <th scope="col" class="px-6 py-4">Email</th>
                    <th scope="col" class="px-6 py-4">Role</th>
                    <th scope="col" class="px-6 py-4">Status</th>
                    <th scope="col" class="px-6 py-4">Joined</th>
                    <th scope="col" class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        @if(!\App\Support\AdministrativeRole::userIsSuperAdmin($user))
                            <input type="checkbox" value="{{ $user->id }}" class="user-checkbox w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer" onchange="updateBulkCount()">
                        @else
                            <input type="checkbox" disabled class="w-4 h-4 rounded border-slate-300 opacity-30" title="Super Admin accounts cannot be deleted">
                        @endif
                    </td>
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $user->name }}</td>
                    <td class="px-6 py-4">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @foreach($user->roles as $role)
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full 
                                {{\App\Support\AdministrativeRole::isSuperAdmin($role->name) ? 'bg-purple-100 text-purple-700' : 
                                   (strtolower($role->name) === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ $role->name }}
                            </span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $user->is_active ? 'Active' : 'Blocked' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end space-x-2">
                            @if(!\App\Support\AdministrativeRole::userIsSuperAdmin($user))
                            <form action="{{ route('super-admin.users.toggle-status', $user) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 text-xs font-bold rounded-lg transition {{ $user->is_active ? 'text-amber-600 bg-amber-50 hover:bg-amber-100' : 'text-green-600 bg-green-50 hover:bg-green-100' }}" 
                                        onclick="return confirm('Are you sure you want to {{ $user->is_active ? 'block' : 'activate' }} this user?')"
                                        aria-label="{{ $user->is_active ? 'Block user' : 'Activate user' }}">
                                    <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }} mr-1" aria-hidden="true"></i>
                                    {{ $user->is_active ? 'Block' : 'Activate' }}
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('super-admin.users.edit', $user) }}" class="px-3 py-1.5 text-xs font-bold rounded-lg text-blue-600 bg-blue-50 hover:bg-blue-100 transition" aria-label="Edit user">
                                <i class="fas fa-edit mr-1" aria-hidden="true"></i> Edit
                            </a>
                            @if(!\App\Support\AdministrativeRole::userIsSuperAdmin($user))
                            <button type="button" class="px-3 py-1.5 text-xs font-bold rounded-lg text-red-600 bg-red-50 hover:bg-red-100 transition" 
                                    @click="userToDelete = '{{ route('super-admin.users.destroy', $user) }}'; showDeleteModal = true"
                                    aria-label="Delete user">
                                <i class="fas fa-trash mr-1" aria-hidden="true"></i> Delete
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-slate-100">
        {{ $users->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="p-12 text-center">
        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-users-slash text-3xl text-slate-400" aria-hidden="true"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-2">No Users Found</h3>
        <p class="text-slate-500 mb-6">Get started by creating your first system user.</p>
        <a href="{{ route('super-admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
            <i class="fas fa-plus mr-2" aria-hidden="true"></i> Add First User
        </a>
    </div>
    @endif
</div>

<!-- Bulk Delete Confirmation Modal -->
<div id="bulk-delete-modal"
     class="fixed inset-0 z-50 hidden"
     role="dialog"
     aria-modal="true"
     aria-labelledby="bulk-delete-modal-title"
     aria-hidden="true"
     x-data="{ show: false }">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm modal-overlay" @click="AccessibleModal.close('bulk-delete-modal')" aria-hidden="true"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 transform transition-all" role="document" x-on:click.stop>
            <div class="flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-2xl text-red-600" aria-hidden="true"></i>
            </div>
            <h3 id="bulk-delete-modal-title" class="text-lg font-bold text-slate-800 text-center mb-2">Delete Selected Users?</h3>
            <p class="text-slate-600 text-sm text-center mb-6">
                You are about to permanently delete <strong id="bulk-delete-count">0</strong> user(s).
                This action cannot be undone and the users will lose all access immediately.
            </p>
            <div class="flex gap-3 justify-center">
                <button type="button" onclick="AccessibleModal.close('bulk-delete-modal')" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg shadow-sm hover:bg-slate-50 transition">Cancel</button>
                <form id="bulk-delete-form" method="POST" action="{{ route('super-admin.users.bulk-destroy') }}" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg shadow-sm hover:bg-red-700 transition inline-flex items-center">
                        <i class="fas fa-trash mr-2" aria-hidden="true"></i> Delete <span id="bulk-delete-count-confirm">0</span> User(s)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
    function updateBulkCount() {
        const checked = document.querySelectorAll('input.user-checkbox:checked').length;
        const btn = document.getElementById('bulk-delete-btn');
        document.getElementById('bulk-count').textContent = checked;
        btn.disabled = checked === 0;
    }

    function openBulkDeleteModal() {
        const checked = document.querySelectorAll('input.user-checkbox:checked');
        if (checked.length === 0) {
            return;
        }
        document.getElementById('bulk-delete-count').textContent = checked.length;
        document.getElementById('bulk-delete-count-confirm').textContent = checked.length;
        AccessibleModal.open('bulk-delete-modal');
    }

    document.getElementById('select-all')?.addEventListener('change', function () {
        document.querySelectorAll('input.user-checkbox').forEach(cb => { cb.checked = this.checked; });
        updateBulkCount();
    });

    document.getElementById('bulk-delete-form')?.addEventListener('submit', function () {
        this.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
        document.querySelectorAll('input.user-checkbox:checked').forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = cb.value;
            this.appendChild(input);
        });
    });
</script>
@endpush
@endsection
