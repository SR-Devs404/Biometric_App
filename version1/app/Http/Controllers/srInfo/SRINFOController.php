<?php

namespace App\Http\Controllers\srInfo;
use App\Http\Controllers\Controller;
use App\Models\JobListSr;
use App\Models\StatusCategory;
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
use App\Models\BillingItemSr;
use App\Models\BillingSr;
use App\Models\EstimationItemSr;
use App\Models\EstimationSr;
use App\Models\Productmaster;
use App\Models\PurchaseItemSr;
use App\Models\PurchaseSr;
use App\Models\StockSr;
use Illuminate\Support\Facades\URL;

use Illuminate\Support\Str;

class SRINFOController extends Controller
{

    public function status($menuID,$category){

    $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

    $nonMenuCategory = StatusCategory::whereIn('id', $category)->pluck('id')->toArray();

    $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);

    $statusList = Status::whereIn('category', $statusCategoryIds)->get();

    return $statusList;

}

    
    public function jobList(Request $request){

        $menuID = $request->id;

        $service = $request->input('job_service', 0);  
        $brand = $request->input('job_brand', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');  
        
        $totalJobQuery = JobListSr::query();
        $deliverQuery = JobListSr::query();
        $pendingQuery = JobListSr::query();
        $totalPendingQuery = JobListSr::query();

        $query = JobListSr::with(['serviceTypeInfo','brandInfo','modelInfo','statusInfo','clientInfo','orderInfo' => function($query) {
            $query->with(['productInfo:id,name', 'dealerInfo:id,name','statusInfo']);
        }
        ])->orderBy('id', 'desc');

        if ($service != 0) {
            $query->where('service_type', $service);
        }
    
        if ($brand != 0) {
            $query->where('brand', $brand);
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $totalJobQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $deliverQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $pendingQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $totalPendingQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }
        else{
            $today = now()->toDateString(); // Laravel helper for today's date (YYYY-MM-DD)
            $totalJobQuery->whereDate('created_at', $today);
            $deliverQuery->whereDate('created_at', $today);
            $pendingQuery->whereDate('created_at', $today);
        }

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('job_id', 'LIKE', "%{$search}%")  
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('mobile_no', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('serviceTypeInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('brandInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('modelInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    });
            });
        }

        $jobList = $query->paginate(10)->appends($request->query());

        // Query Status
        $statusList = $this->status($menuID,[4]);


        $totalJob = $totalJobQuery->count();
        $delivered = $deliverQuery->where('status',8)->count();
        $pending = $pendingQuery->whereIn('status',[5,9])->count();
        $totalPending = $totalPendingQuery->whereIn('status',[5,9])->count();

        $clientList = User::where('type',1)->get();

        $statusCategory = StatusCategory::where('menu_id',27)->pluck('id')->toArray();

        $selectList = SelectSr::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::select('id','name')->get();

        $brands = SelectSr::where('parent_id',$service)->where('type',4)->get();

        return view('content.srinfo.joblist', compact('totalJob','delivered','pending','totalPending','jobList','statusList','clientList','selectList','dealers','products','brands','menuID'));

    }

    public function jobCreation(Request $request)
{

    $request->validate([
        'client' => 'required|string',
        'client_id' => 'required|integer',
        'model_id' => 'required|integer',
        'mobile' => 'required|string',
        'brand' => 'required|integer',
        'service' => 'required|integer',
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
        DB::beginTransaction();
        $user = Auth::user();
        $clientId = $request->client_id;
        $modelId = $request->model_id;
        $settings = $this->settings;
        $role = Role::find(4);
        // Handle client creation
        if ($clientId == 0) {
            $client = User::create([
                'name' => $request->client,
                'mobile_no' => $request->mobile,
                'billing_name' => $request->client,
                'billing_mobile' => $request->mobile,
                'created_by' => $user->id,
                'password' => Hash::make("Welcome@123"),
                'menu' => $role->menu,
                'sub_menu' => $role->sub_menu,
                'role_id' => 4,
                'status' => 1,
                'type' => 1,
            ]);
            $clientId = $client->id;
        }
        else{
            $client = User::find($clientId);
            $client->menu = $role->menu;
            $client->sub_menu = $role->sub_menu;
            $client->save();
        }

        // Handle model creation
        if ($modelId == 0) {
            $model = SelectSr::create([
                'name' => $request->model,
                'type' => 5,
                'parent_id' => $request->brand,
            ]);
            $modelId = $model->id;
        }

        $clientUpdate = User::find($clientId);

        $jobCount = JobListSr::withTrashed()->count();
        $jobID = $settings->job_prefix ."-". ($settings->job_count + $jobCount);

        $orderAmount = $request->total_amount_sale ?? 0;
        $advanceAmount = $request->adavance ?? 0;
        if($orderAmount != 0){
            $balanceAmount = $orderAmount - $advanceAmount;
        }
        else{
            $balanceAmount = 0;
        }
        $totalAmount = $orderAmount;
        // Create job
        $job = JobListSr::create([
            'job_id' => $jobID,
            'user_id' => $clientId,
            'service_type' => $request->service,
            'brand' => $request->brand,
            'model' => $modelId,
            'status' => 5,
            'complaints' => $request->complaint,
            'remarks' => $request->remark,
            'created_by' => $user->id,
            'order_amount' => $orderAmount,
            'advance_amount' => $advanceAmount,
            'bag' => $request->bag ?? 0,
            'adapter' => $request->adapter ?? 0,
            'power_cabel' => $request->power_cable ?? 0,
            'balance_amount' => $balanceAmount,
            'total_amount' => $totalAmount,
        ]);

        if($request->directDelivery == 1){
            $jobData = JobListSr::find($job->id);

            $request->validate([
                'serviceAmount' => 'required|numeric',
                'paidAmount' => 'required|numeric',
                'paymentMethod' => 'required|string',
            ]);

            $jobData->service_amount = $request->serviceAmount;
            $jobData->paid_amount = $request->paidAmount;
            $jobData->status = 8;

            if($request->paymentMethod == "Cash"){

                $request->validate([
                    'receivedAmount' => 'required|numeric',
                    'givenAmount' => 'required|numeric',
                ]);

                $jobData->received_amount = $request->receivedAmount;
                $jobData->given_amount = $request->givenAmount;
                $jobData->cash = $request->paidAmount;
            }
            elseif($request->paymentMethod == "Both"){

                $request->validate([
                    'receivedAmount' => 'required|numeric',
                    'givenAmount' => 'required|numeric',
                    'gpayAmount' => 'required|numeric'
                ]);

                $jobData->received_amount = $request->receivedAmount;
                $jobData->given_amount = $request->givenAmount;
                $jobData->cash = $request->receivedAmount - $request->givenAmount;
                $jobData->g_pay = $request->gpayAmount;

            }
            else{
                $jobData->g_pay = $request->paidAmount;
            }

            $jobData->save();
        }

        // Create orders if products are provided
        if ($request->has('product') && is_array($request->product)) {
            $dealerPurchases = []; // To track purchase entries for each dealer
        
            foreach ($request->product as $index => $productName) {
                if (!empty($productName)) {
                    // Handle product creation if product_id is 0 or missing
                    $productID = $request->product_id[$index] ?? 0;
                    if ($productID == 0) {
                        $product = Productmaster::create([
                            'name' => $productName,
                            'created_by' => $user->id,
                            'sgst' => 9,
                            'cgst' => 9,
                            'gst' => 18,
                            'categoryid' => 42,
                            'status' => 20,
                        ]);
                        $productID = $product->id;
                    }
        
                    // Handle dealer creation if dealer_id is 0 or missing
                    $dealerID = $request->dealer_id[$index] ?? 0;
                    if ($dealerID == 0 && !empty($request->dealer[$index])) {
                        return response()->json(['success' => false, 'message' => 'Please Add the Dealer!'], 200);
                    }
        
                    // Insert into the purchase table (one entry per dealer)
                    if (!isset($dealerPurchases[$dealerID])) {
                        $purchaseCount = PurchaseSr::withTrashed()->count();
                        $purchaseNo = $settings->purchase_prefix . "-" . ($purchaseCount + 1);

                        $today = now()->toDateString();

                        $existingPurchase = PurchaseSr::where('supplier_id', $dealerID)->whereDate('created_at', $today)->where('direct',0)->first();

                        if ($existingPurchase) {
                            $purchase = $existingPurchase;
                        } else {
                            $purchase = PurchaseSr::create([
                                'supplier_id' => $dealerID,
                                'created_by' => $user->id,
                                'purchase_no' => $purchaseNo,
                                'status' => 20,
                            ]);
                        }

                        $dealerPurchases[$dealerID] = $purchase->id;

                    }
        
                    $purchaseID = $dealerPurchases[$dealerID];
        
                    // Insert into the purchase_item table
                    $qty = $request->qty[$index] ?? 0;
                    $productData = Productmaster::find($productID);
                    PurchaseItemSr::create([
                        'purchase_id' => $purchaseID,
                        'product_id' => $productData->id,
                        'hsncode' => $productData->hsncode,
                        'pdt_description' => $productData->name,
                        'rate' => $productData->rate,
                        'tax' => $productData->gst,
                        'sgst_tax' => $productData->sgst,
                        'cgst_tax' => $productData->cgst,
                        'created_by' => $user->id,
                        'qty' => $qty,
                    ]);
        
                    // Insert into the order table based on the quantity
                    for ($i = 0; $i < $qty; $i++) {
                        $orderCount = OrderSr::withTrashed()->count();
                        $orderID = $settings->order_prefix . "-" . ($orderCount + 1);
        
                        OrderSr::create([
                            'order_id' => $orderID,
                            'purchase_id' => $purchaseID,
                            'client_id' => $clientId,
                            'job_id' => $job->id,
                            'product' => $productID,
                            'dealer' => $dealerID,
                            'created_by' => $user->id,
                            'status' => 15,
                        ]);
                    }
                }
            }
        }
         
        $id = $job->id; // Assuming job ID is the case number
        $status = JobListSr::select('status')->where('id', $id)->first();

        if ($status && $status->status == 5) {
            $templateName = 'app_job_add';
        } else {
            $templateName = 'app_job_deliver';
        }

        if($settings->live == 1){
            
            $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);

            if ($whatsAppResponse['status'] === 'error') {
                throw new \Exception($whatsAppResponse['message']);
            }
        }
        

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Job created successfully!', "whatsappResponse" => $whatsAppResponse['response']], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

public function jobUpdation(Request $request){
    $request->validate([
        'id' => 'required|integer',
    ]);

    $id = $request->id;

    try {
        // Start the transaction
        DB::beginTransaction();

            $job = JobListSr::find($id);
        
        if($job){
            $job->bag = $request->job_bag ?? 0;
            $job->adapter = $request->job_adapter ?? 0;
            $job->power_cabel = $request->job_power_cabel ?? 0;
            $job->remarks = $request->job_remark;
            $job->save();
        }    
            
    DB::commit();
    
            
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

}

public function jobStatusUpdate(Request $request){
    $request->validate([
        'status' => 'required|numeric',
        'job_id' => 'required|integer',
    ]);

    $id = $request->job_id;
    $status = $request->status;
    $user = Auth::user();
    $settings = $this->settings;
    try {
        // Start the transaction
        DB::beginTransaction();

            $job = JobListSr::find($id);
        
        if($job){
            $job->status = $status;
            $job->updated_by = $user->id;
            if($status == 7){
                $request->validate([
                    'service_amount' => 'required|numeric',
                    'order_amount' => 'required|numeric',
                ]);
                $orderAmount = $request->order_amount;
                $serviceAmount = $request->service_amount;
                $advanceAmount = $job->advance_amount;
                $totalAmount = $serviceAmount + $orderAmount;
                $balanceAmount = $totalAmount - $advanceAmount;

                $job->service_amount = $serviceAmount;
                $job->total_amount = $totalAmount;
                $job->balance_amount = $balanceAmount;
                
            }
            elseif($status == 8){

                $request->validate([
                    'paid_amount' => 'required|numeric',
                    'd_service_amount' => 'required|numeric',
                    'discount' => 'nullable|numeric',
                    'mode_of_payment' => 'required|string',
                ]);

                $serviceAmount = $request->d_service_amount;
                $advanceAmount = $job->advance_amount;
                $totalAmount = $serviceAmount;

                $job->delivered_date = Carbon::now();
                $job->service_amount = $serviceAmount;
                $job->total_amount = $totalAmount;

                $paidAmount = $request->paid_amount;
                $discount = $request->discount ?? 0;
                $totalAmount = $paidAmount + $discount;
        

                $job->paid_amount = $paidAmount;
                $job->discount = $discount;
                $job->mop = $request->mode_of_payment;

                if($request->mode_of_payment == "Cash"){

                    $request->validate([
                        'received_amount' => 'required|numeric',
                        'given_amount' => 'required|numeric',
                    ]);
                $job->received_amount = $request->received_amount;
                $job->given_amount = $request->given_amount;
                $job->cash = $paidAmount;

                }
                elseif($request->mode_of_payment == "Both"){
                    $request->validate([
                        'received_amount' => 'required|numeric',
                        'given_amount' => 'required|numeric',
                        'gpay' => 'required|numeric',
                    ]);

                    $job->received_amount = $request->received_amount;
                    $job->given_amount = $request->given_amount;
                    $job->cash = $request->received_amount - $request->given_amount;
                    $job->g_pay = $request->gpay;
                }
                else{
                    $job->g_pay = $paidAmount;
                }

            }
            elseif($status == 11){
                $request->validate([
                    'remark' => 'required|string',
                ]);

                $job->remarks = $request->remark;

            }
            elseif($status == 36){

                $orderAmount = $request->a_product_amount;
                $serviceAmount = $request->a_service_amount;
                $advanceAmount = $job->advance_amount;
                $totalAmount = $serviceAmount + $orderAmount;
                $balanceAmount = $totalAmount - $advanceAmount;

                $job->service_amount = $serviceAmount;
                $job->total_amount = $totalAmount;
                $job->balance_amount = $balanceAmount;
                $job->order_amount = $orderAmount;
                $job->agree_note = $request->a_note;

                $client = User::find($job->user_id);

                $client->agreement = 1;
                $client->job_id = $id;
                $client->save();

            }
            $job->save();
        }
        
        if($settings->live == 1){
            if($status == 7){

                $templateName = "app_job_comp";
                
                    $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
        
                    if ($whatsAppResponse['status'] === 'error') {
                        throw new \Exception($whatsAppResponse['message']);
                    }
            }
            elseif($status == 8){
                $templateName = "app_job_deliver";
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
                if ($whatsAppResponse['status'] === 'error') {
                    throw new \Exception($whatsAppResponse['message']);
                }
            }
            elseif($status == 11){
                $templateName = "return";
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
                if ($whatsAppResponse['status'] === 'error') {
                    throw new \Exception($whatsAppResponse['message']);
                }
                    }
            elseif($status == 19){
                $templateName = "review3";
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
                if ($whatsAppResponse['status'] === 'error') {
                    throw new \Exception($whatsAppResponse['message']);
                }
            }
            elseif($status == 35){
                $templateName = "warning";
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
                if ($whatsAppResponse['status'] === 'error') {
                    throw new \Exception($whatsAppResponse['message']);
                }
            }
            elseif($status == 36){
                $templateName = "agreement";
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
                if ($whatsAppResponse['status'] === 'error') {
                    throw new \Exception($whatsAppResponse['message']);
                }
            }

        }
        
    DB::commit();
    
        return response()->json(['success' => true, 'message' => 'Updated successfully!', 'whatsapp_response' => $whatsAppResponse ?? null], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

}

    public function selectList(Request $request){

        $menuID = $request->id;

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

        $slectList = $query->paginate(10)->appends($request->query());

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

    public function orderList(Request $request){

        $menuID = $request->id;

        $dealer = $request->input('order_dealer', 0);  
        $product = $request->input('order_product', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');         

        $totalOrderQuery = OrderSr::query();
        $recivedQuery = OrderSr::query();
        $notRecivedQuery = OrderSr::query();
        $returnQuery = OrderSr::query();

        $query = OrderSr::with(['statusInfo','productInfo:id,name', 'dealerInfo:id,name','jobInfo:id,job_id','updatedByInfo:id,name','createdByInfo:id,name','clientInfo:id,name,mobile_no'])->orderBy('id', 'desc');

        if ($dealer != 0) {
            $query->where('dealer', $dealer);

            $totalOrderQuery->where('dealer', $dealer);
            $recivedQuery->where('dealer', $dealer);
            $notRecivedQuery->where('dealer', $dealer);
            $returnQuery->where('dealer', $dealer);
        }
     
        if ($product != 0) {
            $query->where('product', $product);

            $totalOrderQuery->where('product', $product);
            $recivedQuery->where('product', $product);
            $notRecivedQuery->where('product', $product);
            $returnQuery->where('product', $product);
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $totalOrderQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $recivedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $notRecivedQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $returnQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);            
            }
        }
        else{
            $today = Carbon::today()->toDateString(); // Get today's date in 'YYYY-MM-DD' format

            $totalOrderQuery->whereDate('created_at', $today);
            $recivedQuery->whereDate('updated_at', $today);
            $returnQuery->whereDate('updated_at', $today); 
            $notRecivedQuery->whereDate('created_at', '<', $today);       
        }

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('s_no', 'LIKE', "%{$search}%")
                ->orWhereHas('productInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('mobile_no', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('dealerInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('jobInfo', function ($q) use ($search) {
                        $q->where('job_id', 'LIKE', "%{$search}%");  
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  
                    });
            });
        }

        // Calculate sums for paidAmount, purchaseAmount, and saleAmount
        $totalOrder = $totalOrderQuery->where('status',15)->count();
        $recived = $recivedQuery->whereNotIn('status',[15,11,6])->count();
        $return = $returnQuery->where('status',11)->count();
        $notRecived = $notRecivedQuery->where('status',15)->count();


        $orderList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $nonMenuCategory = StatusCategory::whereIn('id', [4, 11])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory);


        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $clientList = User::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::all();

        $jobList = JobListSr::select('id', 'user_id', 'job_id')->get();
        
        $productList = OrderSr::with('productInfo:id,name')->where('dealer',$dealer)->get();

        return view('content.srinfo.order', compact('orderList','dealers','statusList','products','clientList','productList','totalOrder','recived','return','notRecived','jobList','menuID'));

    }

    public function orderCreation(Request $request){

        $request->validate([
            'client' => 'nullable|string|max:300',
            'client_id' => 'nullable|integer',
            'job_id' => 'required|integer', 
            'product_id' => 'nullable|array', 
            'dealer_id' => 'nullable|array',
            'product' => 'required|array',
            'dealer' => 'required|array',
            'sale_amount' => 'required|array',
            'total_amount_sale' => 'required|numeric',
            'advance_amount' => 'nullable|numeric',
        ]);
        
        try {
            DB::beginTransaction();
            $user = Auth::user();
            $settings = $this->settings;

            if($request->client_id == 0 ){
                $clientId = 1;
            }
            else{
                $clientId = $request->client_id;
            }
            $jobId = $request->job_id;
            // Handle client creation
            
            $orderAmount = $request->total_amount_sale ?? 0;
            $advanceAmount = $request->adavance ?? 0;
            if($orderAmount != 0){
                $balanceAmount = $orderAmount - $advanceAmount;
            }
            else{
                $balanceAmount = 0;
            }
            $totalAmount = $orderAmount;
    
            if($jobId != 0){

                $job = JobListSr::find($jobId);
                if($job){
                    $job->order_amount = $orderAmount;
                    $job->advance_amount = $advanceAmount;
                    $job->balance_amount = $balanceAmount;
                    $job->total_amount = $totalAmount;
                    $job->save();   
                }
            }
            
        
            
            // Create orders if products are provided
            if ($request->has('product') && is_array($request->product)) {
                $dealerPurchases = []; // To track purchase entries for each dealer
            
                foreach ($request->product as $index => $productName) {
                    if (!empty($productName)) {
                        // Handle product creation if product_id is 0 or missing
                        $productID = $request->product_id[$index] ?? 0;
                        if ($productID == 0) {
                            $product = Productmaster::create([
                                'name' => $productName,
                                'created_by' => $user->id,
                                'sgst' => 9,
                                'cgst' => 9,
                                'gst' => 18,
                                'categoryid' => 42,
                                'status' => 20,
                            ]);
                            $productID = $product->id;
                        }
            
                        // Handle dealer creation if dealer_id is 0 or missing
                        $dealerID = $request->dealer_id[$index] ?? 0;
                        if ($dealerID == 0 && !empty($request->dealer[$index])) {
                            return response()->json(['success' => false, 'message' => 'Please Add the Dealer!'], 200);
                        }
            
                        // Insert into the purchase table (one entry per dealer)
                        if (!isset($dealerPurchases[$dealerID])) {
                            $purchaseCount = PurchaseSr::withTrashed()->count();
                            $purchaseNo = $settings->purchase_prefix . "-" . ($purchaseCount + 1);
    
                            $today = now()->toDateString();

                            $existingPurchase = PurchaseSr::where('supplier_id', $dealerID)->whereDate('created_at', $today)->first();

                            if ($existingPurchase) {
                                $purchase = $existingPurchase;
                            } else {
                                $purchase = PurchaseSr::create([
                                    'supplier_id' => $dealerID,
                                    'created_by' => $user->id,
                                    'purchase_no' => $purchaseNo,
                                    'status' => 20,
                                ]);
                            }

                            $dealerPurchases[$dealerID] = $purchase->id;
                        }
            
                        $purchaseID = $dealerPurchases[$dealerID];
            
                        // Insert into the purchase_item table
                        $qty = $request->qty[$index] ?? 0;
                        $productData = Productmaster::find($productID);
                        PurchaseItemSr::create([
                            'purchase_id' => $purchaseID,
                            'product_id' => $productData->id,
                            'hsncode' => $productData->hsncode,
                            'pdt_description' => $productData->name,
                            'rate' => $productData->rate,
                            'tax' => $productData->gst,
                            'sgst_tax' => $productData->sgst,
                            'cgst_tax' => $productData->cgst,
                            'created_by' => $user->id,
                            'qty' => $qty,
                        ]);
            
                        // Insert into the order table based on the quantity
                        for ($i = 0; $i < $qty; $i++) {
                            $orderCount = OrderSr::withTrashed()->count();
                            $orderID = $settings->order_prefix . "-" . ($orderCount + 1);
            
                            OrderSr::create([
                                'order_id' => $orderID,
                                'purchase_id' => $purchaseID,
                                'client_id' => $clientId,
                                'job_id' => $jobId,
                                'product' => $productID,
                                'dealer' => $dealerID,
                                'created_by' => $user->id,
                                'status' => 15,
                            ]);
                        }
                    }
                }
            }
            
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order created successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function orderUpdation(Request $request){
        
        $request->validate([
            'sno' => 'nullable|string',
            'id' => 'required|integer',
        ]);
    
        $id = $request->id;
        $user = Auth::user();
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $order = OrderSr::find($id);
            
            if($order){
                $order->s_no = $request->sno;
                $order->updated_by = $user->id;
                $order->save();

                StockSr::where('order_id',$id)->where('product_id',$order->product)
                        ->whereNull('sno')->update(['sno'=> $request->sno]);        
                        
            }    


                
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
        
    }
    public function orderStatusUpdate(Request $request){
        $request->validate([
            'status' => 'required|numeric',
            'order_id' => 'required|integer',
        ]);
    
        $id = $request->order_id;
        $user = Auth::user();
        $status = $request->status;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $order = OrderSr::find($id);
            
                if ($order) {
                    $order->status = $status;
                    $order->updated_by = $user->id;
                
                    // Set specific dates based on status
                    switch ($status) {
                        case 16:
                            $order->received_date = Carbon::now();
                            $order->s_no = $request->sno;

                            if ($request->sno == "no") {
                                // Get the highest existing number from sno values
                                $lastSno = StockSr::where('sno', 'LIKE', 'no-%')
                                            ->orderByRaw("CAST(SUBSTRING_INDEX(sno, '-', -1) AS UNSIGNED) DESC")
                                            ->value('sno');
                            
                                // Extract last number and increment
                                $lastNumber = $lastSno ? (int) explode('-', $lastSno)[1] : 0;
                                $newNumber = $lastNumber + 1;
                            
                                // Generate new sno
                                $sno = $request->sno . '-' . $newNumber;
                            } else {
                                $sno = $request->sno;
                            }
                            
                                $existSno = StockSr::where('sno', $sno)->first();
                                if ($existSno) {
                                    return response()->json(['success' => false, 'message' => 'The Serial No is already exists!'], 400);
                                }
                

                            $stock = StockSr::create([
                                'product_id' => $order->product,
                                'order_id' => $order->id,
                                'dealer_id' => $order->dealer,
                                'sno' => $sno,
                                'status' => 17,
                            ]);

                            break;
                        case 11:
                            $order->return_date = Carbon::now();
                            $order->remark = $request->remark;

                            $stock = StockSr::where('order_id',$order->id)->first();
                            if($stock){
                                $stock->forceDelete();
                            }
                            break;
                        
                    }
                
                    $order->save();
                }
                    
                
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }

    }

    public function orderNoteUpdation(Request $request){
        $request->validate([
            'note' => 'nullable|string',
            'id' => 'required|integer',
        ]);
    
        $id = $request->id;
        $user = Auth::user();
        $note = $request->note;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $order = OrderSr::find($id);
            
                if ($order) {
                    $order->remark = $note;
                    $order->updated_by = $user->id;
                    $order->save();
                }
                     
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Note Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }

    }


    public function purchaseList(Request $request){

        $menuID = $request->id;
        $dealer = $request->input('order_dealer', 0);  
        $inovice = $request->input('purchase_invoice', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $paidAmountQuery = PurchaseSr::query();
        $purchaseAmountQuery = PurchaseSr::query();
        $pendingQuery = PurchaseSr::query();

        $query = PurchaseSr::with(['statusInfo', 'dealerInfo:id,name','updatedByInfo:id,name','createdByInfo:id,name','orderInfo' => function($query) {
            $query->with(['productInfo:id,name', 'dealerInfo:id,name']);
            },
            'purchaseItemInfo'=> function($query) {
                $query->with(['productInfo:id,name']);
                },
            ]);

        if ($dealer != 0) {
            $query->where('supplier_id', $dealer); 

            $paidAmountQuery->where('supplier_id', $dealer);
            $purchaseAmountQuery->where('supplier_id', $dealer);
            $pendingQuery->where('supplier_id', $dealer);
            
        }
     
        if ($inovice != 0) {
            $query->where('invoice_no', $inovice);
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');

                $paidAmountQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');
                $purchaseAmountQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');
                $pendingQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');

            }
        }
        else{
            $query->orderBy('id', 'desc');
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('purchase_no', 'LIKE', "%{$search}%")
                      ->orWhere('invoice_no', 'LIKE', "%{$search}%") // Changed to 'orWhere'
                      ->orWhereHas('dealerInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }
        

        $paidAmount = $paidAmountQuery->whereNot('status',19)->sum('paid_amount');
        $purchaseAmount = $purchaseAmountQuery->whereNot('status',19)->sum('total_amt');
        $pending = $pendingQuery->whereNull('invoice_no')->count();
        $dueAmount = $purchaseAmount - $paidAmount;

        $paidAmount = NumberFormatter::formatIndian($paidAmount);

        $purchaseAmount = NumberFormatter::formatIndian($purchaseAmount);

        $dueAmount = NumberFormatter::formatIndian($dueAmount);

        $purchaseList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
        $nonMenuCategory = StatusCategory::whereIn('id', [7, 10,4])->pluck('id')->toArray();

// Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();

        $clientList = User::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::all();

        $invoiceNo = PurchaseSr::select('invoice_no')->whereNotNull('invoice_no')->get();

        $productList = OrderSr::with('productInfo:id,name')->where('dealer',$dealer)->get();

        $purchaseDue = PurchaseSr::where('status', 21)->get(['id', 'supplier_id', 'total_amt', 'invoice_no']);

        return view('content.srinfo.purchase', compact('purchaseDue','purchaseList','dealers','statusList','productList','products','invoiceNo','clientList','pending','purchaseAmount','paidAmount','dueAmount','menuID'));

    }

    public function purchaseCreation(Request $request){
    
        $request->validate([
            'dealer' => 'required|string|max:300',
            'purchase_type' => 'required|string|max:300',
            'product_id' => 'nullable|array', 
            'suplier_id' => 'required|integer',
            'product' => 'nullable|array',
            'qty' => 'nullable|array',
            'tax' => 'nullable|array',
            'rate' => 'nullable|array',
            'purchase_amount' => 'nullable|array',
            'sgst_amount' => 'nullable|array',
            'cgst_amount' => 'nullable|array',
            'total_rate' => 'nullable|array',
            'net_amount' => 'required|numeric',
            'tax_amount' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'total_sgst' => 'required|numeric',
            'total_cgst' => 'required|numeric',
            'hsn_code' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();
            $user = Auth::user();
            $settings = $this->settings;
            $suplierId = $request->suplier_id;
            // Handle client creation
            
            
            if($suplierId == 0){
                return response()->json(['success' => false, 'message' => 'Please Add the dealer first!'], 400);
            }
            if(empty($request->invoice_no) || empty($request->invoice_date)){
                $status = 20;
            }
            else{
                $status = 21;
            }
            $purchaseCount = PurchaseSr::withTrashed()->count();
            $purchaseID = $settings->purchase_prefix . "-" . ($purchaseCount + 1);
            $purchase = PurchaseSr::create([
                        'invoice_no' => $request->invoice_no,
                        'invoice_date' => $request->invoice_date,
                        'purchase_no' => $purchaseID,
                        'supplier_id' => $suplierId,
                        'created_by' => $user->id,
                        'total_amt' => $request->total_amount, 
                        'toatal_tax' => $request->tax_amount,
                        'net_amt' => $request->net_amount,
                        'sgst_amt' => $request->total_sgst,
                        'cgst_amt' => $request->total_cgst,
                        'purchase_type' => $request->purchase_type,
                        'status' => $status,
                        'courier_amount' => $request->courier,
                        'courier_gst' => $request->courier_gst,
                        'direct' => 1,
            ]);
            // Create orders if products are provided
            if ($request->has('product') && is_array($request->product)) {

                foreach ($request->product as $index => $productName) {
                    if (!empty($productName)) {
                        // Handle product creation if product_id is 0 or missing
                        $productID = $request->product_id[$index] ?? 0;
                        if ($productID == 0) {
                            return response()->json(['success' => false, 'message' => 'Please Add the Product first!'], 400);
                        }
                        else{
                            $productData = Productmaster::find($productID);

                            if($productData){
                                $productData->hsncode = $request->hsn_code[$index] ?? '';
                                $productData->rate = $request->product_rate[$index] ?? 0;
                                $productData->updated_by = $user->id;
                                $productData->status = 1;
                                $productData->save();
                            }
                        }
            
                       PurchaseItemSr::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $productID,
                        'hsncode' => $request->hsn_code[$index] ?? '',
                        'qty' => $request->qty[$index] ?? 0,
                        'tax' => $request->tax[$index] ?? 0,
                        'rate' => $request->rate[$index] ?? 0,
                        'tax_amt' => $request->gst_amount[$index] ?? 0,
                        'total_amt' => $request->purchase_amount[$index] ?? 0,
                        'sgst' => $request->sgst_amount[$index] ?? 0,
                        'cgst' => $request->cgst_amount[$index] ?? 0,
                        'sgst_tax' => $request->sgst_tax[$index] ?? 0,
                        'cgst_tax' => $request->cgst_tax[$index] ?? 0,
                        'total_rate' => $request->total_rate[$index] ?? 0,
                        'created_by' => $user->id,
                       ]);

                       $categoryIds = [50, 51];

                        if (in_array($productData->categoryid, $categoryIds)) {
                            $qty = 1;
                        } else {
                            $qty = $request->qty[$index] ?? 0;
                        }

                       

                       $orderCount = OrderSr::where('purchase_id',$purchase->id)->count();

                       if($orderCount == 0){

                        for ($i = 0; $i < $qty; $i++) {

                            StockSr::create([
                                'product_id' => $productID,
                                'dealer_id' => $suplierId,
                                'created_by' => $user->id,
                                'status' => 17,
                            ]);
                        }

                       }
                
                }
            }
        }
            
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Purchase created successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }
    
    public function purchaserUpdation(Request $request){
    
        $request->validate([
            'id' => 'required|integer',
            'invoice_no' => 'nullable ',
            'invoice_date' => 'nullable',
            'purchase_type' => 'required|string|max:300',  
            'qty' => 'nullable|array',
            'tax' => 'nullable|array',
            'rate' => 'nullable|array',
            'purchase_amount' => 'nullable|array',
            'sgst_amount' => 'nullable|array',
            'cgst_amount' => 'nullable|array',
            'total_rate' => 'nullable|array',
            'net_amount' => 'required|numeric',
            'tax_amount' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'total_sgst' => 'required|numeric',
            'total_cgst' => 'required|numeric',
            'hsn_code' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();
            $user = Auth::user();
            $settings = $this->settings;
            $id = $request->id;
            
            
            $purchase = PurchaseSr::find($id);

            if(empty($request->invoice_no) || empty($request->invoice_date)){
                $status = 20;
            }
            else{
                $status = 21;
            }
            
            if($purchase){
                $purchase->invoice_no = $request->invoice_no;
                $purchase->invoice_date = $request->invoice_date;
                $purchase->purchase_type = $request->purchase_type;
                $purchase->net_amt = $request->net_amount;
                $purchase->toatal_tax = $request->tax_amount;
                $purchase->total_amt = $request->total_amount;
                $purchase->sgst_amt = $request->total_sgst;
                $purchase->cgst_amt = $request->total_cgst;
                $purchase->updated_by = $user->id;
                $purchase->status = $status;
                $purchase->courier_amount = $request->courier;
                $purchase->courier_gst = $request->courier_gst;
                $purchase->save();

                $purchaseItemIDs = $request->purchaseItem_id;
                $existingItemIds = $purchase->purchaseItemInfo()->pluck('id')->toArray();
    
            // Identify and force delete the services that are no longer needed
            $deleteIDs = array_diff($existingItemIds, $purchaseItemIDs);

            if (!empty($deleteIDs)) {
                $purchase->purchaseItemInfo()->whereIn('id', $deleteIDs)->forceDelete();
            }


                if ($request->has('purchaseItem_id') && is_array($request->purchaseItem_id)) {

                    foreach ($request->purchaseItem_id as $index => $purchaseID) {
                        if ($purchaseID != 0) {

                            $productID = $request->product_id[$index];

                            $productData = Productmaster::find($productID);

                                if($productData){
                                    $productData->hsncode = $request->hsn_code[$index] ?? '';
                                    if($request->product_rate[$index] != 0 || !empty($request->product_rate[$index])){
                                        $productData->rate = $request->product_rate[$index];
                                        $productData->status = 1;
                                    }
                                    $productData->updated_by = $user->id;
                                    $productData->save();
                                }

                            $purchaseItem = PurchaseItemSr::find($purchaseID);

                            if($purchaseItem){
                                $purchaseItem->hsncode = $request->hsn_code[$index] ?? '';
                                $purchaseItem->qty = $request->qty[$index] ?? 0;
                                $purchaseItem->tax = $request->tax[$index] ?? 0;
                                $purchaseItem->rate = $request->rate[$index] ?? 0;
                                $purchaseItem->tax_amt = $request->gst_amount[$index];
                                $purchaseItem->total_amt = $request->purchase_amount[$index] ?? 0;
                                $purchaseItem->sgst = $request->sgst_amount[$index] ?? 0;
                                $purchaseItem->cgst = $request->cgst_amount[$index] ?? 0;
                                $purchaseItem->sgst_tax = $request->sgst_tax[$index] ?? 0;
                                $purchaseItem->cgst_tax = $request->cgst_tax[$index] ?? 0;
                                $purchaseItem->total_rate = $request->total_rate[$index] ?? 0;
                                $purchaseItem->updated_by = $user->id;
                                $purchaseItem->save();
                            }
                            
                    }
                    else{ 
                            $productID = $request->product_id[$index];

                            $productData = Productmaster::find($productID);

                                if($productData){
                                    $productData->hsncode = $request->hsn_code[$index] ?? '';
                                    if($request->product_rate[$index] != 0 || !empty($request->product_rate[$index])){
                                        $productData->rate = $request->product_rate[$index];
                                        $productData->status = 1;
                                    }
                                    $productData->updated_by = $user->id;
                                    $productData->save();
                                }

                     PurchaseItemSr::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $productID,
                        'hsncode' => $request->hsn_code[$index] ?? '',
                        'qty' => $request->qty[$index] ?? 0,
                        'tax' => $request->tax[$index] ?? 0,
                        'rate' => $request->rate[$index] ?? 0,
                        'tax_amt' => $request->gst_amount[$index] ?? 0,
                        'total_amt' => $request->purchase_amount[$index] ?? 0,
                        'sgst' => $request->sgst_amount[$index] ?? 0,
                        'cgst' => $request->cgst_amount[$index] ?? 0,
                        'sgst_tax' => $request->sgst_tax[$index] ?? 0,
                        'cgst_tax' => $request->cgst_tax[$index] ?? 0,
                        'total_rate' => $request->total_rate[$index] ?? 0,
                        'created_by' => $user->id,
                       ]);

                       $categoryIds = [50, 51];

                        if (in_array($productData->categoryid, $categoryIds)) {
                            $qty = 1;
                        } else {
                            $qty = $request->qty[$index] ?? 0;
                        }

                       $orderCount = OrderSr::where('purchase_id',$purchase->id)->count();

                       if($orderCount == 0){

                        for ($i = 0; $i < $qty; $i++) {

                            StockSr::create([
                                'product_id' => $productID,
                                'dealer_id' => $purchase->supplier_id,
                                'created_by' => $user->id,
                                'status' => 17,
                            ]);
                        }

                       }    
                    }
                }
            }
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Purchase updated successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function purchaseSatausUpdation(Request $request){

        $request->validate([
            'status' => 'required|numeric',
            'purchase_id' => 'required|integer',
        ]);
    
        $id = $request->purchase_id;
        $user = Auth::user();
        $status = $request->status;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $purchase = PurchaseSr::find($id);
            
                if ($purchase) {
                    $purchase->status = $status;
                    $purchase->updated_by = $user->id;
                
                    // Set specific dates based on status
                    switch ($status) {
                        case 14:
                            $purchase->paid_date = Carbon::now();
                            $purchase->paid_amount += $request->paid_amount;
                            break;
                        case 3:
                            $purchase->paid_date = Carbon::now();
                            $purchase->paid_amount += $request->paid_amount;
                            break;
                    }
                
                    $purchase->save();
                }
                    
                
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }

    }

    public function purchaseNoteUpdation(Request $request){
        $request->validate([
            'note' => 'nullable|string',
            'id' => 'required|integer',
        ]);
    
        $id = $request->id;
        $user = Auth::user();
        $note = $request->note;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $purchase = PurchaseSr::find($id);
            
                if ($purchase) {
                    $purchase->note = $note;
                    $purchase->updated_by = $user->id;
                    $purchase->save();
                }
                     
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Note Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }

    }

    public function purchaseBulkPay(Request $request)
{
    $request->validate([
        'purchase_ids' => 'required|array',
        'purchase_ids.*' => 'exists:purchase_srs,id', // Ensure each ID exists in the table
        'note' => 'required|string',
    ]);

    $user = Auth::user();

    try {
        // Start the transaction
        DB::beginTransaction();

        // Loop through the selected purchase IDs
        foreach ($request->purchase_ids as $id) {
            if (!empty($id)) {
                $purchase = PurchaseSr::find($id);

                if ($purchase && $purchase->status != 3) {  // Check if the purchase exists and is not already marked as paid
                    // Update the payment details
                    $note = trim($purchase->note . " " . $request->note);  // Append note
                    $purchase->status = 3;  // Set status to "paid"
                    $purchase->paid_date = Carbon::now();
                    $purchase->paid_amount = $purchase->total_amt;  // Assuming full payment for each
                    $purchase->updated_by = $user->id;
                    $purchase->note = $note;
                    $purchase->save();
                }
            }
        }

        // Commit the transaction
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Purchase updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}


    public function estimateList(Request $request){

        $menuID = $request->id;


        $client = $request->input('estimate_client', 0);  
        $estimateNo = $request->input('estimate_no', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $totalEstimationQuery = EstimationSr::query();
        $generatedQuery = EstimationSr::query();
        $approvedQuery = EstimationSr::query();
        $declinedQuery = EstimationSr::query();

        $query = EstimationSr::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','clientInfo:id,name,mobile_no','estimateItemInfo' => function($query) {
            $query->with(['productInfo:id,name']);
            },
            ])->orderBy('id', 'desc');

        if ($client != 0) {
            $query->where('client_id', $client); 

            $totalEstimationQuery->where('client_id', $client);
            $generatedQuery->where('client_id', $client);
            $approvedQuery->where('client_id', $client);
            $declinedQuery->where('client_id', $client);
        }
     
        if ($estimateNo != 0) {
            $query->where('estimation_no', $estimateNo);
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('estimation_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('mobile_no', 'LIKE', "%{$search}%")
                            ->orWhere('name', 'LIKE', "%{$search}%"); // Combined these into one 'orWhere'
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }
        

       $totalEstimation = $totalEstimationQuery->count();
       $generated =  $generatedQuery->where('status',12)->count();
       $approved =  $approvedQuery->where('status',22)->count();
       $declined = $declinedQuery->where('status',23)->count();

        $estimationList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();


        $statusCategoryIds = [$menuCategory->id];

        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $clientList = User::orderBy('id', 'desc')->get();

        $products = Productmaster::all();

        if($client != 0){
            $estimationNo = EstimationSr::select('estimation_no')->where('client_id',$client)->whereNotNull('estimation_no')->get();
        }
        else{
            $estimationNo = EstimationSr::select('estimation_no')->whereNotNull('estimation_no')->get();
        }

        $template = Template::all();

        return view('content.srinfo.estimate', compact('totalEstimation','generated','approved','declined','estimationList','statusList','products','estimationNo','clientList','template','menuID'));

    }

    public function newEstimate(Request $request, $clientId,$temp,$mobile,$client,$menuID){
        
        $settings = $this->settings;
        $user = Auth::user();
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            if ($clientId == 0) {
                // Check if the mobile number already exists
                $existingClient = User::where('mobile_no', $mobile)->first();
            
                if ($existingClient) {
                    
                    $clientId = $existingClient->id;
                }
                else{
                    $newClient = User::create([
                        'name' => $client,
                        'mobile_no' => $mobile,
                        'billing_name' => $client,
                        'billing_mobile' => $mobile,
                        'created_by' => $user->id,
                        'role_id' => 4,
                        'password' => Hash::make("Welcome@123"),
                        'type' => 1
                    ]);
                    $clientId = $newClient->id;
                }
                
            }
            $startDate = now()->month >= 4 
                ? now()->startOfYear()->addMonths(3) // April 1 of the current year
                : now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year

            $endDate = $startDate->copy()->addYear()->subDay(); // March 31 of the next year
                        
            $estimationCount = EstimationSr::whereBetween('created_at', [$startDate, $endDate])->count();            
            $estimateNo = $settings->estimation_prefix. $settings->estimation_sufix . "/" . ($settings->invoice_count + $estimationCount);
            $products = Productmaster::all();
                
        DB::commit();
        if($temp == 0){
            return view('content.srinfo.estimatenew', compact('estimateNo','client','mobile','clientId','products','menuID'));
        }
        else{
            $estimateItemInfo = EstimationItemSr::where('temp_id',$temp)->get();
            return view('content.srinfo.estimateTemp', compact('estimateNo','client','mobile','clientId','products','estimateItemInfo','menuID'));

        }
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


    }

    public function estimateCreation(Request $request){
        $request->validate([
            'id' => 'required|integer',
            'product.*' => 'required|string',
            'hsn.*' => 'nullable|string',
            'gst.*' => 'nullable|numeric',
            'qty.*' => 'nullable|numeric',
            'rate.*' => 'nullable|numeric',
            'amount.*' => 'nullable|numeric',
            'sgst.*' => 'nullable|string',
            'cgst.*' => 'nullable|string',
            'tax.*' => 'nullable|string',
            'totalRate.*' => 'nullable|string',
        ]);
    
        $user = Auth::user();
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
    
            if($request->temp == 1){
                $template = Template::create([
                    'name' => $request->tempName,
                    'type' => $request->tempType,
                    'created_by' => $user->id
                ]);
    
                $tempID = $template->id;
            }
            else{
                $tempID = 0;
            }
            $estimate = EstimationSr::create([
                'client_id' => $request->id,
                'estimation_no'=> $request->est_no,
                'total_amt'=> $request->total_estimate,
                'sgst_amt'=> $request->total_sgst,
                'cgst_amt'=> $request->total_cgst,
                'toatal_tax'=> $request->total_tax,
                'net_amt'=> $request->total_rate,
                'created_by' => $user->id,
                'status' => 12,
                'round_off' => $request->roundOff,
            ]);
    
        foreach ($request->product as $key => $product) {
            EstimationItemSr::create([
                's_no' => $request->s_no[$key] ?? null,
                'estimation_id'=> $estimate->id,
                'product' => $product,
                'hsn' => $request->hsn[$key] ?? null,
                'qty' => $request->qty[$key] ?? 0,
                'tax' => $request->gst[$key] ?? 0,
                'sgst' => $request->sgstPercent[$key] ?? 0,
                'cgst' => $request->cgstPercent[$key] ?? 0,
                'net_amount' => $request->netAmount[$key] ?? 0,
                'rate' => $request->rate[$key] ?? 0,
                'sgst_amt' => $request->sgst[$key] ?? 0,
                'cgst_amt' => $request->cgst[$key] ?? 0,
                'tax_amt' => $request->tax[$key] ?? 0,
                'total_amt' => $request->amount[$key] ?? 0,
                'total_rate' => $request->totalRate[$key] ?? 0,
                'temp_id' => $tempID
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

    public function estimationView(Request $request,$id,$menuID){

        $estimate = EstimationSr::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','clientInfo','estimateItemInfo'])->find($id);

        $indianNumberTransformer = new IndianNumberTransformer();

        $grandTotalInWords = $indianNumberTransformer->toWords($estimate->total_amt);
    
        if (substr($estimate->total_amt, -1) == '0') {
            $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
        }
    
        $grandTotalInWords = ucwords($grandTotalInWords);
    

        return view('content.srinfo.estimateView', compact('estimate','grandTotalInWords','menuID'));

    }
    
    public function estimateEdit(Request $request,$id,$menuID){
            
            $estimate = EstimationSr::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','clientInfo','estimateItemInfo'])->find($id);

            $products = Productmaster::all();
                
        
        return view('content.srinfo.estimateEdit', compact('estimate','products','menuID'));

    }

    public function estimateUpdate(Request $request){
        
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $user = Auth::user();
            $id = $request->id;
    
            // Find the estimate record
            $estimate = EstimationSr::find($id);
    
            if($estimate){
                    $estimate->sgst_amt = $request->total_sgst;
                    $estimate->cgst_amt = $request->total_cgst;
                    $estimate->net_amt = $request->total_rate;
                    $estimate->toatal_tax = $request->total_tax;
                    $estimate->total_amt = $request->total_estimate;
                    $estimate->round_off = $request->roundOff;
                    $estimate->save();
            }
            // Fetch existing service IDs related to the estimate
            $itemIDs = $request->item_id;
            $existingItemIds = $estimate->estimateItemInfo()->pluck('id')->toArray();
    
            // Identify and force delete the services that are no longer needed
            $deleteIDs = array_diff($existingItemIds, $itemIDs);
            if (!empty($deleteIDs)) {
                $estimate->estimateItemInfo()->whereIn('id', $deleteIDs)->forceDelete();
            }
    
            // Update existing services or create new ones
            foreach ($request->item_id as $key => $itemID) {
                if ($itemID != 0) {
                    EstimationItemSr::where('id', $itemID)->update([
                        's_no' => $request->s_no[$key] ?? null,
                        'product' => $request->product[$key] ?? null,
                        'hsn' => $request->hsn[$key] ?? null,
                        'qty' => $request->qty[$key] ?? 0,
                        'tax' => $request->gst[$key] ?? 0,
                        'sgst' => $request->sgstPercent[$key] ?? 0,
                        'cgst' => $request->cgstPercent[$key] ?? 0,
                        'net_amount' => $request->netAmount[$key] ?? 0,
                        'rate' => $request->rate[$key] ?? 0,
                        'sgst_amt' => $request->sgst[$key] ?? 0,
                        'cgst_amt' => $request->cgst[$key] ?? 0,
                        'tax_amt' => $request->tax[$key] ?? 0,
                        'total_amt' => $request->amount[$key] ?? 0,
                        'total_rate' => $request->totalRate[$key] ?? 0,
                    ]);
                } else {
                    EstimationItemSr::create([
                        's_no' => $request->s_no[$key] ?? null,
                        'estimation_id'=> $estimate->id,
                        'product' => $request->product[$key] ?? null,
                        'hsn' => $request->hsn[$key] ?? null,
                        'qty' => $request->qty[$key] ?? 0,
                        'tax' => $request->gst[$key] ?? 0,
                        'sgst' => $request->sgstPercent[$key] ?? 0,
                        'cgst' => $request->cgstPercent[$key] ?? 0,
                        'net_amount' => $request->netAmount[$key] ?? 0,
                        'rate' => $request->rate[$key] ?? 0,
                        'sgst_amt' => $request->sgst[$key] ?? 0,
                        'cgst_amt' => $request->cgst[$key] ?? 0,
                        'tax_amt' => $request->tax[$key] ?? 0,
                        'total_amt' => $request->amount[$key] ?? 0,
                        'total_rate' => $request->totalRate[$key] ?? 0,
                    ]);
                }
            }
    
            // Commit transaction
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Estimation Updated successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'An error occurred while updating the estimation.'], 400);
        }
    }

    public function estimateStatusUpdate(Request $request){
        $request->validate([
            'status' => 'required|numeric',
            'estimate_id' => 'required|integer',
        ]);
    
        $id = $request->estimate_id;
        $status = $request->status;
        $user = Auth::user();
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $estimate = EstimationSr::find($id);
            
            if($estimate){
                $estimate->status = $status;
                $estimate->updated_by = $user->id;
                $estimate->save();
            }
                        
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    

    }

    public function estimateNoteUpdation(Request $request){
        $request->validate([
            'note' => 'nullable|string',
            'id' => 'required|integer',
        ]);
    
        $id = $request->id;
        $user = Auth::user();
        $note = $request->note;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $estimate = EstimationSr::find($id);
            
                if ($estimate) {
                    $estimate->note = $note;
                    $estimate->updated_by = $user->id;
                    $estimate->save();
                }
                     
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Note Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }

    }

    public function estimateSend(Request $request){

        $id = $request->est_id;
        $mobile = $request->mobile;

        $settings = $this->settings;

        try {
       
                $estimate = EstimationSr::find($id);

                if($estimate){
                    $templateName = "sr_link_est";

                    if($settings->live == 1){
                        $whatsAppResponse = $this->whatsAppMessage($id,$templateName,$mobile);
            
                        if ($whatsAppResponse['status'] === 'error') {
                            throw new \Exception($whatsAppResponse['message']);
                        }
                    }
                   
                    
                    return response()->json(['success' => true, 'message' => 'Estimation Sent successfully!'], 200);
    
                }
                else{

                    return response()->json(['success' => false, 'message' => 'Something went wrong!'], 400);

                }

        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

        
    }


    public function salesList(Request $request){

        $menuID = $request->id;
        $user = Auth::user();
        $client = $request->input('invoice_client', 0);  
        $gstType = $request->input('gst_type', 0);  
        $invoiceNo = $request->input('invoice_no', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $saleAmountQuery = BillingSr::query();
        $todayAmountQuery = BillingSr::query();
        $paidAmountQuery = BillingSr::query();
        $partialAmountQuery = BillingSr::query();
        $dueAmountQuery = BillingSr::query();
        $gpayQuery = BillingSr::query();
        $cashQuery = BillingSr::query();
        $todayGpayQuery = BillingSr::query();
        $todayCashQuery = BillingSr::query();

        $cancelAmountQuery = BillingSr::query();

        $today = now()->toDateString();

        $query = BillingSr::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','clientInfo:id,name,mobile_no','billingItemInfo','jobInfo'])->orderBy('id', 'desc');

        if ($client != 0) {
            $query->where('client_id', $client); 

            $saleAmountQuery->where('client_id', $client);
            $todayAmountQuery->where('client_id', $client);
            $paidAmountQuery->where('client_id', $client);
            $partialAmountQuery->where('client_id', $client);
            $dueAmountQuery->where('client_id', $client);
            $cancelAmountQuery->where('client_id', $client);

            $gpayQuery->where('client_id', $client);
            $cashQuery->where('client_id', $client);
            $todayGpayQuery->where('client_id', $client);
            $todayCashQuery->where('client_id', $client);

            
        }
     
        if ($gstType != 0) {
            $query->where('type', $gstType);

            $saleAmountQuery->where('type', $gstType);
            $todayAmountQuery->where('type', $gstType);
            $paidAmountQuery->where('type', $gstType);
            $partialAmountQuery->where('type', $gstType);
            $dueAmountQuery->where('type', $gstType);
            $cancelAmountQuery->where('type', $gstType);

            $gpayQuery->where('type', $gstType);
            $cashQuery->where('type', $gstType);
            $todayGpayQuery->where('type', $gstType);
            $todayCashQuery->where('type', $gstType);
        }

        if ($invoiceNo != 0) {
            $query->where('invoice_no', $invoiceNo);

            $gpayQuery->where('invoice_no', $invoiceNo);
            $cashQuery->where('invoice_no', $invoiceNo);
            $todayGpayQuery->where('invoice_no', $invoiceNo);
            $todayCashQuery->where('invoice_no', $invoiceNo);
            $cancelAmountQuery->where('invoice_no', $invoiceNo);


        }
    
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $saleAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $paidAmountQuery->whereBetween('d_paid_date', [$startDate, $endDate]);
                $cancelAmountQuery->whereBetween('d_paid_date', [$startDate, $endDate]);
                $partialAmountQuery->whereBetween('d_paid_date', [$startDate, $endDate]);
                $dueAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $gpayQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $cashQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                

            }
        }
        
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('invoice_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('mobile_no', 'LIKE', "%{$search}%")
                            ->orWhere('name', 'LIKE', "%{$search}%"); // Combined these into one 'orWhere'
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }
        
       if($user->id == 1){
        $saleAmount = $saleAmountQuery->whereNot('status',6)->sum('total_amt');
        $todayAmount = $todayAmountQuery->whereNot('status',6)->whereDate('created_at', $today)->sum('total_amt');
        $paidAmount = $paidAmountQuery->whereNot('status',6)->where('status',3)->sum('total_amt');
        $partialAmount = $partialAmountQuery->where('status', 14)->sum('paid_amt');
        $cancelAmount = $cancelAmountQuery->where('status',6)->whereNotNull('d_paid_date')->sum('total_amt');
        $paidAmount += $partialAmount + $cancelAmount;
        $saleAmount += $cancelAmount;
        $dueAmount = $saleAmount - $paidAmount;

       }
       else{
        $saleAmount = $saleAmountQuery->whereNot('status',6)->sum('bill_total_amt');
        $todayAmount = $todayAmountQuery->whereNot('status',6)->whereDate('created_at', $today)->sum('bill_total_amt');
        $paidAmount = $paidAmountQuery->whereNot('status',6)->where('status',3)->sum('bill_total_amt');
        $partialAmount = $partialAmountQuery->where('status', 14)->sum('paid_amt');
        $paidAmount += $partialAmount;
        $dueAmount = $saleAmount - $paidAmount;
       } 
        

       $saleAmount = NumberFormatter::formatIndian($saleAmount);

       $todayAmount = NumberFormatter::formatIndian($todayAmount);

       $paidAmount = NumberFormatter::formatIndian($paidAmount);

       $partialAmount = NumberFormatter::formatIndian($partialAmount);

       $dueAmount = NumberFormatter::formatIndian($dueAmount);
        

        $todayGpay = $todayGpayQuery->whereDate('created_at', $today)->sum('g_pay');
        $todayCash = $todayCashQuery->whereDate('created_at', $today)->sum('cash');

        $gpay = $gpayQuery->sum('g_pay');
        $cash = $cashQuery->sum('cash');

        $invoiceList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
        $nonMenuCategory = StatusCategory::whereIn('id', [7,16])->pluck('id')->toArray();

        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);


        $statusList = Status::whereIn('category', $statusCategoryIds)->get();

        $clientList = User::orderBy('id', 'desc')->get();

        $products = Productmaster::all();

        if ($client != 0) {
            $invoiceNo = BillingSr::select('invoice_no')->whereNotNull('invoice_no')->where('client_id',$client)->get();

        }
        else{
            $invoiceNo = BillingSr::select('invoice_no')->whereNotNull('invoice_no')->get();
        }    


        $estimationNo = EstimationSr::select('id','estimation_no','client_id')->whereNotNull('estimation_no')->where('status',22)->orderBy('id', 'desc')->get();

        return view('content.srinfo.salesList', compact('gpay','cash','todayGpay','todayCash','invoiceList','statusList','products','invoiceNo','clientList','saleAmount','todayAmount','paidAmount','dueAmount','estimationNo','menuID'));

    }

    public function newSales(Request $request, $clientId,$temp,$mobile,$client,$type,$menuID,$redirect){
        
        $settings = $this->settings;
        $user = Auth::user();
        $jobID = 0;
        try {
            // Start the transaction
            DB::beginTransaction();
    
            if ($clientId == 0) {
                // Check if the mobile number already exists
                $existingClient = User::where('mobile_no', $mobile)->first();
            
                if ($existingClient) {
                    
                    $clientId = $existingClient->id;

                }
                else{
                    $newClient = User::create([
                        'name' => $client,
                        'mobile_no' => $mobile,
                        'billing_name' => $client,
                        'billing_mobile' => $mobile,
                        'created_by' => $user->id,
                        'role_id' => 4,
                        'password' => Hash::make("Welcome@123"),
                        'type' => 1
                    ]);
                    $clientId = $newClient->id;
                }
                
            }
              
            $job = JobListSr::where('user_id', $clientId)->whereIn('status', [5, 7])->exists(); 

            if ($job) {
             return response()->json(['success' => false, 'message' => 'Please deliver the job first'], 400);
            }
            if($redirect == 1){
                return response()->json(['success' => true, 'message' => 'Redirecting To the Billing'], 200);

            }

            $client = User::find($clientId);
            
            $startDate = now()->month >= 4 
                ? now()->startOfYear()->addMonths(3) // April 1 of the current year
                : now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year

            $endDate = $startDate->copy()->addYear()->subDay(); // March 31 of the next year

            $billCount = BillingSr::whereBetween('created_at', [$startDate, $endDate])->count();

            $invoiceNo = $settings->invoice_prefix. $settings->invoice_sufix . "/" . ($settings->invoice_count + $billCount);
            $stocks = StockSr::where('status',17)->get();
            $products = Productmaster::all();
                
        DB::commit();

        if($type == 1){
            if($temp != 0){
                $estimateItemInfo = EstimationItemSr::where('estimation_id',$temp)->get();

                return view('content.srinfo.salesTemp', compact('invoiceNo','client','products','stocks','estimateItemInfo','type','menuID'));

            }
            else{

                return view('content.srinfo.salesNew', compact('invoiceNo','client','products','stocks','type','menuID','jobID'));
            }
        }
        elseif($type == 2){
            if($temp != 0){
                $estimateItemInfo = EstimationItemSr::where('estimation_id',$temp)->get();

                return view('content.srinfo.salesTemp', compact('invoiceNo','client','products','stocks','estimateItemInfo','type','menuID'));

        }
        else{

            return view('content.srinfo.salesNew', compact('invoiceNo','client','products','stocks','type','menuID','jobID'));
        }
        }
        else{

            if($temp != 0){
                $estimateItemInfo = EstimationItemSr::where('estimation_id',$temp)->get();

                return view('content.srinfo.salesTempIgst', compact('invoiceNo','client','products','stocks','estimateItemInfo','type','menuID'));

        }
        else{

            return view('content.srinfo.salesNewIgst', compact('invoiceNo','client','products','stocks','type','menuID','jobID'));
        }

        }

       
                
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


    }

    public function jobSales(Request $request, $jobID,$type){
        
        $settings = $this->settings;
        $user = Auth::user();
        $menuID = 31;
    
        try {
        
            DB::beginTransaction();
    
            $job = JobListSr::find($jobID);

            $client = User::find($job->user_id);
            
            $startDate = now()->month >= 4 
            ? now()->startOfYear()->addMonths(3) // April 1 of the current year
            : now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year

        $endDate = $startDate->copy()->addYear()->subDay(); // March 31 of the next year

        $billCount = BillingSr::whereBetween('created_at', [$startDate, $endDate])->count();

            $invoiceNo = $settings->invoice_prefix. $settings->invoice_sufix . "/" . ($settings->invoice_count + $billCount);
            $stocks = StockSr::where('status',17)->get();
            $products = Productmaster::all();
                
            $orderCount = OrderSr::where('job_id')->count();
    
            // if($orderCount != 0){
                
            //     $orderData = OrderSr::where('job_id',$id)

            //     return view('content.srinfo.salesTemp', compact('invoiceNo','client','products','stocks','estimateItemInfo','type','menuID'));

            // }
            // else{
                if($type != 3){
                    return view('content.srinfo.salesNew', compact('invoiceNo','client','products','stocks','type','menuID','jobID'));

                }
                else{
                    return view('content.srinfo.salesNewIgst', compact('invoiceNo','client','products','stocks','type','menuID','jobID'));

                }
            // }
        

       
                
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


    }

    public function salesCreation(Request $request){
    
        $request->validate([
            'id' => 'required|integer',
            'type' => 'required|integer',
            'product.*' => 'required|string',
            'sno.*' => 'nullable|string',
            'hsn.*' => 'nullable|string',
            'gst.*' => 'nullable|numeric',
            'qty.*' => 'nullable|numeric',
            'rate.*' => 'nullable|numeric',
            'amount.*' => 'nullable|numeric',
            'sgst.*' => 'nullable|string',
            'cgst.*' => 'nullable|string',
            'tax.*' => 'nullable|string',
            'totalRate.*' => 'nullable|string',
        ]);
    
        $user = Auth::user();
        $type = $request->type;
        try {
            // Start the transaction
            DB::beginTransaction();
    
            if($type == 1 && $type == 3){
                if ($job = JobListSr::find($request->job_id)) {
                    $job->update(['gst' => 1]);
                }
                
                $sales = BillingSr::create([
                    'job_id' => $request->job_id ?? 0,
                    'client_id' => $request->id,
                    'invoice_no'=> $request->inv_no,
                    'total_amt'=> $request->total_amount,
                    'sgst_amt'=> $request->total_sgst ?? 0,
                    'cgst_amt'=> $request->total_cgst ?? 0,
                    'toatal_tax'=> $request->total_tax,
                    'net_amt'=> $request->total_rate,
                    'round_off' => $request->roundOff ?? 0,
                    'discount' => $request->discount ?? 0,
    
                    'bill_total_amt'=> $request->total_amount,
                    'bill_sgst_amt'=> $request->total_sgst ?? 0,
                    'bill_cgst_amt'=> $request->total_cgst ?? 0,
                    'bill_toatal_tax'=> $request->total_tax,
                    'bill_net_amt'=> $request->total_rate,
                    'bill_round_off' => $request->roundOff ?? 0,
    
                    'type' => $request->type,
                    'status' => 13,
                    'created_by' => $user->id,
                ]);

                foreach ($request->product as $key => $product) {
                    // Create the billing item
                    BillingItemSr::create([
                        's_no' => $request->s_no[$key] ?? null,
                        'invoice_id'=> $sales->id,
                        'product' => $product,
                        'sno' => $request->sno[$key] ?? null,
                        'hsn' => $request->hsn[$key] ?? null,
                        'qty' => $request->qty[$key] ?? 0,
                        'tax' => $request->gst[$key] ?? 18,
                        'sgst' => $request->sgstPercent[$key] ?? 9, 
                        'cgst' => $request->cgstPercent[$key] ?? 9,
                        'rate' => $request->rate[$key] ?? 0,

                        'sgst_amt' => $request->sgst[$key] ?? 0,
                        'cgst_amt' => $request->cgst[$key] ?? 0,
                        'tax_amt' => $request->tax[$key] ?? 0,
                        'total_amt' => $request->amount[$key] ?? 0,
                        'total_rate' => $request->totalRate[$key] ?? 0,

                        'bill_rate' => $request->rate[$key] ?? 0,
                        'bill_sgst_amt' => $request->sgst[$key] ?? 0,
                        'bill_cgst_amt' => $request->cgst[$key] ?? 0,
                        'bill_tax_amt' => $request->tax[$key] ?? 0,
                        'bill_total_amt' => $request->amount[$key] ?? 0,
                        'bill_total_rate' => $request->totalRate[$key] ?? 0,

                        'net_amount' => $request->netAmount[$key] ?? 0,
                        'bill_net_amount' => $request->bill_netAmount[$key] ?? 0,

                        'type' => $request->type,
                    ]);
                
                    // Process serial numbers (SNO)
                    $serialNumbers = explode(',', $request->sno[$key] ?? '');
                
                    foreach ($serialNumbers as $sno) {
                        $stock = StockSr::where('sno', $sno)->first();
                        if ($stock) {
                            $stock->update(['status' => 18,'sold_to' => $request->id,'sold_at' => Carbon::now() ]); // Update status to "sold"
                        }
                    }
                }
        
            }
            else{

                $billTotalAmount = $request->bill_total_amount ?? 0;

                if($billTotalAmount == 0){
                    return response()->json(['success' => false, 'message' => 'Please Add the Purchase Entry for the Product!'], 400);
                }
                $sales = BillingSr::create([
                    'job_id' => $request->job_id ?? 0,
                    'client_id' => $request->id,
                    'invoice_no'=> $request->inv_no,
                    'total_amt'=> $request->total_amount,
                    'sgst_amt'=> $request->total_sgst,
                    'cgst_amt'=> $request->total_cgst,
                    'toatal_tax'=> $request->total_tax,
                    'net_amt'=> $request->total_rate,
                    'round_off' => $request->roundOff ?? 0,
                    'discount' => $request->discount ?? 0,
    
                    'bill_total_amt'=> $request->bill_total_amount,
                    'bill_sgst_amt'=> $request->bill_total_sgst,
                    'bill_cgst_amt'=> $request->bill_total_cgst,
                    'bill_toatal_tax'=> $request->bill_total_tax,
                    'bill_net_amt'=> $request->bill_total_rate,
                    'bill_round_off' => $request->bill_roundOff ?? 0,
    
                    'type' => $request->type,
                    'status' => 13,
                    'created_by' => $user->id,
                ]);

                foreach ($request->product as $key => $product) {
                    // Create the billing item
                    BillingItemSr::create([
                        's_no' => $request->s_no[$key] ?? null,
                        'invoice_id'=> $sales->id,
                        'product' => $product,
                        'sno' => $request->sno[$key] ?? null,
                        'hsn' => $request->hsn[$key] ?? null,
                        'qty' => $request->qty[$key] ?? 0,
                        'tax' => $request->gst[$key] ?? 18,
                        'sgst' => $request->sgstPercent[$key] ?? 9, 
                        'cgst' => $request->cgstPercent[$key] ?? 9,
                        'rate' => $request->rate[$key] ?? 0,

                        'sgst_amt' => $request->sgst[$key] ?? 0,
                        'cgst_amt' => $request->cgst[$key] ?? 0,
                        'tax_amt' => $request->tax[$key] ?? 0,
                        'total_amt' => $request->amount[$key] ?? 0,
                        'total_rate' => $request->totalRate[$key] ?? 0,

                        'bill_rate' => $request->bill_rate[$key] ?? 0,
                        'bill_sgst_amt' => $request->bill_sgst[$key] ?? 0,
                        'bill_cgst_amt' => $request->bill_cgst[$key] ?? 0,
                        'bill_tax_amt' => $request->bill_tax[$key] ?? 0,
                        'bill_total_amt' => $request->bill_amount[$key] ?? 0,
                        'bill_total_rate' => $request->bill_totalRate[$key] ?? 0,

                        'net_amount' => $request->netAmount[$key] ?? 0,
                        'bill_net_amount' => $request->bill_netAmount[$key] ?? 0,

                        'type' => $request->type,
                    ]);
                
                    // Process serial numbers (SNO)
                    $serialNumbers = explode(',', $request->sno[$key] ?? '');
                
                    foreach ($serialNumbers as $sno) {
                        $stock = StockSr::where('sno', $sno)->first();
                        if ($stock) {
                            $stock->update(['status' => 18,'sold_to' => $request->id,'sold_at' => Carbon::now() ]); // Update status to "sold"
                        }
                    }
                }
        
            }
    
            
            
            
    
        DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Sales created successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }

    public function salesView(Request $request,$id,$menuID){

    
        $invoice = BillingSr::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name,gst_no','clientInfo:id,name,mobile_no,address,billing_name,billing_mobile,billing_address,gst_no','billingItemInfo'])->find($id);
    
        $indianNumberTransformer = new IndianNumberTransformer();
    
        $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);
    
        if (substr($invoice->total_amt, -1) == '0') {
            $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
        }
    
        $grandTotalInWords = ucwords($grandTotalInWords);
    
    
        return view('content.srinfo.salesView', compact('invoice','grandTotalInWords','menuID'));
    
    }
    

    public function salesEdit(Request $request, $id,$menuID){
        $settings = $this->settings;
        $user = Auth::user();
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $stocks = StockSr::all();
            $products = Productmaster::all();
                
        DB::commit();

                $invoice = BillingSr::find($id);   
                
                if($invoice->type != 3){
                    return view('content.srinfo.salesEdit', compact('invoice','products','stocks','menuID'));

                }
                else{
                    return view('content.srinfo.salesEditIgst', compact('invoice','products','stocks','menuID'));

                }


            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


    }
    public function salesUpdation(Request $request){
        try {
            // Start the transaction
            DB::beginTransaction();
    
            $user = Auth::user();
            $id = $request->id;
            $type = $request->type;
            // Find the estimate record
            $invoice = BillingSr::find($id);
            if($type == 1 && $type == 3){
                if($invoice){
                        $invoice->sgst_amt = $request->total_sgst;
                        $invoice->cgst_amt = $request->total_cgst;
                        $invoice->net_amt = $request->total_rate;
                        $invoice->toatal_tax = $request->total_tax;
                        $invoice->total_amt = $request->total_amount;
                        $invoice->round_off = $request->roundOff ?? 0;
                        $invoice->discount = $request->discount ?? 0; 

                        $invoice->bill_total_amt = $request->total_amount;
                        $invoice->bill_sgst_amt = $request->total_sgst;
                        $invoice->bill_cgst_amt = $request->total_cgst;
                        $invoice->bill_toatal_tax = $request->total_tax;
                        $invoice->bill_net_amt = $request->total_rate;
                        $invoice->bill_round_off = $request->roundOff ?? 0;
    
                        $invoice->save();
                }
                // Fetch existing service IDs related to the estimate
                $itemIDs = $request->item_id;
                $existingItemIds = $invoice->billingItemInfo()->pluck('id')->toArray();

                // Identify and force delete the services that are no longer needed
                $deleteIDs = array_diff($existingItemIds, $itemIDs);
                if (!empty($deleteIDs)) {
                    $snosUpdate = BillingItemSr::whereIn('id', $deleteIDs)->pluck('sno')->toArray();

                        $serialNumbersUpdate = [];
                        foreach ($snosUpdate as $snoUpdate) {
                            if (!empty($snoUpdate)) {
                                $serialNumbersUpdate = array_merge($serialNumbersUpdate, explode(',', $snoUpdate));
                            }
                        }

                        $serialNumbersUpdate = array_filter($serialNumbersUpdate); // Remove empty values

                        if (!empty($serialNumbersUpdate)) {
                            StockSr::whereIn('sno', $serialNumbersUpdate)->update([
                                'status' => 17,
                                'sold_to' => 0,
                                'sold_at' => null,
                            ]);
                        }

                    $invoice->billingItemInfo()->whereIn('id', $deleteIDs)->forceDelete();
                }

                // Update existing services or create new ones
                foreach ($request->item_id as $key => $itemID) {
                        if ($itemID != 0) {
                            BillingItemSr::where('id', $itemID)->update([
                                's_no' => $request->s_no[$key],
                                'product' => $request->product[$key],
                                'sno' => $request->sno[$key],
                                'hsn' => $request->hsn[$key],
                                'qty' => $request->qty[$key],
                                'tax' => $request->gst[$key] ?? 18,
                                'sgst' => $request->sgstPercent[$key] ?? 9, 
                                'cgst' => $request->cgstPercent[$key] ?? 9,
                                'rate' => $request->rate[$key],
                                'sgst_amt' => $request->sgst[$key],
                                'cgst_amt' => $request->cgst[$key],
                                'tax_amt' => $request->tax[$key],
                                'total_amt' => $request->amount[$key],
                                'total_rate' => $request->totalRate[$key],

                                'bill_rate' => $request->rate[$key] ?? 0,
                                'bill_sgst_amt' => $request->sgst[$key] ?? 0,
                                'bill_cgst_amt' => $request->cgst[$key] ?? 0,
                                'bill_tax_amt' => $request->tax[$key] ?? 0,
                                'bill_total_amt' => $request->amount[$key] ?? 0,
                                'bill_total_rate' => $request->totalRate[$key] ?? 0,

                                'net_amount' => $request->netAmount[$key] ?? 0,
                                'bill_net_amount' => $request->bill_netAmount[$key] ?? 0,

                                
                            ]);
                        } else {
                            BillingItemSr::create([
                                's_no' => $request->s_no[$key],
                                'invoice_id'=> $invoice->id,
                                'product' => $request->product[$key],
                                'sno' => $request->sno[$key],
                                'hsn' => $request->hsn[$key],
                                'qty' => $request->qty[$key],
                                'tax' => $request->gst[$key] ?? 18,
                                'sgst' => $request->sgstPercent[$key] ?? 9, 
                                'cgst' => $request->cgstPercent[$key] ?? 9,
                                'rate' => $request->rate[$key],
                                'sgst_amt' => $request->sgst[$key],
                                'cgst_amt' => $request->cgst[$key],
                                'tax_amt' => $request->tax[$key],
                                'total_amt' => $request->amount[$key],
                                'total_rate' => $request->totalRate[$key], 
                                
                                'bill_rate' => $request->rate[$key] ?? 0,
                                'bill_sgst_amt' => $request->sgst[$key] ?? 0,
                                'bill_cgst_amt' => $request->cgst[$key] ?? 0,
                                'bill_tax_amt' => $request->tax[$key] ?? 0,
                                'bill_total_amt' => $request->amount[$key] ?? 0,
                                'bill_total_rate' => $request->totalRate[$key] ?? 0,

                                'net_amount' => $request->netAmount[$key] ?? 0,
                                'bill_net_amount' => $request->bill_netAmount[$key] ?? 0,

                            ]);
                        }

                        $serialNumbers = explode(',', $request->sno[$key] ?? '');
                
                        foreach ($serialNumbers as $sno) {
                            $stock = StockSr::where('sno', $sno)->where('status', 17)->first();
                            if ($stock) {
                                $stock->update(['status' => 18,'sold_to' => $invoice->client_id,'sold_at' => Carbon::now() ]); // Update status to "sold"
                            }
                        }
                }
            }
            else{
                    if($invoice){
                        $billTotalAmount = $request->bill_total_amount ?? 0;

                        if($billTotalAmount == 0){
                            return response()->json(['success' => false, 'message' => 'Please Add the Purchase Entry for the Product!'], 400);
                        }
                        $invoice->sgst_amt = $request->total_sgst;
                        $invoice->cgst_amt = $request->total_cgst;
                        $invoice->net_amt = $request->total_rate;
                        $invoice->toatal_tax = $request->total_tax;
                        $invoice->total_amt = $request->total_amount;
                        $invoice->round_off = $request->roundOff ?? 0;
                        $invoice->discount = $request->discount ?? 0; 

                        $invoice->bill_total_amt = $request->bill_total_amount;
                        $invoice->bill_sgst_amt = $request->bill_total_sgst;
                        $invoice->bill_cgst_amt = $request->bill_total_cgst;
                        $invoice->bill_toatal_tax = $request->bill_total_tax;
                        $invoice->bill_net_amt = $request->bill_total_rate;
                        $invoice->bill_round_off = $request->bill_roundOff ?? 0;

                        
                        $invoice->save();
                }
                // Fetch existing service IDs related to the estimate
                $itemIDs = $request->item_id;
                $existingItemIds = $invoice->billingItemInfo()->pluck('id')->toArray();

                // Identify and force delete the services that are no longer needed
                $deleteIDs = array_diff($existingItemIds, $itemIDs);
                if (!empty($deleteIDs)) {
                    $snosUpdate = BillingItemSr::whereIn('id', $deleteIDs)->pluck('sno')->toArray();

                    $serialNumbersUpdate = [];
                    foreach ($snosUpdate as $snoUpdate) {
                        if (!empty($snoUpdate)) {
                            $serialNumbersUpdate = array_merge($serialNumbersUpdate, explode(',', $snoUpdate));
                        }
                    }

                    $serialNumbersUpdate = array_filter($serialNumbersUpdate); // Remove empty values

                    if (!empty($serialNumbersUpdate)) {
                        StockSr::whereIn('sno', $serialNumbersUpdate)->update([
                            'status' => 17,
                            'sold_to' => 0,
                            'sold_at' => null,
                        ]);
                    }

                    $invoice->billingItemInfo()->whereIn('id', $deleteIDs)->forceDelete();
                }

                // Update existing services or create new ones
                foreach ($request->item_id as $key => $itemID) {
                        if ($itemID != 0) {
                            BillingItemSr::where('id', $itemID)->update([
                                's_no' => $request->s_no[$key],
                                'product' => $request->product[$key],
                                'sno' => $request->sno[$key],
                                'hsn' => $request->hsn[$key],
                                'qty' => $request->qty[$key],
                                'tax' => $request->gst[$key] ?? 18,
                                'sgst' => $request->sgstPercent[$key] ?? 9, 
                                'cgst' => $request->cgstPercent[$key] ?? 9,
                                'rate' => $request->rate[$key],
                                'sgst_amt' => $request->sgst[$key],
                                'cgst_amt' => $request->cgst[$key],
                                'tax_amt' => $request->tax[$key],
                                'total_amt' => $request->amount[$key],
                                'total_rate' => $request->totalRate[$key],

                                'bill_rate' => $request->bill_rate[$key] ?? 0,
                                'bill_sgst_amt' => $request->bill_sgst[$key] ?? 0,
                                'bill_cgst_amt' => $request->bill_cgst[$key] ?? 0,
                                'bill_tax_amt' => $request->bill_tax[$key] ?? 0,
                                'bill_total_amt' => $request->bill_amount[$key] ?? 0,
                                'bill_total_rate' => $request->bill_totalRate[$key] ?? 0,

                                'net_amount' => $request->netAmount[$key] ?? 0,
                                'bill_net_amount' => $request->bill_netAmount[$key] ?? 0,

                                
                            ]);
                        } else {
                            BillingItemSr::create([
                                's_no' => $request->s_no[$key],
                                'invoice_id'=> $invoice->id,
                                'product' => $request->product[$key],
                                'sno' => $request->sno[$key],
                                'hsn' => $request->hsn[$key],
                                'qty' => $request->qty[$key],
                                'tax' => $request->gst[$key] ?? 18,
                                'sgst' => $request->sgstPercent[$key] ?? 9, 
                                'cgst' => $request->cgstPercent[$key] ?? 9,
                                'rate' => $request->rate[$key],
                                'sgst_amt' => $request->sgst[$key],
                                'cgst_amt' => $request->cgst[$key],
                                'tax_amt' => $request->tax[$key],
                                'total_amt' => $request->amount[$key],
                                'total_rate' => $request->totalRate[$key], 
                                
                                'bill_rate' => $request->bill_rate[$key] ?? 0,
                                'bill_sgst_amt' => $request->bill_sgst[$key] ?? 0,
                                'bill_cgst_amt' => $request->bill_cgst[$key] ?? 0,
                                'bill_tax_amt' => $request->bill_tax[$key] ?? 0,
                                'bill_total_amt' => $request->bill_amount[$key] ?? 0,
                                'bill_total_rate' => $request->bill_totalRate[$key] ?? 0,

                                'net_amount' => $request->netAmount[$key] ?? 0,
                                'bill_net_amount' => $request->bill_netAmount[$key] ?? 0,

                            ]);
                        }

                        $serialNumbers = explode(',', $request->sno[$key] ?? '');
                
                        foreach ($serialNumbers as $sno) {
                            $stock = StockSr::where('sno', $sno)->where('status', 17)->first();
                            if ($stock) {
                                $stock->update(['status' => 18,'sold_to' => $invoice->client_id,'sold_at' => Carbon::now() ]); // Update status to "sold"
                            }
                        }
                }
            }
            
    
            // Commit transaction
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Invoice Updated Successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'An error occurred while updating the estimation.'], 400);
        }
    }

    public function saleStatusUpdate(Request $request){
        $request->validate([
            'status' => 'required|numeric',
            'sale_id' => 'required|integer',
        ]);
    
        $id = $request->sale_id;
        $status = $request->status;
        $settings = $this->settings;
        $user = Auth::user();
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $sale = BillingSr::find($id);
                $cStatus = $sale->status;
            
            if($sale){
                if($status == 25){
                    $sale->status = 21;
                }
                else{
                    if($status != 24){
                        $sale->status = $status;
                    }
                }
                
                $sale->updated_by = $user->id;
                if($status == 3 || $status == 14){
                    if($status == 3){
                        $request->validate([
                            'paid_amount' => 'required|numeric',
                            'mode_of_payment' => 'required|string',
                        ]);
                    }
                    else{
                        $request->validate([
                            'partial_amount' => 'required|numeric',
                            'mode_of_payment_p' => 'required|string',
                        ]);
                    }
                    
                    if ($status != 14 && ($job = JobListSr::find($request->job_id))) {
                        $toalAmount = $request->service_amount + $request->bill_amount;
                        $balanceAmount = $toalAmount - $request->paid_amount;
                        $jobPaidAmount = $job->paid_amount + $request->paid_amount;
                        $job->update([
                            'service_amount' => $request->service_amount,
                            'paid_amount' => $jobPaidAmount,
                            'mop' =>  $request->mode_of_payment,
                            'total_amount' => $toalAmount,
                            'balance_amount' => $balanceAmount,
                            'order_amount' => $request->bill_amount,
                            'status' => 8,
                            'updated_by' => $user->id,
                            'delivered_date' => Carbon::now(),
                        ]);
                    }
                    
                    if($status == 3){
                        $mop = $request->mode_of_payment;
                        $paidAmount = $request->paid_amount;
                    }
                    else{
                        $mop = $request->mode_of_payment_p;
                        $paidAmount = $request->partial_amount;
                    }
                    
                    $sale_total_amt = $sale->total_amt;
                    $balanceAmount = $sale_total_amt - $paidAmount;
                    $balanceAmount -= $request->service_amount;

                if($cStatus != 6){
                    $sale->paid_amt += $paidAmount;
                    $sale->balance_amt = $balanceAmount;
                    $sale->mfp = $request->mode_of_payment;
                    
                    $sale->paid_date = Carbon::now();
                    if ($sale->created_at->format('m') !== Carbon::now()->format('m') ||
                        $sale->created_at->format('Y') !== Carbon::now()->format('Y')) {
                        $sale->d_paid_date = $sale->created_at;
                    } else {
                        $sale->d_paid_date = Carbon::now();
                    }
                    
                    if($mop == "Cash"){
    
                        if ($status != 14 && ($job = JobListSr::find($request->job_id))) {
                            $job->update([
                                'cash' => $sale->cash + $paidAmount,
                                'received_amount' => $sale->received + $request->recived_amount ?? 0,
                                'given_amount' =>  $sale->given + $request->given_amount ?? 0,
                            ]);
                        }

                        $sale->cash += $paidAmount;
                        $sale->received += $request->recived_amount ?? 0;
                        $sale->given += $request->given_amount ?? 0;
    
                    }
                    elseif($mop == "Both"){
                        $recivedAmount = $request->cash_amount ?? 0;
                        $given = $request->both_given_amount ?? 0;
                        $casAmount = $recivedAmount - $given;

                        if ($status != 14 && ($job = JobListSr::find($request->job_id))) {
                            $job->update([
                                'cash' => $sale->cash + $casAmount,
                                'received_amount' => $sale->received + $recivedAmount ?? 0,
                                'given_amount' =>  $sale->given + $given ?? 0,
                                'g_pay' => $sale->g_pay + $request->gpay_amount ?? 0,
                            ]);
                        }

                        $sale->g_pay += $request->gpay_amount ?? 0;
                        $sale->cash += $casAmount ?? 0;
                        $sale->received += $recivedAmount;
                        $sale->given += $request->both_given_amount ?? 0;

                        
                    }
                    else{
                        if ($status != 14 && ($job = JobListSr::find($request->job_id))) {
                            $job->update([
                                'g_pay' => $sale->g_pay + $paidAmount ?? 0,
                            ]);
                        }

                        $sale->g_pay += $paidAmount;
                        
                    }
                }
                    
                }
                
                
                $sale->save();
            }
            
            if($settings->live == 1){
                if($status == 24 || $status == 25 || $status == 3 || $status == 14){
    
                    $templateName = "sr_link_inv";
                    $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0);
        
                    if ($whatsAppResponse['status'] === 'error') {
                        throw new \Exception($whatsAppResponse['message']);
                    }
                }
            }
            
            
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
    
    }
    

    public function stockList(Request $request){

        $menuID = $request->id;
        $category = $request->input('category', 0);  
        $stock_product = $request->input('stock_product', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $inStockQuery = StockSr::query();
        $soldOutQuery = StockSr::query();
        $snoPendingQuery = StockSr::query();

        $query = StockSr::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','soldInfo:id,name,mobile_no','orderInfo','productInfo','dealerInfo:id,name,mobile_no'])->orderBy('id', 'desc');

        if ($category != 0) {
            $productIds = Productmaster::where('categoryid',$category)->pluck('id')->toArray();
            $query->whereIn('product_id', $productIds); 

            $inStockQuery->whereIn('product_id', $productIds);
            $soldOutQuery->whereIn('product_id', $productIds);
            $snoPendingQuery->whereIn('product_id', $productIds);    
        }
     
        if ($stock_product != 0) {
            $query->where('product_id', $stock_product);

            $inStockQuery->where('product_id', $stock_product);
            $soldOutQuery->where('product_id', $stock_product);
            $snoPendingQuery->where('product_id', $stock_product);
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {

            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $inStockQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $soldOutQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $snoPendingQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('sno', 'LIKE', "%{$search}%")
                    ->orWhereHas('productInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('hsncode', 'LIKE', "%{$search}%")
                            ->orWhereHas('categoryInfo', function ($subQuery) use ($search) {
                                $subQuery->where('name', 'LIKE', "%{$search}%"); // Replace 'category_name' with the actual column name
                            });
                    })

                      ->orWhereHas('soldInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('mobile_no', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('dealerInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('mobile_no', 'LIKE', "%{$search}%");
                    })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }
        
        $totalStock = StockSr::count();
        $inStock = $inStockQuery->where('status',17)->count();
        $soldOut = $soldOutQuery->where('status',18)->count();
        $snoPending= $snoPendingQuery->whereNull('sno')->count();

        $stockList = $query->paginate(10)->appends($request->query());

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
        $nonMenuCategory = StatusCategory::whereIn('id', [13])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $clientList = User::all();

        $products = Productmaster::all();

        $categorys = Productcategory::all();

        if($category != 0){
            $productFilter = Productmaster::where('categoryid',$category)->get();
        }
        else{
            $productFilter = Productmaster::all();
        }

        $dealers = User::whereIn('role_id',[5,6])->get();

        $orders = OrderSr::select('id','order_id')->get();

        return view('content.srinfo.stock', compact('menuID','dealers','totalStock','inStock','soldOut','snoPending','stockList','statusList','products','clientList','orders','categorys','productFilter'));

    }

    public function stockCreation(Request $request){

        $request->validate([
            'sno' => 'required|string',
            'product_id' => 'required|integer',
            'dealer' => 'required|integer',
        ]);
    
        $user = Auth::user();
        try {
            // Start the transaction
            DB::beginTransaction();

            if ($request->sno == "no") {
                // Get the highest existing number from sno values
                $lastSno = StockSr::where('sno', 'LIKE', 'no-%')
                            ->orderByRaw("CAST(SUBSTRING_INDEX(sno, '-', -1) AS UNSIGNED) DESC")
                            ->value('sno');
            
                // Extract last number and increment
                $lastNumber = $lastSno ? (int) explode('-', $lastSno)[1] : 0;
                $newNumber = $lastNumber + 1;
            
                // Generate new sno
                $sno = $request->sno . '-' . $newNumber;
            } else {
                $sno = $request->sno;
            }
            

            if($request->product_id == 0){
                return response()->json(['success' => false, 'message' => 'Please Add the Product First!'], 400);
            }
            else{
                $existSno = StockSr::where('sno', $sno)->first();
                if ($existSno) {
                    return response()->json(['success' => false, 'message' => 'The Serial No is already exists!'], 400);
                }

                $stock = StockSr::create([
                    'product_id' => $request->product_id,
                    'sno' => $sno,
                    'status' => 17,
                    'dealer_id' => $request->dealer,
                    'created_by' => $user->id,
                ]);
            }

        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Stock Added successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }

    public function stockBulkAdd(Request $request, $menuID){

        $products = Productmaster::all();

        $dealers = User::whereIn('role_id',[5,6])->get();

        return view('content.srinfo.stockBulkAdd', compact('menuID','dealers','products'));

    }

    public function stockBulkCreation(Request $request){

        $user = Auth::user();
        try {

        foreach ($request->product_id as $key => $productID) {
            
            $serialNumbers = explode(',', $request->sno[$key] ?? '');
        
            foreach ($serialNumbers as $sno) {
                
                if ($request->sno == "no") {
                    // Get the highest existing number from sno values
                    $lastSno = StockSr::where('sno', 'LIKE', 'no-%')
                                ->orderByRaw("CAST(SUBSTRING_INDEX(sno, '-', -1) AS UNSIGNED) DESC")
                                ->value('sno');
                
                    // Extract last number and increment
                    $lastNumber = $lastSno ? (int) explode('-', $lastSno)[1] : 0;
                    $newNumber = $lastNumber + 1;
                
                    // Generate new sno
                    $sno = $request->sno . '-' . $newNumber;
                } 
                
                if($productID == 0){
                    return response()->json(['success' => false, 'message' => 'Please Add the Product First!'], 400);
                }
                else{
                    $existSno = StockSr::where('sno', $sno)->first();
                    if ($existSno) {
                        return response()->json(['success' => false, 'message' => 'The Serial No is already exists!'], 400);
                    }
    
                    $stock = StockSr::create([
                        'product_id' => $productID,
                        'sno' => $sno,
                        'status' => 17,
                        'dealer_id' => $request->dealer_id[$key],
                        'created_by' => $user->id,
                    ]);
                }
    
            }
        }

        DB::commit();
        
        return response()->json(['success' => true, 'message' => 'Stock Added successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }


    }

    public function stockSnoUpdation(Request $request){
        $request->validate([
            'sno' => 'required|string',
            'id' => 'required|integer',
            'dealer' => 'required|integer',
        ]);
    
        $id = $request->id;
        $user = Auth::user();
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $stock = StockSr::find($id);
            
            if($stock){
                if ($request->sno == "no") {
                    // Get the highest existing number from sno values
                    $lastSno = StockSr::where('sno', 'LIKE', 'no-%')
                                ->orderByRaw("CAST(SUBSTRING_INDEX(sno, '-', -1) AS UNSIGNED) DESC")
                                ->value('sno');
                
                    // Extract last number and increment
                    $lastNumber = $lastSno ? (int) explode('-', $lastSno)[1] : 0;
                    $newNumber = $lastNumber + 1;
                
                    // Generate new sno
                    $sno = $request->sno . '-' . $newNumber;
                } else {
                    $sno = $request->sno;
                }
                
                $existSno = StockSr::where('sno', $sno)->where('id', '!=', $id)->first();
            
                    if ($existSno) {
                        return response()->json(['success' => false, 'message' => 'The Serial No is already exists!'], 400);
                    }

                $stock->sno = $sno;
                $stock->dealer_id = $request->dealer;
                $stock->updated_by = $user->id;
                $stock->save();
                
                OrderSr::where('id',$stock->order_id)->where('product',$stock->product_id)
                        ->update(['s_no'=> $request->sno]);        
                        
            }    

        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Stock Updated Successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }

    public function stockStatusUpdation(Request $request){

        $request->validate([
            'status' => 'required|numeric',
            'stock_id' => 'required|integer',
        ]);
    
        $id = $request->stock_id;
        $user = Auth::user();
        $status = $request->status;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $stock = StockSr::find($id);
            
                if ($stock) {
                    if($status == 17){
                        $stock->sold_to = 0;
                        $stock->sold_at = NULL;
                    }
                    else{
                        $stock->sold_to = 1;
                        $stock->sold_at = Carbon::now();
                    }
                    $stock->status = $status;
                    $stock->updated_by = $user->id;
                    $stock->save();
                }
                    
                
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


    }

    public function pdfEstimate(Request $request, $id)
{
    try {
        

            $estimate = EstimationSr::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($estimate->total_amt);
        
            if (substr($estimate->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->estimatePdf($estimate,$grandTotalInWords);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($estimate->clientInfo->name);

            $dateType = "d-F-Y";

            $date = $this->dateFormat($estimate->created_at,$dateType);

            return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf'); // Stream the generated PDF to the browser
    
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



    private function dateFormat($date,$dateType){

        if ($dateType == "d-F-Y") {
            $dateFormat = Carbon::parse($date)->format('d-F-Y');
        } elseif ($dateType == "d F Y") {
            $dateFormat = Carbon::parse($date)->format('d F Y');
        } elseif ($dateType == "Y-m-d") {
            $dateFormat = Carbon::parse($date)->format('Y-m-d');
        } elseif ($dateType == "Y/m/d") {
            $dateFormat = Carbon::parse($date)->format('Y/m/d');
        } elseif ($dateType == "d/m/Y") {
            $dateFormat = Carbon::parse($date)->format('d/m/Y');
        } elseif ($dateType == "d-m-Y") {
            $dateFormat = Carbon::parse($date)->format('d-m-Y');
        } elseif ($dateType == "Y M d") {
            $dateFormat = Carbon::parse($date)->format('Y M d');
        } elseif ($dateType == "Y F d") {
            $dateFormat = Carbon::parse($date)->format('Y F d');
        } elseif ($dateType == "d M Y") {
            $dateFormat = Carbon::parse($date)->format('d M Y');
        } elseif ($dateType == "d.m.Y") {
            $dateFormat = Carbon::parse($date)->format('d.m.Y');
        } elseif ($dateType == "Y.m.d") {
            $dateFormat = Carbon::parse($date)->format('Y.m.d');
        } elseif ($dateType == "m/d/Y") {
            $dateFormat = Carbon::parse($date)->format('m/d/Y');
        } elseif ($dateType == "m-d-Y") {
            $dateFormat = Carbon::parse($date)->format('m-d-Y');
        } elseif ($dateType == "m F Y") {
            $dateFormat = Carbon::parse($date)->format('m F Y');
        } elseif ($dateType == "m M Y") {
            $dateFormat = Carbon::parse($date)->format('m M Y');
        } elseif ($dateType == "d/m/y") {
            $dateFormat = Carbon::parse($date)->format('d/m/y');
        } elseif ($dateType == "d-m-y") {
            $dateFormat = Carbon::parse($date)->format('d-m-y');
        } elseif ($dateType == "d.m.y") {
            $dateFormat = Carbon::parse($date)->format('d.m.y');
        } elseif ($dateType == "y/m/d") {
            $dateFormat = Carbon::parse($date)->format('y/m/d');
        } elseif ($dateType == "y-m-d") {
            $dateFormat = Carbon::parse($date)->format('y-m-d');
        } else {
            // Default format if none of the cases match
            $dateFormat = Carbon::parse($date)->format('Y-m-d');
        }

        return $dateFormat;
    }
    private function cleaneName($name){

        $cleanedName = preg_replace('/[^a-zA-Z0-9_]/', '_', $name);

        $cleanedName = preg_replace('/_+/', '_', $cleanedName);

        $cleanedName = trim($cleanedName, '_');

        return $cleanedName;

    }

    private function estimatePdf($estimate, $grandTotalInWords)
{
    $headerPath = public_path('assets/img/icons/brands/SR_PDF_HEADER.png');
    $footerPath = public_path('assets/img/icons/brands/SR_PDF_FOOTER.png');
    $watermarkPath = public_path('assets/img/icons/brands/watermark.png');

    $theme = $this->theme;

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Estimate PDF</title>
        <style>
            @page {
                margin-top: 20px;
                margin-right: 20px;
                margin-left: 20px;
                margin-bottom: 40px;
            }
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                position: relative;
                min-height: 100vh;
                padding-bottom: 150px;
            }
            .watermark {
                position: fixed;
                top: 55%;
                left: 40%;
                width: 50%;
                opacity: 0.1;
                transform: translate(-50%, -50%);
                z-index: -1;
            }
            .header {
                text-align: center;
                margin-bottom: 5px;
            }
            .header img {
                max-width: 100%;
                height: auto;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th {
                background-color: ' . $theme->primaryColor . ';
                color: white;
                padding: 12px;
                text-align: left;
                font-weight: bold;
                border: 1px solid ' . $theme->hoverColor . ';
            }
            td {
                padding: 10px;
                border: 1px solid ' . $theme->hoverColor . ';
            }
            tfoot td {
                font-weight: bold;
                color: ' . $theme->primaryColor . ';
                
            }
            .footer {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                text-align: center;
                background: white;
            }
            .footer img {
                max-width: 100%;
                height: auto;
                display: block;
            }
            .net-value {
                text-align: center;
                font-size: 16px;
                font-weight: bold;
                margin-top: 10px;
            }
            .net-value span {
                color: black;
            }
        </style>
    </head>
    <body>
    <div class="watermark">
        <img src="' . $watermarkPath . '" alt="Watermark">
    </div>
        <div class="header">
            <img src="' . $headerPath . '" alt="Header Image">
        </div>

        <!-- Title -->
        <h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;">Estimation</h3>

        <!-- Table -->
        <table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd; margin-top: 5px;">
            <tr>
                <!-- Left Column (Client Details) -->
                <td style="vertical-align: top; width: 50%; padding: 10px; border-right: 2px solid #ddd;">
                    <p style="margin: 0;font-family: DejaVu Sans; font-size: 13px;"><strong>Name:</strong> ' . strtoupper($estimate->clientInfo->billing_name) . '</p>
                    <p style="margin: 0;font-family: DejaVu Sans; font-size: 13px;"><strong>Mobile:</strong> ' . $estimate->clientInfo->billing_mobile . '</p>';
    if (!empty($estimate->clientInfo->billing_address)) {
        $html .= '<p style="margin: 0;font-family: DejaVu Sans; font-size: 13px;"><strong>Address:</strong> ' . $estimate->clientInfo->billing_address . '</p>';
    }
    $html .= '
                </td>

                <!-- Right Column (Estimation Details) -->
                <td style="vertical-align: top; width: 50%; text-align: center;">
                    <p style="margin: 0;font-family: DejaVu Sans; font-size: 13px;"><strong>Estimation No:</strong> ' . $estimate->estimation_no . '</p><br>
                    <p style="margin: 0;font-family: DejaVu Sans; font-size: 13px;"><strong>Estimation Date:</strong> ' . Carbon::parse($estimate->date)->format('d-m-Y') . '</p>
                </td>
            </tr>
        </table>

        <table style="margin-top: 6px;">
            <thead>
                <tr>
                    <th style="font-family: DejaVu Sans; font-size: 13px;">#</th>
                    <th style="width: 30%; font-family: DejaVu Sans; font-size: 13px;">Item Description</th>
                    <th style="width: 18%; font-family: DejaVu Sans; font-size: 13px;">HSN/SAC</th>
                    <th style="width: 7%; font-family: DejaVu Sans; font-size: 13px;">GST%</th>
                    <th style="width: 7%; font-family: DejaVu Sans; font-size: 13px;">Qty</th>
                    <th style="width: 15%; font-family: DejaVu Sans; font-size: 13px;">Rate</th>
                    <th style="width: 18%; font-family: DejaVu Sans; font-size: 13px;">Amount</th>
                </tr>
            </thead>
            <tbody>';
    foreach ($estimate->estimateItemInfo as $item) {
        $html .= '<tr>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . $item->s_no . '</td>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . $item->product . '</td>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . $item->hsn . '</td>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . $item->tax . '</td>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . $item->qty . '</td>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . NumberFormatter::formatIndian($item->rate) . '</td>
                    <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold;">' . NumberFormatter::formatIndian($item->total_amt) . '</td>
                </tr>';
    }
    $html .= '</tbody>
            <tfoot>
                <tr>
                    <td colspan="7" class="net-value" style="padding: 0;font-family: DejaVu Sans; font-size:13px;">
                        <p>Net Quotation Value: <span>' . NumberFormatter::formatIndian($estimate->total_amt) . '</span></p>
                        <p>Amount in Words: <span>' . $grandTotalInWords . '</span></p>
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Footer: Fixed at the bottom of every page -->
        <div class="footer">
            <img src="' . $footerPath . '" alt="Footer Image">
        </div>

        <!-- Page Number -->
        <script type="text/php">
            if (isset($pdf)) {
                $pdf->page_script(\'if (isset($pdf)) {
                    $font = $fontMetrics->get_font("Arial, sans-serif", "normal");
                    $pdf->text(520, 820, "Page " . $PAGE_NUM . " of " . $PAGE_COUNT, $font, 10);
                }\');
            }
        </script>
    </body>
    </html>';
    
    return $html;
}




public function pdfSales(Request $request, $id)
{
    try {
        
            $settings = $this->settings;

            $invoice = BillingSr::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);
        
            if (substr($invoice->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->salesPdf($invoice,$grandTotalInWords);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($invoice->clientInfo->billing_name);

            $dateType = $settings->dateFormate;

            $date = $this->dateFormat($invoice->created_at,$dateType);

            return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf'); // Stream the generated PDF to the browser
    
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function pdfSalesDirect(Request $request, $id)
{
    try {
        
            $settings = $this->settings;

            $invoice = BillingSr::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);
        
            if (substr($invoice->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->salesSendPdf($invoice,$grandTotalInWords);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($invoice->clientInfo->billing_name);

            $dateType = $settings->dateFormate;

            $date = $this->dateFormat($invoice->created_at,$dateType);

            return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf'); // Stream the generated PDF to the browser
    
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



public function pdfSalesDownload($id)
{
    try {
        // Retrieve the invoice or throw an exception if not found
        $invoice = BillingSr::findOrFail($id);

        // Convert the total amount to words using the Indian number format
        $indianNumberTransformer = new IndianNumberTransformer();
        $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);

        // Remove trailing "zero" if the total amount ends in '0'
        if (substr($invoice->total_amt, -1) == '0') {
            $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
        }

        // Capitalize the words for better readability
        $grandTotalInWords = ucwords($grandTotalInWords);

        // Generate the HTML for the PDF
        $html = $this->salesPdf($invoice, $grandTotalInWords);

        // Load the HTML into Dompdf
        $pdf = App::make('dompdf.wrapper');
        $pdf->loadHTML($html);

        // Clean the client's name for the file name
        $cleanedName = $this->cleaneName($invoice->clientInfo->billing_name);

        // Format the invoice creation date
        $dateType = "d-F-Y";
        $formattedDate = $this->dateFormat($invoice->created_at, $dateType);

        // Return the generated PDF as a downloadable file
        $fileName = sprintf('SR-%s-%s.pdf', $cleanedName, $formattedDate);
        return $pdf->stream($fileName);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // Handle case where the invoice is not found
        return response()->json(['error' => 'Invoice not found'], 404);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}

public function pdfEstimateDownload($id)
{
    
    try {
        

        $estimate = EstimationSr::findOrFail($id);
    
        $indianNumberTransformer = new IndianNumberTransformer();
    
        $grandTotalInWords = $indianNumberTransformer->toWords($estimate->total_amt);
    
        if (substr($estimate->total_amt, -1) == '0') {
            $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
        }
    
        $grandTotalInWords = ucwords($grandTotalInWords);
    
        
            $html = $this->estimatePdf($estimate,$grandTotalInWords);
    
        

        $pdf = App::make('dompdf.wrapper');
        $pdf->loadHTML($html);
    
        $cleanedName = $this->cleaneName($estimate->clientInfo->name);

        $dateType = "d-F-Y";

        $date = $this->dateFormat($estimate->created_at,$dateType);

        $fileName = sprintf('SR-%s-%s.pdf', $cleanedName, $date);

        return $pdf->stream($fileName);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        // Handle case where the invoice is not found
        return response()->json(['error' => 'Estimation not found'], 404);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}

public function sendBill(Request $request){

    $request->validate([
        'mobile' => 'required|numeric',
        'invoice_id' => 'required|integer',
    ]);

    $id = $request->invoice_id;
    $mobile = $request->mobile;
    $settings = $this->settings;
    $user = Auth::user();
    try {
        // Start the transaction
        DB::beginTransaction();

            $sale = BillingSr::find($id);
        
        
        if($settings->live == 1){
        
                $templateName = "sr_link_inv";
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,$mobile);
    
                if ($whatsAppResponse['status'] === 'error') {
                    throw new \Exception($whatsAppResponse['message']);
                }
        }
        
        
    DB::commit();
    
        return response()->json(['success' => true, 'message' => 'Invoice sent successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

}

public function sendBillPDF(Request $request,$id)
{
    try {
        
            $settings = $this->settings;

            $invoice = BillingSr::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);
        
            if (substr($invoice->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->salesSendPdf($invoice,$grandTotalInWords);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($invoice->clientInfo->billing_name);

            $dateType = $settings->dateFormate;

            $date = $this->dateFormat($invoice->created_at,$dateType);

            return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf'); // Stream the generated PDF to the browser
    
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}




private function salesPdf($invoice, $grandTotalInWords)
{
    $headerPath = public_path('assets/img/icons/brands/SR_PDF_HEADER.png');
    $footerPath = public_path('assets/img/icons/brands/SR_PDF_FOOTER.png');
    $watermarkPath = public_path('assets/img/icons/brands/watermark.png');

    $theme = $this->theme;

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Sales PDF</title>
        <style>
            @page {
                margin-bottom: 100px;
            }
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                position: relative;
                min-height: 100vh;
                padding-bottom: 150px;
            }
            .watermark {
                position: fixed;
                top: 55%;
                left: 40%;
                width: 50%;
                opacity: 0.1;
                transform: translate(-50%, -50%);
                z-index: -1;
            }
            .header {
                text-align: center;
                margin-bottom: 20px;
            }
            .header img {
                max-width: 100%;
                height: auto;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th {
                background-color: ' . $theme->primaryColor . ';
                color: white;
                padding: 12px;
                text-align: left;
                font-weight: bold;
                border: 1px solid ' . $theme->hoverColor . ';
            }
            td {
                padding: 10px;
                border: 1px solid ' . $theme->hoverColor . ';
            }
            tfoot td {
                font-weight: bold;
                color: ' . $theme->primaryColor . ';
                
            }
            .footer {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                text-align: center;
                background: white;
            }
            .footer img {
                max-width: 100%;
                height: auto;
                display: block;
            }
            .net-value {
                text-align: center;
                font-size: 16px;
                font-weight: bold;
                margin-top: 10px;
            }
            .net-value span {
                color: black;
            }
        </style>

    </head>
    <body>
    <div class="watermark">
        <img src="' . $watermarkPath . '" alt="Watermark">
    </div>
        <div class="header">
            <img src="' . $headerPath . '" alt="Header Image">
        </div>
<!-- Title -->
<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;">Invoice - '.$invoice->statusInfo->name.'</h3>';
if($invoice->status == 14){
$html.= '<h3 style="text-align: center; color: ' . $theme->hoverColor . '; margin: 5px 0; font-family: DejaVu Sans;">Balance - ₹'.$invoice->balance_amt.'</h3>';

}
$html.='
<!-- Table -->
<table style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
    <tr>
        <!-- Left Column (Client Details) -->
        <td style="vertical-align: top; width: 50%; padding: 10px; border-right: 2px solid #ddd;">
            <p style="margin: 0;">
                <strong>Name:</strong> ' . $invoice->clientInfo->billing_name . '</p>
            <p style="margin: 0;"><strong>Mobile:</strong> ' . $invoice->clientInfo->billing_mobile . '</p>';

if (!empty($invoice->clientInfo->billing_address)) {
    $html .= '<p style="margin: 0;"><strong>Address:</strong> ' . $invoice->clientInfo->billing_address . '</p>';
}

// Condition to check if type is 1 and GST number is available
if ($invoice->type == 1 && !empty($invoice->clientInfo->gst_no)) {
    $html .= '<p style="margin: 0;"><strong>GST:</strong> ' . $invoice->clientInfo->gst_no . '</p>';
}

$html .= '</td>

        <!-- Right Column (Estimation Details) -->
        <td style="vertical-align: top; width: 50%;  text-align: center;">
            <p style="margin: 0;">
                <strong>Invoice No:</strong> ' . $invoice->invoice_no . '</p><br>
            <p style="margin: 0;"><strong>Invoice Date:</strong> ' . Carbon::parse($invoice->created_at)->format('d-m-Y') . '
            </p>
        </td>
    </tr>
</table>

        <table>
           <thead>
    <tr>
        <th>#</th>
        <th style="width: 30%;">Item Description</th>
        <th style="width: 18%;">HSN/SAC</th>';
        if($invoice->type == 3){
            $html .= '<th style="width: 7%;">IGST %</th>';
        }
        else{
            $html .= '<th style="width: 7%;">GST %</th>';
        }
        $html .= '<th style="width: 7%;">Qty</th>
        <th style="width: 15%;">Rate</th>
        <th style="width: 18%;">Amount</th>
    </tr>
</thead>

            <tbody>';
            foreach ($invoice->billingItemInfo as $item) {
                $html .= '<tr>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">' . $item->s_no . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">
                                ' . $item->product . '<br>
                                <ul>';
                foreach (explode(',', $item->sno) as $sno) {
                    if(!Str::startsWith($sno, 'no-') && !Str::startsWith($sno, 'nill')){
                        $html .= '<li>' . $sno . '</li>';
                    }  
                }
                $html .= '</ul></td>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">' . $item->hsn . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">' . $item->tax . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">' . $item->qty . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">' . NumberFormatter::formatIndian($item->rate) . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold;">' . NumberFormatter::formatIndian($item->total_amt) . '</td>
                        </tr>';
            }
    $html .= '</tbody>
            <tfoot>
               <tr>
    <td colspan="7">
        <div class="amount-summary" style="text-align: center;">
            <table style="width: 100%; border-collapse: collapse; border: none; margin: 0; padding: 0;">
                <tr>
                    <td style="text-align: center; border: none; padding:0;font-family: DejaVu Sans; font-size:13px;">
                        <strong style="color: red;">Total Amount:</strong> 
                        <span style="color: black;">' . NumberFormatter::formatIndian($invoice->net_amt) . '</span>
                    </td>
                    <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:13px;">
                        <strong style="color: red;">Total Taxable:</strong> 
                        <span style="color: black;">' . NumberFormatter::formatIndian($invoice->toatal_tax) . '</span>
                    </td>';
                    if($invoice->type != 3){ 
                        $html .= '<td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:13px;">
                        <strong style="color: red;">CGST:</strong> 
                        <span style="color: black;">' . NumberFormatter::formatIndian($invoice->cgst_amt) . '</span>
                    </td>
                    <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:13px;">
                        <strong style="color: red;">SGST:</strong> 
                        <span style="color: black;">' . NumberFormatter::formatIndian($invoice->sgst_amt) . '</span>
                    </td>';
                    }
                    $html .= '<td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:13px;">
                        <strong style="color: red;">Round Off:</strong> 
                        <span style="color: black;">' . NumberFormatter::formatIndian($invoice->round_off) . '</span>
                    </td>
                </tr>
            </table>
        </div>
    </td>
</tr>



                <tr>
                    <td colspan="7" class="net-value" style="padding: 0;font-family: DejaVu Sans; font-size:13px;">';
                        if($invoice->discount != 0){
                           $html .= '<p>Discount: <span>' . NumberFormatter::formatIndian($invoice->discount) . '</span></p>';

                        }
                       $html .= '<p>Total Bill Amount: <span>' . NumberFormatter::formatIndian($invoice->total_amt) . '</span></p>
                        <p>Amount in Words: <span>' . $grandTotalInWords . '</span></p>
                    </td>
                </tr>
            </tfoot>
        </table>';
        if($invoice->status != 21 && $invoice->status != 13 && $invoice->status != 14){
           $html.= '<div class="footer">
            <img src="' . $footerPath . '" alt="Footer Image">
                </div>';
        
        }
        
$html.='<script type="text/php">
            if (isset($pdf)) {
                $pdf->page_script(\'if (isset($pdf)) {
                    $font = $fontMetrics->get_font("Arial, sans-serif", "normal");
                    $pdf->text(520, 820, "Page " . $PAGE_NUM . " of " . $PAGE_COUNT, $font, 10);
                }\');
            }
        </script>

    </body>
    </html>';
    return $html;
}

private function salesSendPdf($invoice, $grandTotalInWords)
{
    $headerPath = public_path('assets/img/icons/brands/SR_PDF_HEADER.png');
    $footerPath = public_path('assets/img/icons/brands/SR_PDF_FOOTER.png');
    $watermarkPath = public_path('assets/img/icons/brands/watermark.png');

    $theme = $this->theme;

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Sales PDF</title>
        <style>
            @page {
                margin-top: 20px;
                margin-right: 20px;
                margin-left: 20px;
                margin-bottom: 30px;
            }
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                position: relative;
                min-height: 100vh;
                padding-bottom: 150px;
            }
            .watermark {
                position: fixed;
                top: 50%;
                left: 40%;
                width: 50%;
                opacity: 0.1;
                transform: translate(-50%, -50%);
                z-index: -1;
            }
            .header {
                text-align: center;
                margin-bottom: 10px;
            }
            .header img {
                max-width: 100%;
                height: auto;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th {
                background-color: ' . $theme->primaryColor . ';
                color: white;
                text-align: left;
                font-weight: bold;
                border: 1px solid ' . $theme->hoverColor . ';
            }
            td {
                border: 1px solid ' . $theme->hoverColor . ';
            }
            tfoot td {
                font-weight: bold;
                color: ' . $theme->primaryColor . ';
                
            }
            .footer {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                margin-top: 10px;
                text-align: center;
                background: white;
            }
            .footer img {
                max-width: 100%;
                height: auto;
                display: block;
            }
            .net-value {
                text-align: center;
                font-size: 16px;
                font-weight: bold;
                margin-top: 10px;
            }
            .net-value span {
                color: black;
            }
        </style>

    </head>
    <body>
    <div class="watermark">
        <img src="' . $watermarkPath . '" alt="Watermark">
    </div>
        <div class="header">
            <img src="' . $headerPath . '" alt="Header Image">
        </div>
<!-- Title -->
<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> SALES INVOICE</h3>';

$html.='
<!-- Table -->
<table style="width: 100%; border-collapse: collapse; border: 1px solid #000; margin-top: 1px;">
    <tr margin-top: 1px;>
    <td style="width: 60%; border-right: 1px solid rgb(105, 105, 105); vertical-align: top; padding: 6px; margin-top: 1px;">
        <table style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans; border:none; margin-top: 1px;">
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 90px; border:none;">Name</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. strtoupper($invoice->clientInfo->billing_name) .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Mobile</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $invoice->clientInfo->billing_mobile .'</td>
            </tr>';
         if (!empty($invoice->clientInfo->billing_address)) { 
            $html .= '<tr>
                <td style="font-size: 13px; font-weight: bold; vertical-align: top; border:none;">Address</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong>'. $invoice->clientInfo->billing_address .'</td>
            </tr>';
            } 
            if ($invoice->type != 2 && !empty($invoice->clientInfo->gst_no)) { 
           $html .=' <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">GST</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong>'. $invoice->clientInfo->gst_no .'</td>
            </tr>';
             } 
        $html .='</table>
    </td>

    <td style="width: 40%; vertical-align: top; padding: 6px; margin-top: 1px;">
        <table style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans; margin-top: 1px;">
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 100px; border:none;">Invoice No</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $invoice->invoice_no .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Invoice Date</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '.Carbon::parse($invoice->created_at)->format('d-m-Y').'</td>
            </tr>
        </table>
    </td>
</tr>

</table>


        <table style="margin-top: 12px;">
           <thead>
    <tr>
    <th style="font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">#</th>
    <th style="width: 44%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Item Description</th>
    <th style="width: 12%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">HSN/SAC</th>';
    
    if ($invoice->type == 3) {
        $html .= '<th style="width: 8%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">IGST%</th>';
    } else {
        $html .= '<th style="width: 8%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">GST%</th>';
    }

    $html .= '<th style="width: 6%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Qty</th>
    <th style="width: 13%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Rate</th>
    <th style="width: 13%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Amount</th>
</tr>

</thead>
            <tbody>';
            foreach ($invoice->billingItemInfo as $item) {
                $html .= '<tr>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: left; vertical-align: middle; padding: 6px;">' . $item->s_no . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: left; vertical-align: middle; padding: 6px;">
                                ' . $item->product . '<br>';
                                
                            $validSnos = array_filter(
                                explode(',', $item->sno),
                                fn($sno) => !Str::startsWith(Str::lower($sno), 'no-') && !Str::startsWith(Str::lower($sno), 'nill')
                            );

                            if (!empty($validSnos)) {
                                $html .= '<ul>';
                                foreach ($validSnos as $sno) {
                                    $html .= '<li>' . trim($sno) . '</li>';
                                }
                                $html .= '</ul>';
                            }


                $html .= '</ul></td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: center; vertical-align: middle; padding: 6px;">' . ($item->hsn =="nill" ? ' ' : $item->hsn ). '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: center; vertical-align: middle; padding: 6px;">' . ($item->tax == 0 ? '' : $item->tax) . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: right; vertical-align: middle; padding: 6px;">' . ($item->qty == 0 ? '' : $item->qty) . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: right; vertical-align: middle; padding: 6px;">' . ($item->total_amt == 0 ? '' : NumberFormatter::formatIndian($item->rate)) . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: right; vertical-align: middle; padding: 6px;">' . ($item->total_amt == 0 ? '' : NumberFormatter::formatIndian($item->total_amt)) . '</td>
                        </tr>';
            }
    $html .= '</tbody>
            <tfoot>
               <tr>
    <td colspan="7">
        <div class="amount-summary" style="text-align: center;">
            <table style="width: 100%; border-collapse: collapse; border: none; margin: 0; padding: 0;  line-height: 2;">
                <tr>
                    <td style="text-align: center; border: none; padding:0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">Total Amount:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->net_amt) . '</span>
                    </td>
                    <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">Total Taxable:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->toatal_tax) . '</span>
                    </td>';
                    if($invoice->type != 3){
                       $html .= ' <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">CGST:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->cgst_amt) . '</span>
                    </td>
                    <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">SGST:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->sgst_amt) . '</span>
                    </td>';
                    }
                    
                   $html .= ' <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">Round Off:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->round_off) . '</span>
                    </td>
                </tr>
            </table>
        </div>
    </td>
</tr>



                <tr>
                    <td colspan="7" class="net-value" style="padding: 0;font-family: DejaVu Sans; font-size:13px;">';
                        if($invoice->discount != 0){
                           $html .= '<p>Discount: <span>' . NumberFormatter::formatIndian($invoice->discount) . '</span></p>';

                        }
                       $html .= '<p>Total Bill Amount: <span>' . NumberFormatter::formatIndian($invoice->total_amt) . '</span></p>
                        <p>Amount in Words: <span>' . $grandTotalInWords . '</span></p>
                    </td>
                </tr>
            </tfoot>
        </table>';
    
           $html.= '<div class="footer">
            <img src="' . $footerPath . '" alt="Footer Image">
                </div>';
        
        
$html.='<script type="text/php">
            if (isset($pdf)) {
                $pdf->page_script(\'if (isset($pdf)) {
                    $font = $fontMetrics->get_font("Arial, sans-serif", "normal");
                    $pdf->text(520, 820, "Page " . $PAGE_NUM . " of " . $PAGE_COUNT, $font, 10);
                }\');
            }
        </script>

    </body>
    </html>';
    return $html;
}


public function whatsAppMessage($id,$templateName,$mobile)
{
    try {
        $url = 'https://authkey.io/restapi/requestjson.php';
        $wabaNumber = '919385992862';  // WhatsApp Business Account number
        $apiKey = '0e6adb73cdc8063c';      // API Key

       $data = $this->whatsAppData($id,$templateName,$mobile);

        $jsonData = json_encode($data);

        // Initialize cURL session
        $ch = curl_init($url);

        // Set cURL options
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . $apiKey, // add space after 'Basic'
            'Content-Type: application/json'
        ]);

$apiResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);


        if ($apiResponse === false) {
            throw new \Exception('Request failed: ' . curl_error($ch));
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'status' => 'success',
                'message' => 'Message sent successfully.',
                'response' => json_decode($apiResponse, true)
            ];
        } else {
            throw new \Exception('Failed to send message. API Response: ' . $apiResponse);
        }
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    } finally {
        if (isset($ch)) {
            curl_close($ch);
        }
    }
}
public function whatsAppData($id,$templateName,$mobile){
 // Prepare the JSON data
$commonTempName = "app_temp_com";

 if($templateName == "app_job_add"){

    $job = JobListSr::find($id);

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }

    $content = "Your service Reference No: *[" . $job->job_id . "]* has been received.   😊Thank you for choosing *SR InfoSolutions* for your service needs!.🌐 Visit us: www.srinfosolutions.com";

    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8501",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => $content,
                ],
    ];
    
 }
 elseif($templateName == "app_job_comp"){
    $job = JobListSr::find($id);

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }
    $content = "Your service Reference No: *[" . $job->job_id . "]* is ready for delivery. *Amount Due: ".$job->total_amount."*   😊Thank you for choosing *SR InfoSolutions* for your service needs!.🌐 Visit us: www.srinfosolutions.com";
    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8501",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => $content,
                ],
    ];

 }
 elseif($templateName == "app_job_deliver"){
    $job = JobListSr::find($id);

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }

    $content = "Your service Reference No: *[" . $job->job_id . "]* has been successfully delivered.   😊Thank you for choosing *SR InfoSolutions* for your service needs!.🌐 Visit us: www.srinfosolutions.com";
    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8501",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => $content,
                ],
    ];
 }
 elseif($templateName == "return"){
    $job = JobListSr::find($id);

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }

    $content = "We regret to inform you that your service Reference No: *[" . $job->job_id . "]* for your laptop/desktop cannot be completed due to unforeseen issues or conditions. Action Required: *Please arrange to collect your laptop/desktop as soon as possible.*";

    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8501",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => $content,
                ],
    ];
 }
 elseif($templateName == "agreement"){
    $job = JobListSr::find($id);

    $client = User::find($job->user_id);

    $namePart = substr($client->name, 0, 3);         
                $mobilePart = substr($client->mobile_no, 0, 5);  

                $rawPassword = "srinfo@123";    
                $client->password = Hash::make($rawPassword);
                $client->save();

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }

    $fullUrl = URL::temporarySignedRoute(
    'magic.login',
    now()->addHours(6),
    ['mobile_no' => $mobile]
);

// Extract only the path and query string
   $link = parse_url($fullUrl, PHP_URL_PATH) . '?' . parse_url($fullUrl, PHP_URL_QUERY);

    $content = "UserName: *".$mobile. "* | Password: *".$rawPassword."*";

    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "9441",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => "https://demoapp.srinfosolutions.com/".$link,
                ],     
    ];
 }
 elseif($templateName == "review3"){
    $job = JobListSr::find($id);
    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }
    
    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8635",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name
                ],
    ];
 }

 elseif ($templateName == "sr_link_inv") {
    $billing = BillingSr::find($id);

    if($mobile == 0){
        $mobile = $billing->clientInfo->mobile_no;
        $url = env('BILL_URL').$id;
    }
    else{
        $url = env('SEND_BILL_URL').$id;
    }

    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8642",
        "type" => "text",
        "bodyValues" => [
                    "1" => $billing->clientInfo->name,
                    "2" => "Invoice",
                    "3" => $billing->invoice_no,
                    "4" => $url,
                ],
    ];

    
}

