<?php

namespace App\Http\Controllers\billing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommonData;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Technology;
use App\Models\TechnologyRole;
use App\Models\Tenant;
use App\Models\Options;
use App\Models\Groupname;
use App\Models\BankDetails;
use App\Models\EstimateAkc;
use App\Models\EstimateServiceAkc;
use App\Models\InvoiceAkc;
use App\Models\InvoiceServiceAkc;
use App\Models\Productcategory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class EstimationController extends Controller
{
    public function estimationListAkc(){

        $estimateList = EstimateAkc::with('statusInfo','clientInfo:id,user_id,name,email','createdByInfo:id,name','updatedByInfo:id,name')->paginate(10);

        $clientList = User::select(['id', 'user_id', 'name'])->where('type', 1)->get();

        return view('content.estimate.estimate-list-akc',compact('estimateList','clientList'));

    }

    public function estimationAkc(Request $request, $client)
{
    $client = User::find($request->client);
    
    $categories = Productcategory::all(); // Fetching categories

    $descriptions = CommonData::pluck('name')->toArray(); // Get descriptions

    return view('content.estimate.estimate-add-akclight', compact('client', 'categories','descriptions'));
}

public function estimationCreationAkc(Request $request){

}

}
