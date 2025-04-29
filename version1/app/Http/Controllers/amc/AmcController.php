<?php

namespace App\Http\Controllers\amc;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Status;
use App\Models\User;
use App\Models\Menu;
use App\Models\Amc;
use App\Models\CommonData;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\StatusCategory;

class AmcController extends Controller
{
    public function amcList(Request $request)
    {
        $menuID = $request->id;
        $user = Auth::user();

        $query = Amc::with(['createdByInfo','updatedByInfo','statusInfo'])->orderBy('id', 'desc');


        $amcList = $query->paginate(10)->appends($request->query());


        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $nonMenuCategory = StatusCategory::whereIn('id', [9])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();

        return view('content.amc.amcList', compact('amcList','statusList','menuID'));

    }
    public function amcCreate(Request $request)
    {
        $amc = new Amc();
        $amc->name = $request->input('name');
        $amc->address = $request->input('address');
        $amc->contact_number = $request->input('contact_number');
        $amc->email = $request->input('email');
        $amc->status = $request->input('status');
        $amc->save();

        return response()->json(['message' => 'AMC created successfully']);
    }
}