elseif ($templateName == "sr_link_est") {
    $estimate = EstimationSr::find($id);

    $url = env('EST_URL').$id;

    if($mobile == 0){
        $mobile = $estimate->clientInfo->mobile_no;
    }

    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8726",
        "type" => "text",
        "bodyValues" => [
                    "1" => $estimate->clientInfo->name,
                    "2" => "Estimation",
                    "3" => $estimate->estimation_no,
                    "4" => $url,
                ],
    ];

    

    
}
elseif($templateName == "warning"){
    $job = JobListSr::find($id);

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }

    $content = "Reminder: Unclaimed Device - Ref No: *[" . $job->job_id . "]* Despite prior notice, your laptop/desktop is still uncollected. Please collect it within 7 days to avoid it being marked unclaimed and sent for scrapping as per policy. Urgent action required.";
    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8501",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => $content,
                ],
    ];
 }

 
return $data;

}

public function fetchProductStock(Request $request)
{
    $stocks = StockSr::where('status',17)->get();
    $products = Productmaster::all();

    return response()->json([
        'stocks' => $stocks,
        'products' => $products,
    ]);
}

public function getProductDetails(Request $request)
    {
        $productName = $request->query('name'); // Get product name from query string

        if (!$productName) {
            return response()->json(['success' => false, 'message' => 'Product name is required'], 400);
        }

        // Find the product by name
        $product = Productmaster::where('name', $productName)->first();

        $snos = StockSr::where('product_id',$product->id)->where('status',17)->get();

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        return response()->json([
            'success' => true,
            'product' => $product,
            'snos' => $snos,
        ]);
    }

}
