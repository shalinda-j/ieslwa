<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Cache;

class MenuService
{
    /**
     * Get menu by location with caching
     */
    public function getMenuByLocation($location)
    {
        $cacheKey = "menu_{$location}";

        return Cache::remember($cacheKey, 3600, function () use ($location) {
            $menu = Menu::active()
                ->location($location)
                ->with(['items' => function ($query) {
                    $query->visible()->with('children');
                }])
                ->first();

            return $menu;
        });
    }

    /**
     * Build hierarchical menu structure
     */
    public function buildMenuTree($menuId)
    {
        $items = MenuItem::where('menu_id', $menuId)
            ->visible()
            ->orderBy('order')
            ->get();

        return $this->buildTree($items);
    }

    /**
     * Build tree structure from flat array
     */
    protected function buildTree($items, $parentId = null)
    {
        $branch = [];

        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $children = $this->buildTree($items, $item->id);
                if ($children) {
                    $item->children = $children;
                }
                $branch[] = $item;
            }
        }

        return $branch;
    }

    /**
     * Clear menu cache
     */
    public function clearCache($location = null)
    {
        if ($location) {
            Cache::forget("menu_{$location}");
        } else {
            Cache::forget('menu_header');
            Cache::forget('menu_footer');
            Cache::forget('menu_topbar');
        }
    }

    /**
     * Reorder menu items
     */
    public function reorderItems(array $items)
    {
        foreach ($items as $order => $itemData) {
            MenuItem::where('id', $itemData['id'])->update([
                'order' => $order,
                'parent_id' => $itemData['parent_id'] ?? null,
            ]);
        }

        $this->clearCache();
    }

    /**
     * Render menu HTML
     */
    public function renderMenu($location, $class = '')
    {
        $menu = $this->getMenuByLocation($location);

        if (! $menu || ! $menu->items) {
            return '';
        }

        return $this->renderMenuItems($menu->items, $class);
    }

    /**
     * Render menu items recursively
     */
    protected function renderMenuItems($items, $class = '', $isChild = false)
    {
        $html = '<ul class="'.$class.'">';

        foreach ($items as $item) {
            $hasChildren = $item->children && $item->children->count() > 0;
            $activeClass = request()->is(ltrim($item->url, '/')) ? 'active' : '';

            $html .= '<li class="'.$activeClass.($hasChildren ? ' has-dropdown' : '').'">';
            $html .= '<a href="'.$item->url.'" target="'.$item->target.'">';

            if ($item->icon) {
                $html .= '<i class="'.$item->icon.'"></i> ';
            }

            $html .= $item->title.'</a>';

            if ($hasChildren) {
                $html .= $this->renderMenuItems($item->children, 'dropdown-menu', true);
            }

            $html .= '</li>';
        }

        $html .= '</ul>';

        return $html;
    }
}
