<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;



class MenuServiceProvider extends ServiceProvider
{
  /**
   * Register services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void
{
    View::composer('*', function ($view) {
        $user = Auth::user();
        $excludeMenus = [];
        $excludeSubmenus = [];

        if (!$user || $user->id !== 1) {
            $excludeMenus = [ 39, 38, 18, 17, 16, 11,9, 3, 8, 51, 27, 29, 34, 35, 36, 38, 39, 45, 28];
            $excludeSubmenus[] = 21; // Exclude submenu ID 21
            // if(!empty($user)){
            //     $excludeMenus = Menu::whereNotIn('id',$user->menu)->pluck('id')->toArray();
            //     $excludeSubmenus = Menu::whereNotIn('id',$user->sub_menu)->pluck('id')->toArray();     
            // }
        }

        $menus = Menu::with('submenus')
            ->whereNull('parent_id')
            ->when(!$user || $user->id !== 1, function ($query) use ($excludeMenus) {
                return $query->whereNotIn('id', $excludeMenus);
            })
            ->get()
            ->groupBy('menuHeader');

        $menuData = [
            (object)[
                'menu' => []
            ]
        ];

        foreach ($menus as $menuHeader => $groupedMenus) {
            $menuData[0]->menu[] = (object)[
                'menuHeader' => $menuHeader,
            ];

            foreach ($groupedMenus as $menu) {
                $menuItem = (object)[
                    'id' => $menu->id,
                    'url' => $menu->url,
                    'name' => $menu->name,
                    'icon' => $menu->icon,
                    'slug' => $menu->slug,
                    'submenu' => $menu->submenus
                        ->when(!empty($excludeSubmenus), function ($query) use ($excludeSubmenus) {
                            return $query->whereNotIn('id', $excludeSubmenus);
                        })
                        ->map(function ($submenu) {
                            return (object)[
                                'id' => $submenu->id,
                                'url' => $submenu->url,
                                'name' => $submenu->name,
                                'icon' => $submenu->icon,
                                'slug' => $submenu->slug,
                            ];
                        })->values()->toArray(),
                ];

                if ($menu->badge) {
                    $menuItem->badge = $menu->badge;
                }

                if (empty($menuItem->submenu)) {
                    unset($menuItem->submenu);
                }

                $menuData[0]->menu[] = $menuItem;
            }
        }

        // Ensure menuData is not empty
        if (empty($menuData[0]->menu)) {
            $menuData[0]->menu = [];
        }

        // Share the menu data with all views
        $view->with('menuData', $menuData);
    });
}
    
      
}
