<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;

class MenuController extends Controller
{
    public function getUserMenu()
    {
        $user = Auth::user();

        $menus = Menu::with('submenus') 
            ->whereNull('parent_id')
            ->get();
        $menuData = $menus->map(function ($menu) {
            return [
                'title' => $menu->name,
                'icon' => $menu->icon,
                'href' => $menu->url,
                'submenu' => $menu->children->map(function ($submenu) {
                    return [
                        'title' => $submenu->name,
                        'icon' => $submenu->icon,
                        'href' => $submenu->url,
                    ];
                }),
            ];
        });

        //return response()->json($menuData);
        return view('layouts.sections.menu.verticalMenu', compact('menuData'));
    }
}