<?php

namespace App\Providers\View\Composers;

use Illuminate\View\View;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Product1; // 👈 เพิ่มบรรทัดนี้

class RouteComposer
{
    public function compose(View $view)
    {
        $routeName = [];
        $authPosition = null;
        $userPermission = null;

        // dd($routeName);
        if (Auth::check() && Auth::user()->getUserPermission != null) {
            $id = Auth::user()->id;
            $userPermission = optional(Auth::user()->getUserPermission)->role_name;
            $authPosition = Auth::user()->getUserPermission->role_id;

            $routeName = Menu::with([
                'getPermissionSubmenus' => function ($query) use ($authPosition) {
                    $query->where('menu_relations.role_id', $authPosition)
                        ->whereNotNull('sub_menu_id');
                },
                'getMenuRelation' => function ($query) use ($authPosition) {
                    $query->where('menu_relations.role_id', $authPosition)
                        ->whereNotNull('menu_relations.sub_menu_id');
                }
            ])
            ->whereHas('getMenuRelation', function ($query) use ($authPosition) {
                $query->where('menu_relations.role_id', $authPosition);
            })
            ->get();

            // ✅ ไม่ดึงจาก DB แล้ว ให้ default = 0
            $initialBadge = 0;

            $routeName = $routeName->map(function ($menu) use ($initialBadge) {
                if ($menu->menu_name === 'Account') {
                    $menu->badge = $initialBadge;
                }
                return $menu;
            });
        }

        // dd($routeName);
        $view->with([
            'routeName' => $routeName,
            'authPosition' => $authPosition,
            'userPermission' => $userPermission,
        ]);
    }
}
