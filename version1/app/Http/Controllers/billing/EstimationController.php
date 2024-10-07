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

    $descriptions = EstimateServiceAkc::where('type', 1)->distinct()->pluck('description')->toArray();
    $latestEstimate = EstimateAkc::withTrashed()->latest('id')->first();

    $estCount = $latestEstimate ? $latestEstimate->id : 0; // If no records, default to 0
    
    $estNo = "Est-" . ($estCount + 1);

    return view('content.estimate.estimate-add-akclight', compact('client', 'categories','descriptions','estNo'));
}

public function estimationCreationAkc(Request $request){


    $request->validate([
        'id' => 'required|integer',
        'categories.*' => 'required|string',
        'descriptions.*' => 'nullable|string',
        'areas.*' => 'nullable|numeric',
        'rates.*' => 'nullable|numeric',
        'totals.*' => 'nullable|numeric',
        'remarks.*' => 'nullable|string',
        'grand_total' => 'nullable|numeric',
    ]);

    $user = Auth::user();

    try {
        // Start the transaction
        DB::beginTransaction();

        $estimate = EstimateAkc::create([
            'user_id' => $request->id,
            'project_id' => 1,
            'est_no'=> $request->est_no,
            'total_amount' => $request->total_amount,
            'grand_total' => $request->grand_total,
            'type' => 1,
            'created_by' => $user->id,
            'status' => 12,
            'discount' => $request->discount
        ]);

    foreach ($request->categories as $key => $category) {
        EstimateServiceAkc::create([
            'user_id' => $request->id,
            's_no' => $request->s_no[$key] ?? null,
            'est_id'=> $estimate->id,
            'category' => $category,
            'description' => $request->descriptions[$key] ?? null,
            'area' => $request->areas[$key] ?? null,
            'rate' => $request->rates[$key] ?? null,
            'amount' => $request->totals[$key] ?? null,
            'remarks' => $request->remarks[$key] ?? null,
            'type' => 1,
            'project_id' => 1,
            'total_amount' => $request->total_amount,
            'grand_total' => $request->grand_total,
            'discount' => $request->discount,
            'created_by' => $user->id
        ]);
    }

    DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Estimation created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    

}

public function estimationEditAkc(Request $request,$id){
    
    $categories = Productcategory::all(); // Fetching categories

    $estimate = EstimateAkc::with(['userInfo:id,name','estServiceInfo'])->find($id);

    $descriptions = EstimateServiceAkc::where('type', 1)->distinct()->pluck('description')->toArray();

    return view('content.estimate.estimate-edit-akc', compact('categories','descriptions','estimate'));

}
public function estimationUpdateAKC(Request $request){

    $id = $request->id;

    $estimate = EstimateAkc::findOrFail($id);

    // Get service data from the request
    $services = $request->service_id;

    // Collect existing service IDs to track which ones need to be deleted
    $existingServiceIds = $estimate->estServiceInfo()->pluck('id')->toArray();
    $updatedServiceIds = [];

    foreach ($services as $serviceData) {
        if (isset($serviceData['id'])) {
            // Update existing service
            $service = EstimateServiceAkc::findOrFail($serviceData['id']);
            $service->update([
                's_no' => $serviceData['s_no'],
                'category' => $serviceData['category'],
                'description' => $serviceData['description'],
                'area' => $serviceData['area'],
                'rate' => $serviceData['rate'],
                'amount' => $serviceData['total'],
                'remarks' => $serviceData['remarks'],
            ]);
            // Add the service ID to the updated list
            $updatedServiceIds[] = $serviceData['id'];
        } else {
            // Create new service
            $newService = new EstimateServiceAkc([
                'estimate_id' => $estimate->id,
                's_no' => $serviceData['s_no'],
                'category' => $serviceData['category'],
                'description' => $serviceData['description'],
                'area' => $serviceData['area'],
                'rate' => $serviceData['rate'],
                'amount' => $serviceData['total'],
                'remarks' => $serviceData['remarks'],
            ]);
            $newService->save();
            // Add the new service ID to the updated list (to avoid deletion)
            $updatedServiceIds[] = $newService->id;
        }
    }

    // Delete services that were removed in the form
    $servicesToDelete = array_diff($existingServiceIds, $updatedServiceIds);
    EstimateServiceAkc::whereIn('id', $servicesToDelete)->delete();

    // Update estimate total, discount, and grand total
    $estimate->update([
        'total_amount' => $request->input('total_amount'),
        'discount' => $request->input('discount'),
        'grand_total' => $request->input('grand_total'),
    ]);

    return redirect()->back()->with('success', 'Estimate updated successfully');
}

}
