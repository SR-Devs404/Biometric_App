<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ThemeColorPage;
class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    //
  }

  /**
   * Bootstrap any application services.
   */
  public function boot()
{
    View::composer('*', function ($view) {
        $themeColors = ThemeColorPage::first();
        $view->with('themeColors', $themeColors);
    });
}
}
