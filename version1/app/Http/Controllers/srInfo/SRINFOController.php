<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use App\Models\JobListSr;
use Illuminate\Http\Request;
use App\Models\CommonData;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Technology;
use App\Models\TechnologyRole;
use App\Models\Tenant;
use App\Models\Groupname;
use App\Models\BankDetails;
use App\Models\EstimateAkc;
use App\Models\EstimateServiceAkc;
use App\Models\InvoiceAkc;
use App\Models\InvoiceServiceAkc;
use App\Models\Productcategory;
use App\Models\Template;
use App\Models\SelectSr;
use App\Models\OrderSr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use NumberToWords\NumberToWords;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\App;
use App\Helpers\IndianNumberTransformer;
use App\Helpers\NumberFormatter;
use App\Models\Productmaster;

class SRINFOController extends Controller
{
    
    public function jobList(Request $request){

        $jobList = JobListSr::with(['serviceTypeInfo','brandInfo','modelInfo'])->orderBy('id', 'desc')->paginate(10);

        $statusList = Status::all();

        $clientList = User::where('type',1)->get();

        $selectList = SelectSr::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::select('id','name')->get();

        return view('content.srinfo.joblist', compact('jobList','statusList','clientList','selectList','dealers','products'));

    }

    public function jobCreation(Request $request){
        dd($request);
        $request->validate([
            'client' => 'required|string',
            'client_id' => 'required|integer',
            'model_id' => 'required|integer',
            'mobile' => 'required|string',
            'service' => 'required|integer',
            'brand' => 'required|integer',
            'model' => 'required|string',
            'complaint' => 'required|string',
            'bank_name' => 'nullable|string',
            'ac_no' => 'nullable|string',
            'ifsc' => 'nullable|string',
            'bank_address' => 'nullable|string',
            'branch' => 'nullable|string',
            'email' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'address' => 'nullable|string',

        ]);
    
    
        try {
            // Start the transaction
            DB::beginTransaction();
                $user = Auth::user();
                $clientId = $request->client_id;
                $modelId = $request->model_id;

                if($clientId == 0){

                    $client = User::create([
                        'name' => $request->client,
                        'mobile_no' => $request->mobile,
                    ]);

                    $clientId = $client->id;
                }

                if($modelId == 0){
                        $model = SelectSr::create([
                            'name' => $request->model,
                            'type' => 5,
                            'parent_id' => $request->brand,
                        ]);
                    
                    $modelId = $model->id;    
                }

                $clientUpdate = User::find($clientId);

                if(!empty($request->email)){
                    $clientUpdate->email;
                }
                if(!empty($request->zipcode)){
                    $clientUpdate->zip_code;
                }
                if(!empty($request->address)){
                    $clientUpdate->address;
                }
                $clientUpdate->updated_by = $user->id;
                $clientUpdate->save();

                $bankUpdate = User::where('user_id',$clientId)->first();

                if(!empty($bankUpdate)){
                    if(!empty($request->bank_name)){
                        $bankUpdate->name = $request->bank_name;
                    }

                    if(!empty($request->ac_no)){
                        $bankUpdate->ac_no = $request->ac_no;
                    }
                    if(!empty($request->ifsc)){
                        $bankUpdate->ifsc = $request->ifsc;
                    }
                    if(!empty($request->bank_address)){
                        $bankUpdate->address = $request->bank_address;
                    }
                    if(!empty($request->branch)){
                        $bankUpdate->branch = $request->branch;
                    }

                    $bankUpdate->updated_by = $user->id;
                    $bankUpdate->save();
                }
                else{
                    if (!empty($request->bank_name) && 
                            !empty($request->ac_no) && 
                               !empty($request->ifsc)) {
    
            // Create bank details if all fields are filled
            $bankDetails = BankDetails::create([
                'user_id' => $clientId, // Assuming you link bank details to the client
                'name' => $request->bank_name,
                'ac_no' => $request->ac_no,
                'ifsc' => $request->ifsc,
                'address' => $request->bank_address,
                'branch' => $request->branch,
                'status' => 1,
                'created_by' => $user->id

            ]);
        }   
                }

                $jobCount = JobListSr::withTrashed()->count();
                $jobID = "SR-".$jobCount+1;

                 $job = JobListSr::create([
                    'job_id' => $jobID,
                    'user_id' => $clientId,
                    'service_type' => $request->service,
                    'brand' => $request->brand,
                    'model' => $modelId,
                    'status' => 4,
                    'complaints' => $request->complaints,
                    'remarks' => $request->remark,
                    'created_by' => $user->id,
                    'order_amount' => $request->total_amount ?? 0,
                    'advance_amount' => $request->advance_amount ?? 0,

                 ]);

                 if ($request->has('product') && is_array($request->product)) {
                    foreach ($request->product as $index => $productName) {
                        if (!empty($productName)) {
                            $order = new OrderSr();
                            $order->job_id = $job->id;
                            $order->product = $request->product_id[$index] ?? null;
                            $order->dealer = $request->dealer_id[$index] ?? null;
                            $order->amount = $request->amount[$index] ?? 0;
                            $order->creted_by = $user->id;
                            $order->save();
                        }
                    }
                }
    
        DB::commit();
        
               
                return response()->json(['success' => true, 'message' => 'Job created successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    }

    public function selectList(Request $request){

        $search = $request->search;
        $type = $request->input('type', 0);

        $query = SelectSr::with(['typeInfo','parent'])->orderBy('id', 'desc');

        if($type != 0){
            $query->where('type',$type);
        }

        if(!empty($search)){
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");  // Search in estimation number                      
            });
        }

        $slectList = $query->paginate(10);

        $serviceTypes = SelectSr::where('type',3)->get();

        $brands = SelectSr::where('type',4)->get();

        $models = SelectSr::where('type',5)->get();

        $types = CommonData::whereIn('id',[3,4,5])->get();

        return view('content.srinfo.select', compact('slectList','serviceTypes','brands','models','types'));
    }

    public function selectCreation(Request $request){
        $request->validate([
            'type' => 'required|integer',
            'name' => 'required|string',
            'parent_id' => 'required|integer',

        ]);
    
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
    
                $select = SelectSr::create([
                    'name' => $request->name,
                    'type' => $request->type,
                    'parent_id' => $request->parent_id,
                ]);
    
        DB::commit();
        
                $type = $request->type;

                if($type == 3){
                    $msg = "Service";
                }
                elseif($type == 4){
                    $msg = "Brand";
                }
                else{
                    $msg = "Model No";
                }
                return response()->json(['success' => true, 'message' => $msg.' created successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }

    public function selectUpdations(Request $request){
        $request->validate([
            'type' => 'required|integer',
            'name' => 'required|string',
            'parent_id' => 'required|integer',
            'id' => 'required|integer',
        ]);
    
        $id = $request->id;
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $select = SelectSr::find($id);
            
            if($select){
                $select->name = $request->name;
                $select->type = $request->type;
                $select->parent_id = $request->parent_id;
                $select->save();
            }    
                
        DB::commit();
        
                $type = $request->type;

                if($type == 3){
                    $msg = "Service";
                }
                elseif($type == 4){
                    $msg = "Brand";
                }
                else{
                    $msg = "Model No";
                }
                return response()->json(['success' => true, 'message' => $msg.' created successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }
}
