@extends('admin.layouts.app')

@section('title', 'Menu Builder')
@section('page-title', 'Menu Builder')

@push('styles')
<style>
    /* Professional Menu Builder Styles */
    .menu-builder-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        padding: 1.5rem 2rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .menu-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
    }

    .menu-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        background: linear-gradient(180deg, #ffffff 0%, #fafbfc 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .menu-card-header h3 {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .menu-card-header h3 i {
        color: #3b82f6;
        font-size: 1rem;
    }

    .menu-card-body {
        padding: 1.25rem;
    }

    /* Menu List Items */
    .menu-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .menu-list-item:last-child {
        margin-bottom: 0;
    }

    .menu-list-item:hover {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-color: rgba(59, 130, 246, 0.2);
        transform: translateX(4px);
    }

    .menu-list-item.active {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
    }

    .menu-list-item.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 60%;
        background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);
        border-radius: 0 4px 4px 0;
    }

    .menu-info {
        flex: 1;
    }

    .menu-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
    }

    .menu-meta {
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .menu-location-badge {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #4338ca;
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .menu-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-badge {
        font-size: 0.7rem;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.02em;
    }

    .status-badge.active {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #15803d;
    }

    .status-badge.inactive {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #64748b;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        background: transparent;
    }

    .action-btn.edit {
        color: #64748b;
    }

    .action-btn.edit:hover {
        background: #dbeafe;
        color: #2563eb;
    }

    .action-btn.delete {
        color: #64748b;
    }

    .action-btn.delete:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Menu Items */
    .menu-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid rgba(226, 232, 240, 0.5);
        transition: all 0.2s;
    }

    .menu-item-row:last-child {
        margin-bottom: 0;
    }

    .menu-item-row:hover {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-color: #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .menu-item-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
        font-size: 1rem;
        margin-right: 1rem;
    }

    .menu-item-info {
        flex: 1;
    }

    .menu-item-title {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
        margin-bottom: 0.15rem;
    }

    .menu-item-url {
        font-size: 0.8rem;
        color: #3b82f6;
        font-family: 'Monaco', 'Menlo', monospace;
    }

    .visibility-indicator {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .visibility-indicator.visible {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #16a34a;
    }

    .visibility-indicator.hidden {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #94a3b8;
    }

    /* Buttons */
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        padding: 0.625rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.25);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.35);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
    }

    .empty-state-icon {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
    }

    .empty-state-icon i {
        font-size: 2rem;
        color: #94a3b8;
    }

    .empty-state-title {
        font-weight: 600;
        color: #475569;
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        color: #94a3b8;
        font-size: 0.875rem;
        margin-bottom: 1.25rem;
    }

    /* Modal Enhancements */
    .modal-overlay {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        max-width: 480px;
        width: 100%;
        margin: 1rem;
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .modal-header {
        padding: 1.5rem 1.75rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header h3 {
        font-weight: 700;
        font-size: 1.25rem;
        color: #1e293b;
    }

    .modal-close {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        background: transparent;
    }

    .modal-close:hover {
        background: #f1f5f9;
        color: #64748b;
    }

    .modal-body {
        padding: 1.75rem;
    }

    .modal-footer {
        padding: 1.25rem 1.75rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        background: #fafbfc;
        border-radius: 0 0 20px 20px;
    }

    /* Form Inputs */
    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-weight: 600;
        font-size: 0.85rem;
        color: #475569;
        margin-bottom: 0.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s;
        background: #fafbfc;
    }

    .form-input:focus {
        outline: none;
        border-color: #3b82f6;
        background: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .form-checkbox-label {
        display: flex;
        align-items: center;
        cursor: pointer;
        gap: 0.75rem;
    }

    .form-checkbox {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        accent-color: #3b82f6;
    }

    .btn-secondary {
        background: white;
        color: #475569;
        border: 2px solid #e2e8f0;
        padding: 0.625rem 1.25rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-secondary:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
</style>
@endpush

@section('content')
<!-- Header Section -->
<div class="menu-builder-header">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800 mb-1">Navigation Menus</h2>
            <p class="text-slate-500 text-sm">Create and manage your website's navigation structure</p>
        </div>
        <button onclick="openCreateMenuModal()" class="btn-primary">
            <i class="fas fa-plus"></i>
            <span>Add Menu</span>
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Menu List -->
    <div class="menu-card">
        <div class="menu-card-header">
            <h3><i class="fas fa-layer-group"></i> Menus</h3>
            <span class="text-sm text-slate-400">{{ count($menus ?? []) }} total</span>
        </div>
        <div class="menu-card-body">
            @forelse($menus ?? [] as $menu)
            <div class="menu-list-item {{ $selectedMenu && $selectedMenu->id == $menu->id ? 'active' : '' }}"
                 onclick="selectMenu({{ $menu->id }})" data-menu-id="{{ $menu->id }}" style="position: relative;">
                <div class="menu-info">
                    <p class="menu-name">{{ $menu->name }}</p>
                    <div class="menu-meta">
                        <span class="menu-location-badge">{{ ucfirst($menu->location) }}</span>
                        <span>{{ $menu->allItems->count() }} items</span>
                    </div>
                </div>
                <div class="menu-actions">
                    <span class="status-badge {{ $menu->is_active ? 'active' : 'inactive' }}">
                        {{ $menu->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <button onclick="event.stopPropagation(); editMenu({{ $menu->id }}, '{{ $menu->name }}', '{{ $menu->location }}', {{ $menu->is_active ? 'true' : 'false' }})" class="action-btn edit" title="Edit">
                        <i class="fas fa-pen"></i>
                    </button>
                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" class="inline" onsubmit="event.stopPropagation(); return confirm('Delete this menu and all its items?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="action-btn delete" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <p class="empty-state-title">No menus yet</p>
                <p class="empty-state-text">Create your first navigation menu to get started</p>
                <button onclick="openCreateMenuModal()" class="btn-primary btn-primary-sm">
                    <i class="fas fa-plus"></i> Create Menu
                </button>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Menu Items -->
    <div class="lg:col-span-2 menu-card">
        <div class="menu-card-header">
            <h3>
                <i class="fas fa-list"></i>
                Menu Items
                @if(isset($selectedMenu) && $selectedMenu)
                    <span class="text-slate-400 font-normal text-sm ml-2">— {{ $selectedMenu->name }}</span>
                @endif
            </h3>
            @if(isset($selectedMenu) && $selectedMenu)
            <button onclick="openAddItemModal()" class="btn-primary btn-primary-sm">
                <i class="fas fa-plus"></i> Add Item
            </button>
            @endif
        </div>
        <div class="menu-card-body">
            @if(isset($selectedMenu) && $selectedMenu)
                @forelse($selectedMenu->allItems as $item)
                <div class="menu-item-row">
                    <div class="menu-item-icon">
                        @if($item->icon)
                        <i class="{{ $item->icon }}"></i>
                        @else
                        <i class="fas fa-link"></i>
                        @endif
                    </div>
                    <div class="menu-item-info">
                        <p class="menu-item-title">{{ $item->title }}</p>
                        <p class="menu-item-url">{{ $item->url ?? '—' }}</p>
                    </div>
                    <div class="menu-actions">
                        <div class="visibility-indicator {{ $item->is_visible ? 'visible' : 'hidden' }}" title="{{ $item->is_visible ? 'Visible' : 'Hidden' }}">
                            <i class="fas {{ $item->is_visible ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                        </div>
                        <button onclick="editMenuItem({{ $item->id }})" class="action-btn edit" title="Edit">
                            <i class="fas fa-pen"></i>
                        </button>
                        <button onclick="deleteMenuItem({{ $item->id }})" class="action-btn delete" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-list-ul"></i>
                    </div>
                    <p class="empty-state-title">No items in this menu</p>
                    <p class="empty-state-text">Add menu items to start building your navigation</p>
                    <button onclick="openAddItemModal()" class="btn-primary btn-primary-sm">
                        <i class="fas fa-plus"></i> Add Item
                    </button>
                </div>
                @endforelse
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-mouse-pointer"></i>
                    </div>
                    <p class="empty-state-title">Select a menu</p>
                    <p class="empty-state-text">Choose a menu from the left panel to view and edit its items</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create/Edit Menu Modal -->
<div id="menuModal"
     class="fixed inset-0 modal-overlay hidden items-center justify-center z-50"
     role="dialog"
     aria-modal="true"
     aria-labelledby="menuModalTitle"
     aria-hidden="true">
    <div class="modal-content" role="document" x-on:click.stop>
        <div class="modal-header">
            <h3 id="menuModalTitle">Create Menu</h3>
            <button onclick="closeMenuModal()" class="modal-close" aria-label="Close modal">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <form id="menuForm" method="POST" action="{{ route('admin.menus.store') }}">
            @csrf
            <div id="menuMethodField"></div>

            <div class="modal-body">
                <div class="form-group">
                    <label for="menuName" class="form-label">Menu Name *</label>
                    <input type="text" name="name" id="menuName" required class="form-input" placeholder="e.g., Main Navigation" aria-required="true">
                </div>

                <div class="form-group">
                    <label for="menuLocation" class="form-label">Location *</label>
                    <select name="location" id="menuLocation" required class="form-input" aria-required="true">
                        <option value="header">Header</option>
                        <option value="footer">Footer</option>
                        <option value="topbar">Top Bar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_active" id="menuActive" value="1" checked class="form-checkbox">
                        <span class="text-sm font-medium text-slate-700">Active</span>
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeMenuModal()" class="btn-secondary">Cancel</button>
                <button type="submit" id="menuSubmitBtn" class="btn-primary">Create Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- Add Menu Item Modal -->
<div id="itemModal"
     class="fixed inset-0 modal-overlay hidden items-center justify-center z-50"
     role="dialog"
     aria-modal="true"
     aria-labelledby="itemModalTitle"
     aria-hidden="true">
    <div class="modal-content" role="document" x-on:click.stop>
        <div class="modal-header">
            <h3 id="itemModalTitle">Add Menu Item</h3>
            <button onclick="closeItemModal()" class="modal-close" aria-label="Close modal">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <form id="itemForm" method="POST">
            @csrf
            <div id="itemMethodField"></div>

            <div class="modal-body">
                <div class="form-group">
                    <label for="itemTitle" class="form-label">Title *</label>
                    <input type="text" name="title" id="itemTitle" required class="form-input" placeholder="e.g., About Us" aria-required="true">
                </div>

                <div class="form-group">
                    <label for="itemUrl" class="form-label">URL</label>
                    <input type="text" name="url" id="itemUrl" class="form-input" placeholder="e.g., /about or https://example.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="itemType" class="form-label">Type *</label>
                        <select name="type" id="itemType" required class="form-input" aria-required="true">
                            <option value="custom">Custom Link</option>
                            <option value="page">Page</option>
                            <option value="category">Category</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="itemTarget" class="form-label">Target *</label>
                        <select name="target" id="itemTarget" required class="form-input" aria-required="true">
                            <option value="_self">Same Tab</option>
                            <option value="_blank">New Tab</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label for="itemIcon" class="form-label">Icon (FontAwesome)</label>
                        <input type="text" name="icon" id="itemIcon" class="form-input" placeholder="e.g., fas fa-home">
                    </div>

                    <div class="form-group">
                        <label for="itemOrder" class="form-label">Order</label>
                        <input type="number" name="order" id="itemOrder" value="0" min="0" class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_visible" id="itemVisible" value="1" checked class="form-checkbox">
                        <span class="text-sm font-medium text-slate-700">Visible</span>
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" onclick="closeItemModal()" class="btn-secondary">Cancel</button>
                <button type="submit" id="itemSubmitBtn" class="btn-primary">Add Item</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let selectedMenuId = {{ isset($selectedMenu) ? $selectedMenu->id : 'null' }};
let menuModalTrigger = null;
let itemModalTrigger = null;

function selectMenu(menuId) {
    window.location.href = '{{ route("admin.menus.builder") }}?menu=' + menuId;
}

function openCreateMenuModal(triggerBtn) {
    menuModalTrigger = triggerBtn || document.activeElement;
    document.getElementById('menuModalTitle').textContent = 'Create Menu';
    document.getElementById('menuSubmitBtn').textContent = 'Create Menu';
    document.getElementById('menuForm').action = '{{ route("admin.menus.store") }}';
    document.getElementById('menuMethodField').innerHTML = '';
    document.getElementById('menuName').value = '';
    document.getElementById('menuLocation').value = 'header';
    document.getElementById('menuActive').checked = true;

    AccessibleModal.open('menuModal', menuModalTrigger);
}

function editMenu(id, name, location, isActive, triggerBtn) {
    menuModalTrigger = triggerBtn || document.activeElement;
    document.getElementById('menuModalTitle').textContent = 'Edit Menu';
    document.getElementById('menuSubmitBtn').textContent = 'Update Menu';
    document.getElementById('menuForm').action = '/admin/menus/' + id;
    document.getElementById('menuMethodField').innerHTML = '@method("PUT")';
    document.getElementById('menuName').value = name;
    document.getElementById('menuLocation').value = location;
    document.getElementById('menuActive').checked = isActive;

    AccessibleModal.open('menuModal', menuModalTrigger);
}

function closeMenuModal() {
    AccessibleModal.close('menuModal');
}

function openAddItemModal(triggerBtn) {
    if (!selectedMenuId) {
        alert('Please select a menu first');
        return;
    }
    itemModalTrigger = triggerBtn || document.activeElement;
    document.getElementById('itemModalTitle').textContent = 'Add Menu Item';
    document.getElementById('itemSubmitBtn').textContent = 'Add Item';
    document.getElementById('itemForm').action = '/admin/menus/' + selectedMenuId + '/items';
    document.getElementById('itemMethodField').innerHTML = '';
    document.getElementById('itemTitle').value = '';
    document.getElementById('itemUrl').value = '';
    document.getElementById('itemType').value = 'custom';
    document.getElementById('itemTarget').value = '_self';
    document.getElementById('itemIcon').value = '';
    document.getElementById('itemOrder').value = '0';
    document.getElementById('itemVisible').checked = true;

    AccessibleModal.open('itemModal', itemModalTrigger);
}

function closeItemModal() {
    AccessibleModal.close('itemModal');
}

function editMenuItem(id, triggerBtn) {
    itemModalTrigger = triggerBtn || document.activeElement;
    fetch('/admin/menus/item/' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = data.item;
                document.getElementById('itemModalTitle').textContent = 'Edit Menu Item';
                document.getElementById('itemSubmitBtn').textContent = 'Update Item';
                document.getElementById('itemForm').action = '/admin/menus/item/' + id;
                document.getElementById('itemMethodField').innerHTML = '@method("PUT")';
                document.getElementById('itemTitle').value = item.title;
                document.getElementById('itemUrl').value = item.url || '';
                document.getElementById('itemType').value = item.type;
                document.getElementById('itemTarget').value = item.target;
                document.getElementById('itemIcon').value = item.icon || '';
                document.getElementById('itemOrder').value = item.order || 0;
                document.getElementById('itemVisible').checked = item.is_visible;

                AccessibleModal.open('itemModal', itemModalTrigger);
            }
        });
}

function deleteMenuItem(id) {
    if (confirm('Are you sure you want to delete this menu item?')) {
        fetch('/admin/menus/item/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
}
</script>
@endpush
@endsection