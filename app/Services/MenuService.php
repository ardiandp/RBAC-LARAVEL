<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Collection;

class MenuService
{
    public function getVisibleMenus(User $user): Collection
    {
        $menus = Menu::query()
            ->with('permission')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $groupedMenus = $menus->groupBy('parent_id');

        return $this->buildTree(
            $groupedMenus,
            null,
            $user
        );
    }

    private function buildTree(
        Collection $groupedMenus,
        ?int $parentId,
        User $user
    ): Collection {
        $items = $groupedMenus->get($parentId, collect());

        return $items->map(function (Menu $menu) use (
            $groupedMenus,
            $user
        ) {
            // Periksa permission menu
            if (
                $menu->permission &&
                !$user->hasPermission($menu->permission->slug)
            ) {
                return null;
            }

            // Ambil submenu secara rekursif
            $children = $this->buildTree(
                $groupedMenus,
                $menu->id,
                $user
            );

            $menu->setRelation('children', $children);

            // Menu induk tanpa permission harus memiliki
            // setidaknya satu submenu yang bisa diakses.
            if (
                !$menu->permission &&
                !$menu->route_name &&
                !$menu->url &&
                $children->isEmpty()
            ) {
                return null;
            }

            return $menu;
        })->filter()->values();
    }
}
