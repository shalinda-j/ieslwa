<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Services\MenuService;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    /**
     * Display menu builder
     */
    public function builder(Request $request)
    {
        $menus = Menu::with('allItems')->get();
        $selectedMenu = null;

        if ($request->has('menu')) {
            $selectedMenu = Menu::with('allItems')->find($request->menu);
        }

        return view('admin.menus.builder', compact('menus', 'selectedMenu'));
    }

    /**
     * Load menu by location (AJAX)
     */
    public function loadMenuByLocation($location)
    {
        $menu = Menu::where('location', $location)->where('is_active', true)->first();

        if (! $menu) {
            return response()->json([
                'success' => false,
                'message' => 'No active menu found for this location',
            ]);
        }

        $items = MenuItem::where('menu_id', $menu->id)
            ->whereNull('parent_id')
            ->where('is_visible', true)
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'menu_id' => $menu->id,
            'items' => $items,
        ]);
    }

    /**
     * Get single menu item (AJAX)
     */
    public function getMenuItem($id)
    {
        $item = MenuItem::findOrFail($id);

        return response()->json([
            'success' => true,
            'item' => $item,
        ]);
    }

    /**
     * Update menu item (AJAX)
     */
    public function updateMenuItem(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'type' => 'required|in:page,custom,category',
            'target' => 'required|in:_self,_blank',
            'icon' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_visible' => 'boolean',
        ]);

        $validated['is_visible'] = $request->boolean('is_visible');
        $validated['order'] = $validated['order'] ?? 0;

        $item->update($validated);

        // Clear menu cache
        $menu = $item->menu;
        $this->menuService->clearCache($menu->location);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Menu item updated successfully!',
            ]);
        }

        return redirect()->route('admin.menus.builder', ['menu' => $menu->id])
            ->with('success', 'Menu item updated successfully!');
    }

    /**
     * Delete menu item (AJAX)
     */
    public function deleteMenuItem($id)
    {
        $item = MenuItem::findOrFail($id);
        $menu = $item->menu;

        $item->delete();

        // Clear menu cache
        $this->menuService->clearCache($menu->location);

        return response()->json([
            'success' => true,
            'message' => 'Menu item deleted successfully!',
        ]);
    }

    /**
     * Toggle menu item visibility (AJAX)
     */
    public function toggleItemVisibility(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $item->update([
            'is_visible' => $request->input('is_visible', false),
        ]);

        // Clear menu cache
        $menu = $item->menu;
        $this->menuService->clearCache($menu->location);

        return response()->json([
            'success' => true,
            'message' => 'Visibility updated successfully!',
        ]);
    }

    /**
     * Display a listing of menus
     */
    public function index()
    {
        return redirect()->route('admin.menus.builder');
    }

    public function create()
    {
        return redirect()->route('admin.menus.builder');
    }

    public function show(Menu $menu)
    {
        return redirect()->route('admin.menus.builder', ['menu' => $menu->id]);
    }

    public function edit(Menu $menu)
    {
        return redirect()->route('admin.menus.builder', ['menu' => $menu->id]);
    }

    /**
     * Store a new menu
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:menus,name|max:255',
            'location' => 'required|in:header,footer,topbar',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu created successfully!');
    }

    /**
     * Update menu
     */
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:menus,name,'.$menu->id,
            'location' => 'required|in:header,footer,topbar',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu updated successfully!');
    }

    /**
     * Delete menu
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu deleted successfully!');
    }

    /**
     * Store menu item
     */
    public function storeItem(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:menu_items,id',
            'title' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'type' => 'required|in:page,custom,category',
            'target' => 'required|in:_self,_blank',
            'icon' => 'nullable|string|max:100',
            'order' => 'integer|min:0',
            'is_visible' => 'boolean',
        ]);

        $validated['menu_id'] = $menu->id;
        $validated['is_visible'] = $request->has('is_visible');
        $validated['order'] = $validated['order'] ?? 0;

        MenuItem::create($validated);

        // Clear menu cache
        $this->menuService->clearCache($menu->location);

        return redirect()->route('admin.menus.builder')
            ->with('success', 'Menu item added successfully!');
    }

    /**
     * Reorder menu items
     */
    public function reorderItems(Request $request, Menu $menu)
    {
        $items = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.order' => 'required|integer',
            'items.*.parent_id' => 'nullable|exists:menu_items,id',
        ]);

        $this->menuService->reorderItems($items['items']);

        return response()->json(['success' => true, 'message' => 'Menu items reordered successfully!']);
    }
}
