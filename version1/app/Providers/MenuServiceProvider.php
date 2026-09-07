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

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        | User ID 1 can see everything
        |--------------------------------------------------------------------------
        */

        $isAdmin = $user && $user->id === 1;

        /*
        |--------------------------------------------------------------------------
        | Get Allowed Menu IDs
        |--------------------------------------------------------------------------
        */

        $allowedMenus = [];
        $allowedSubmenus = [];

        if (!$isAdmin && $user) {

            // Main menu
            $allowedMenus = $user->menu;

            if (is_string($allowedMenus)) {
                $allowedMenus = json_decode($allowedMenus, true);
            }

            $allowedMenus = is_array($allowedMenus)
                ? array_map('intval', $allowedMenus)
                : [];


            // Sub menu
            $allowedSubmenus = $user->sub_menu;

            if (is_string($allowedSubmenus)) {
                $allowedSubmenus = json_decode($allowedSubmenus, true);
            }

            $allowedSubmenus = is_array($allowedSubmenus)
                ? array_map('intval', $allowedSubmenus)
                : [];
        }


        /*
        |--------------------------------------------------------------------------
        | Get Main Menus
        |--------------------------------------------------------------------------
        */

        $menus = Menu::with([
            'submenus' => function ($query) use (
                $isAdmin,
                $allowedSubmenus
            ) {

                /*
                |--------------------------------------------------------------------------
                | Admin
                |--------------------------------------------------------------------------
                */

                if ($isAdmin) {
                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | Normal User
                |--------------------------------------------------------------------------
                |
                | If no submenu is selected, don't show any submenu.
                |
                */

                if (empty($allowedSubmenus)) {

                    $query->whereRaw('1 = 0');

                } else {

                    $query->whereIn('id', $allowedSubmenus);
                }
            }
        ])

        ->whereNull('parent_id')

        /*
        |--------------------------------------------------------------------------
        | Main Menu Permission
        |--------------------------------------------------------------------------
        */

        ->when(
            !$isAdmin,
            function ($query) use ($allowedMenus) {

                if (empty($allowedMenus)) {

                    // User has no menu permission
                    $query->whereRaw('1 = 0');

                } else {

                    $query->whereIn('id', $allowedMenus);
                }

                return $query;
            }
        )

        ->where('status', 1)
        ->orderBy('order')
        ->get()
        ->groupBy('menuHeader');


        /*
        |--------------------------------------------------------------------------
        | Build Menu Data
        |--------------------------------------------------------------------------
        */

        $menuData = [
            (object) [
                'menu' => []
            ]
        ];


        foreach ($menus as $menuHeader => $groupedMenus) {

            /*
            |--------------------------------------------------------------------------
            | Menu Header
            |--------------------------------------------------------------------------
            */

            $menuData[0]->menu[] = (object) [
                'menuHeader' => $menuHeader,
            ];


            foreach ($groupedMenus as $menu) {

                /*
                |--------------------------------------------------------------------------
                | Submenu Data
                |--------------------------------------------------------------------------
                */

                $submenuData = $menu->submenus
                    ->map(function ($submenu) {

                        return (object) [
                            'id' => $submenu->id,
                            'url' => $submenu->url,
                            'name' => $submenu->name,
                            'icon' => $submenu->icon,
                            'slug' => $submenu->slug,
                        ];

                    })
                    ->values()
                    ->toArray();


                /*
                |--------------------------------------------------------------------------
                | Main Menu Item
                |--------------------------------------------------------------------------
                */

                $menuItem = (object) [
                    'id' => $menu->id,
                    'url' => $menu->url,
                    'name' => $menu->name,
                    'icon' => $menu->icon,
                    'slug' => $menu->slug,
                ];


                /*
                |--------------------------------------------------------------------------
                | Add Submenu Only If Available
                |--------------------------------------------------------------------------
                */

                if (!empty($submenuData)) {
                    $menuItem->submenu = $submenuData;
                }


                /*
                |--------------------------------------------------------------------------
                | Badge
                |--------------------------------------------------------------------------
                */

                if ($menu->badge) {
                    $menuItem->badge = $menu->badge;
                }


                /*
                |--------------------------------------------------------------------------
                | Add Menu Item
                |--------------------------------------------------------------------------
                */

                $menuData[0]->menu[] = $menuItem;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Share Menu Data With Views
        |--------------------------------------------------------------------------
        */

        $view->with('menuData', $menuData);
    });
}    
      
}
