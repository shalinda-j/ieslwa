@extends('admin.layouts.app')

@section('title', 'Users')
@section('page-title', 'Admin Users')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <p class="text-slate-600 text-sm">Manage admin user accounts and permissions</p>
    <div class="flex items-center gap-3">
        <button type="button" id="bulk-delete-btn" onclick="openBulkDeleteModal()" class="btn-admin-danger" disabled style="opacity: 0.5; cursor: not-allowed;" title="Select users to enable bulk delete">
            <i class="fas fa-trash" aria-hidden="true"></i> Delete Selected (<span id="bulk-count">0</span>)
        </button>
        <a href="{{ route('admin.users.create') }}" class="btn-admin-primary">
            <i class="fas fa-user-plus" aria-hidden="true"></i> Add New Admin
        </a>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">Admin Users</h3>
        <span class="badge badge-info">{{ count($users ?? []) }} users</span>
    </div>

    @if(isset($users) && $users->count() > 0)
    <table class="admin-table">
        <thead>
            <tr>
                <th scope="col" class="w-12">
                    <input type="checkbox" id="select-all" aria-label="Select all users" class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer">
                </th>
                <th scope="col">User</th>
                <th scope="col">Email</th>
                <th scope="col">Role</th>
                <th scope="col">Status</th>
                <th scope="col">Created</th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    @if($user->id !== auth('web')->id())
                        <input type="checkbox" value="{{ $user->id }}" class="user-checkbox w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 cursor-pointer" onchange="updateBulkCount()">
                    @else
                        <input type="checkbox" disabled class="w-4 h-4 rounded border-slate-300 opacity-30" title="You cannot delete your own account">
                    @endif
                </td>
                <td>
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center font-bold text-white text-sm shadow-sm">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <span class="font-medium text-slate-800">{{ $user->name }}</span>
                    </div>
                </td>
                <td class="text-slate-600">{{ $user->email }}</td>
                <td>
                    @forelse($user->roles as $role)
                        <span class="badge badge-primary">{{ $role->name }}</span>
                    @empty
                        <span class="badge badge-neutral">No role</span>
                    @endforelse
                </td>
                <td>
                    <span class="flex items-center gap-1.5">
                        <span class="status-dot {{ $user->is_active ? 'status-active' : 'status-inactive' }}"></span>
                        <span class="text-xs {{ $user->is_active ? 'text-emerald-600' : 'text-slate-400' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                    </span>
                </td>
                <td class="text-slate-500 text-sm">{{ $user->created_at?->format('M d, Y') }}</td>
                <td>
                    <div class="table-action-group">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="table-action-btn table-action-btn-edit" aria-label="Edit {{ $user->name }}" title="Edit">
                            <i class="fas fa-pen text-xs" aria-hidden="true"></i>
                        </a>
                        @if($user->id !== auth('web')->id())
                        <button type="button" onclick="confirmDelete({{ $user->id }})" class="table-action-btn table-action-btn-delete" aria-label="Delete {{ $user->name }}" title="Delete">
                            <i class="fas fa-trash text-xs" aria-hidden="true"></i>
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="fas fa-users-cog text-3xl text-slate-300" aria-hidden="true"></i>
        </div>
        <h4 class="empty-state-title">No Admin Users Found</h4>
        <p class="empty-state-desc">There are no admin users in the system yet.</p>
        <a href="{{ route('admin.users.create') }}" class="empty-state-action">
            <i class="fas fa-plus" aria-hidden="true"></i> Add First Admin
        </a>
    </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal"
     class="fixed inset-0 z-50 hidden"
     role="dialog"
     aria-modal="true"
     aria-labelledby="delete-modal-title"
     aria-hidden="true"
     x-data="{ show: false }">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm modal-overlay" @click="AccessibleModal.close('delete-modal')" aria-hidden="true"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 transform transition-all" role="document" x-on:click.stop>
            <div class="flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-2xl text-red-600" aria-hidden="true"></i>
            </div>
            <h3 id="delete-modal-title" class="text-lg font-bold text-slate-800 text-center mb-2">Delete Admin User?</h3>
            <p class="text-slate-600 text-sm text-center mb-6">This action cannot be undone. The user will lose all access immediately.</p>
            <div class="flex gap-3 justify-center">
                <button @click="AccessibleModal.close('delete-modal')" class="btn-admin-secondary">Cancel</button>
                <form id="delete-form" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-admin-danger">
                        <i class="fas fa-trash" aria-hidden="true"></i> Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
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
                <button type="button" @click="AccessibleModal.close('bulk-delete-modal')" class="btn-admin-secondary">Cancel</button>
                <form id="bulk-delete-form" method="POST" action="{{ route('admin.users.bulk-destroy') }}" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-admin-danger">
                        <i class="fas fa-trash" aria-hidden="true"></i> Delete <span id="bulk-delete-count-confirm">0</span> User(s)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(userId) {
        const modal = document.getElementById('delete-modal');
        const form = document.getElementById('delete-form');
        form.action = '{{ route("admin.users.destroy", 0) }}'.replace('0', userId);
        AccessibleModal.open('delete-modal');
    }

    function updateBulkCount() {
        const checked = document.querySelectorAll('input.user-checkbox:checked').length;
        const btn = document.getElementById('bulk-delete-btn');
        document.getElementById('bulk-count').textContent = checked;
        if (checked > 0) {
            btn.disabled = false;
            btn.removeAttribute('style');
        } else {
            btn.disabled = true;
            btn.style.opacity = '0.5';
            btn.style.cursor = 'not-allowed';
        }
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
