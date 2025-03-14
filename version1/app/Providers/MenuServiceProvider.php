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
    $menus = Menu::with('submenus')
    ->whereNull('parent_id')
    ->when(Auth::user()->id !== 1, function ($query) {
        return $query->where('id', '!=', 49);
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
                  'submenu' => $menu->submenus->map(function ($submenu) {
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
  
  
      View::share('menuData', $menuData);
  }
  
      
}
