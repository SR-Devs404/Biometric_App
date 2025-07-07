<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use App\Models\Settings;
use App\Models\ThemeColorPage;
use App\Models\StatusCategory;
use App\Models\Status;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $settings;
    protected $theme;

    public function __construct()
    {
        // Fetch the theme colors
        $this->settings = Settings::first();
        $this->theme = ThemeColorPage::first();
        // Share it globally for all views (optional if needed for Blade views)
        view()->share('settings', $this->settings);
        view()->share('theme', $this->theme);
    }

    protected function status($menuID, $category)
{
    $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
    $nonMenuCategory = StatusCategory::whereIn('id', $category)->pluck('id')->toArray();
    $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);
    return Status::whereIn('category', $statusCategoryIds)->get();
}
}
