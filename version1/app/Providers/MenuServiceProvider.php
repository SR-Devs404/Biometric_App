<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use Illuminate\Support\Facades\Log;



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
      // Fetch menus with submenus
      $menus = Menu::with('submenus')
          ->whereNull('parent_id')
          ->get()
          ->groupBy('menuHeader');
  
      // Initialize an array to hold the formatted menu data
      $menuData = [
          (object)[
              'menu' => []
          ]
      ];
  
      // Loop through each group of menus
      foreach ($menus as $menuHeader => $groupedMenus) {
          // Add the menu header to the menuData
          $menuData[0]->menu[] = (object)[
              'menuHeader' => $menuHeader,
          ];
  
          // Loop through each menu item in the group
          foreach ($groupedMenus as $menu) {
              // Create the menu item structure
              $menuItem = (object)[
                  'url' => $menu->url,
                  'name' => $menu->name,
                  'icon' => $menu->icon,
                  'slug' => $menu->slug,
                  'submenu' => $menu->submenus->map(function ($submenu) {
                      return (object)[
                          'url' => $submenu->url,
                          'name' => $submenu->name,
                          'icon' => $submenu->icon,
                          'slug' => $submenu->slug,
                      ];
                  })->values()->toArray(), // Convert the collection to an array
              ];
  
              // Add optional badge if it exists
              if ($menu->badge) {
                  $menuItem->badge = $menu->badge; // Assuming badge is an array
              }
  
              // Skip adding the submenu if it's empty
              if (empty($menuItem->submenu)) {
                  unset($menuItem->submenu);
              }
  
              // Add the menu item to the menuData
              $menuData[0]->menu[] = $menuItem;
          }
      }
  
      // Ensure menuData is not empty
      if (empty($menuData[0]->menu)) {
          $menuData[0]->menu = []; // Set to an empty array if no menus are found
      }
  
      // Log the menuData for debugging
      Log::channel('custom_channel')->info('Menu Data:', ['structure' => $menuData]);
  
      // Share the menuData with views
      \View::share('menuData', $menuData);
  }
  
      
}
