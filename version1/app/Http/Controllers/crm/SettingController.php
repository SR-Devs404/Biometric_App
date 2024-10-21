<?php

namespace App\Http\Controllers\crm;
use App\Http\Controllers\Controller;
use App\Models\CommonData;
use App\Models\Settings;
use App\Models\ThemecolorPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class SettingController extends Controller
{
    //
    public function appSettings(){

        $settings = Settings::first();

        return view('content.crm.settings', compact('settings'));

    }

    public function settingsUpdate(Request $request){

        dd($request);

    }
}
