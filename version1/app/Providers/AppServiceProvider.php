<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\ThemeColorPage;
use App\Models\Settings;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;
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
   if (app()->environment('production') || true) {
        URL::forceScheme('https');
    }
    View::composer('*', function ($view) {
        $themeColors = ThemeColorPage::first();
        $view->with('themeColors', $themeColors);
    });

    $settings = Settings::first();
    if ($settings) {
        Config::set('custom.appName', $settings->company);
        Config::set('custom.appWebsite', $settings->website);
        Config::set('custom.appEmail', $settings->email);
        Config::set('custom.appMobile', $settings->mobile);
        Config::set('custom.appIcon', 'profile_images/' . $settings->icon_path);
        Config::set('custom.appSuffix', $settings->company);
        Config::set('custom.wapp', 'https://wa.me/91' .$settings->mobile);
        Config::set('custom.emailLink','https://mail.google.com/mail/?view=cm&fs=1&to='.$settings->email);
    }
}
}
