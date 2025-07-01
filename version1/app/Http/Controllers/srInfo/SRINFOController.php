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
use App\Models\Hosting;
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
        return response()->json(['success' => true, 'message' => 'Job created successfully!'], 200);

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
                
                                $productData = Productmaster::find($order->product);

                            $stock = StockSr::create([
                                'product_id' => $order->product,
                                'order_id' => $order->id,
                                'dealer_id' => $order->dealer,
                                'sno' => $sno,
                                'status' => 17,
                                'purchase_cost' => $productData->rate,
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
        $pdfType = $request->input('pdf_type', 0);
    $includeSeal = $request->input('include_seal', 0);  
    $includeStatus = $request->input('include_status', 0);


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
                    'purchase_cost' => $request->purchase_cost,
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
                $stock->purchase_cost = $request->purchase_cost;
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

    public function pdfEstimate(Request $request, $id,$includeSeal,$includeStatus,$includeDownload)
{
    try {
        

            $estimate = EstimationSr::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($estimate->total_amt);
        
            if (substr($estimate->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->estimatePdf($estimate,$grandTotalInWords,$includeSeal,$includeStatus);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($estimate->clientInfo->name);

            $dateType = "d-F-Y";

            $date = $this->dateFormat($estimate->created_at,$dateType);

            if($includeDownload == 1){
                return $pdf->download('SR-'. $cleanedName . '-' . $date.  '.pdf');
            }
            else{
                return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf');
            }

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

    private function estimatePdf($estimate, $grandTotalInWords, $includeSeal, $includeStatus)
{
    $headerPath = public_path('assets/img/icons/brands/SR_PDF_HEADER.png');
    if($includeSeal == 1){
    $footerPath = public_path('assets/img/icons/brands/SR_PDF_FOOTER.png');
    }
    else{
    $footerPath = public_path('assets/img/icons/brands/SR_PDF_FOOTER_witout_seal.png');
    }
    $watermarkPath = public_path('assets/img/icons/brands/watermark.png');

    $theme = $this->theme;

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <title>Estimate PDF</title>
        <style>
            @page {
                margin-top: 30px;
                margin-right: 30px;
                margin-left: 30px;
                margin-bottom: 40px;
            }
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                position: relative;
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
    <div style="
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border: 1px solid ' . $theme->hoverColor . ';
    z-index: 100;
">
</div>
    <div class="watermark">
        <img src="' . $watermarkPath . '" alt="Watermark">
    </div>
        <div class="header">
            <img src="' . $headerPath . '" alt="Header Image">
        </div>';

if($includeStatus == 1){
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> ESTIMATION - '. $estimate->statusInfo->name .'</h3>';

}
else{
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> ESTIMATION</h3>';

}

       $html .= '<table style="width: 100%; border-collapse: collapse; border: 1px solid #000; margin-top: 1px;">
    <tr margin-top: 1px;>
    <td style="width: 60%; border-right: 1px solid rgb(105, 105, 105); vertical-align: top; padding: 6px; margin-top: 1px;">
        <table style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans; border:none; margin-top: 1px;">
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 90px; border:none;">Name</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. strtoupper($estimate->clientInfo->billing_name) .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Mobile</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $estimate->clientInfo->billing_mobile .'</td>
            </tr>';
         if (!empty($estimate->clientInfo->billing_address)) { 
            $html .= '<tr>
                <td style="font-size: 13px; font-weight: bold; vertical-align: top; border:none;">Address</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong>'. $estimate->clientInfo->billing_address .'</td>
            </tr>';
            } 
             
        $html .='</table>
    </td>

    <td style="width: 40%; vertical-align: top; padding: 6px; margin-top: 1px;">
        <table style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans; margin-top: 1px;">
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 100px; border:none;">Estimation No</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $estimate->estimation_no .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Estimation Date</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '.Carbon::parse($estimate->created_at)->format('d-m-Y').'</td>
            </tr>
        </table>
    </td>
</tr>

</table>


        <table style="margin-top: 6px; padding-bottom: 80px;">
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
            <tfoot style="margin-bottom: 80px;">
                <tr>
                    <td colspan="7" class="net-value" style="padding: 0;font-family: DejaVu Sans; font-size:13px;">
                        <p>Net Quotation Value: <span>' . NumberFormatter::formatIndian($estimate->total_amt) . '</span></p>
                        <p>Amount in Words: <span>' . $grandTotalInWords . '</span></p>';
                        if(!empty($estimate->note)){
                          $html .='<p>Note: <span>' . $estimate->note. '</span></p>';
                        }
                   $html .='</td>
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









public function pdfEstimateDownload($id,$includeSeal,$includeStatus)
{
    
    try {
        

        $estimate = EstimationSr::findOrFail($id);
    
        $indianNumberTransformer = new IndianNumberTransformer();
    
        $grandTotalInWords = $indianNumberTransformer->toWords($estimate->total_amt);
    
        if (substr($estimate->total_amt, -1) == '0') {
            $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
        }
    
        $grandTotalInWords = ucwords($grandTotalInWords);
    
        
            $html = $this->estimatePdf($estimate, $grandTotalInWords, $includeSeal, $includeStatus);
    
        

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
                    "2" => "https://app.srinfosolutions.com".$link,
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

    $url = env('BILL_URL').$id.'/2/1/0';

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

    public function pdf(Request $request){

        $invoiceID = $request->input('id', 0);  
        $pdfType = $request->input('pdf_type', 0);  
        $includeSeal = $request->input('include_seal', 0);  
        $includeStatus = $request->input('include_status', 0);
        $includeDownload = $request->input('download_pdf', 0);

        if ($pdfType == 1) {
        return redirect()->route('sales-pdf-sr', [
            'id' => $invoiceID,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
            'includeDownload' => $includeDownload,
        ]);
    }
     elseif ($pdfType == 2){
        return redirect()->route('estimate-pdf-sr', [
            'id' => $invoiceID,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
            'includeDownload' => $includeDownload,
        ]);
    }
    elseif ($pdfType == 3){
        return redirect()->route('purchase-return-pdf', [
            'id' => $invoiceID,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
            'includeDownload' => $includeDownload,
        ]);
    }
    elseif ($pdfType == 4){
        return redirect()->route('purchase-order-pdf', [
            'id' => $invoiceID,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
            'includeDownload' => $includeDownload,
        ]);
    }
    elseif ($pdfType == 5){
        return redirect()->route('sales-open-pdf', [
            'id' => $invoiceID,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
            'includeDownload' => $includeDownload,
        ]);
    }

    
}

public function downloadPdf($id,$pdfType,$includeSeal,$includeStatus){


        if ($pdfType == 1) {
        return redirect()->route('sales-pdf-download-sr', [
            'id' => $id,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
        ]);
    }
    elseif ($pdfType == 2) {
        return redirect()->route('estimate-pdf-download-sr', [
            'id' => $id,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
        ]);
    }
    elseif ($pdfType == 3) {
        return redirect()->route('pr-pdf-download', [
            'id' => $id,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
        ]);
    }
    elseif ($pdfType == 4) {
        return redirect()->route('po-pdf-download', [
            'id' => $id,
            'includeSeal' => $includeSeal,
            'includeStatus' => $includeStatus,
        ]);
    }

    
}

public function hosting(Request $request){
$menuID = $request->id;

    $client = $request->input('clientID', 0);  
    $statusId = $request->input('status_id', 0);  
    $filterDateRange = $request->input('filter_date_range'); 
    $search = $request->input('search');         

    $today = Carbon::today();

    // Get all hosting records that expire today
    $expiringHostings = Hosting::whereDate('exp_date', $today)->get();

    // Update each record's status to 2
    foreach ($expiringHostings as $hosting) {
        $hosting->status = 2;
        $hosting->save();
    }

    $totalQuery = Hosting::query();
    $activeQuery = Hosting::query();
    $inactiveQuery = Hosting::query();
    $expiringQuery = Hosting::query();

    $query = Hosting::with(['updatedByInfo:id,name','createdByInfo:id,name','clientInfo:id,name,mobile_no','statusInfo'])->orderBy('id', 'desc');

 
    if ($client != 0) {
        $query->where('client_id', $client);

    }

    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

    if (!empty($filterDateRange)) {
        // Split the date range into start and end date
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = Carbon::parse($dates[0])->toDateString();
            $endDate = Carbon::parse($dates[1])->toDateString();
    
            // Main query filtering
            $query->whereBetween('in_date', [$startDate, $endDate]);
    
        }
    } 
    
    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('description', 'LIKE', "%{$search}%")
            ->orWhere('note','LIKE',"%{$search}%")
                  ->orWhereHas('clientInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('clientInfo', function ($q) use ($search) {
                        $q->where('mobile_no', 'LIKE', "%{$search}%");  
                      })
                  ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");  
                });
        });
    }


    $hostingList = $query->paginate(10)->appends($request->query());

    $total = $totalQuery->count();

    $active = $activeQuery->where('status', 1)->count();

    $inactive = $inactiveQuery->where('status', 2)->count();

    $fromDate = Carbon::today();             
    $toDate = Carbon::today()->addDays(7);   

    $expiring = $expiringQuery->whereBetween('exp_date', [$fromDate, $toDate])->count();

    
    $statusList = $this->status($menuID,[9]);

    $clientIds = Hosting::distinct()->pluck('client_id')->toArray();

    $clients = User::whereIn('id', $clientIds)->where('type', 1)->get();

    $clientList = User::where('type', 1)->get();
    
    return view('content.srinfo.hosting', compact('clientList','total','active','inactive','expiring','statusList','clients','hostingList','menuID'));

}

public function hostingCreation(Request $request){

$request->validate([
        'client' => 'required|string',
        'client_id' => 'required|integer',
        'mobile' => 'required|string',
        'note' => 'required|string',
        'description' => 'required|string'
    ]);

try{
    
    $user = Auth::user();
    $hosting = Hosting::create([
                    'client_id' => $request->client_id,
                    'in_date' => $request->in_date,
                    'exp_date' => $request->expiry_date,
                    'note' => $request->note ?? '',
                    'description' => $request->description ?? '',
                    'status' => 1,
                    'created_by' => $user->id,
                ]);

                DB::commit();
        
        return response()->json(['success' => true, 'message' => 'Hosting Added successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }


}

public function hostingUpdation(Request $request){

$request->validate([
            'note' => 'required|string',
            'id' => 'required|integer',
        ]);
    
        $id = $request->id;
        $user = Auth::user();
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $hosting = Hosting::find($id);
            
                if ($hosting) {
                    $hosting->note = $request->note;
                    $hosting->description = $request->description;
                    $hosting->in_date = $request->in_date;
                    $hosting->exp_date = $request->expiry_date;
                    $hosting->updated_by = $user->id;
                    $hosting->save();
                }
                    
                
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Hosting Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


}

public function hostingStatusUpdation(Request $request){

        $request->validate([
            'status' => 'required|numeric',
            'hosting_id' => 'required|integer',
        ]);
    
        $id = $request->hosting_id;
        $user = Auth::user();
        $status = $request->status;
        try {
            // Start the transaction
            DB::beginTransaction();
    
                $hosting = Hosting::find($id);
            
                if ($hosting) {
                    $hosting->status = $status;
                    $hosting->updated_by = $user->id;
                    $hosting->save();
                }
                    
                
        DB::commit();
        
            return response()->json(['success' => true, 'message' => 'Status Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }


    }



}
