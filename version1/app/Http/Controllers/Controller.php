<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use App\Models\Settings;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $settings;

    public function __construct()
    {
        // Fetch the theme colors
        $this->settings = Settings::first();

        // Share it globally for all views (optional if needed for Blade views)
        view()->share('settings', $this->settings);
    }
}
