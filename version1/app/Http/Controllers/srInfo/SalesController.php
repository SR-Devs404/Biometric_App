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
use App\Models\SalesOpen;
use App\Models\SalesOpenItem;
use App\Models\StockSr;
use Illuminate\Support\Facades\URL;

use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\NumberFormat;

class SalesController extends Controller
{

    public function status($menuID,$category){

    $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

    $nonMenuCategory = StatusCategory::whereIn('id', $category)->pluck('id')->toArray();

    $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? $nonMenuCategory : []);

    $statusList = Status::whereIn('category', $statusCategoryIds)->get();

    return $statusList;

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
                    'status' => 44,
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
                    $whatsAppResponse = $this->whatsAppMessage($id,$templateName,0,1,1,1);
        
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

    public function salesNoteUpdation(Request $request){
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
    
                $invoice = BillingSr::find($id);
            
                if ($invoice) {
                    $invoice->note = $note;
                    $invoice->updated_by = $user->id;
                    $invoice->save();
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

    public function sendBill(Request $request){

    $request->validate([
        'mobile' => 'required|numeric',
        'invoice_id' => 'required|integer',
    ]);

    $pdfType = $request->input('pdf_type', 0);
    $includeSeal = $request->input('include_seal', 0);  
    $includeStatus = $request->input('include_status', 0);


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
                $whatsAppResponse = $this->whatsAppMessage($id,$templateName,$mobile,$pdfType,$includeSeal,$includeStatus);
    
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


    public function pdfSales(Request $request, $id,$includeSeal,$includeStatus,$includeDownload)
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
        
            
                $html = $this->salesPdf($invoice,$grandTotalInWords,$includeSeal,$includeStatus);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($invoice->clientInfo->billing_name);

            $dateType = $settings->dateFormate;

            $date = $this->dateFormat($invoice->created_at,$dateType);

            if($includeDownload == 1){
                return $pdf->download('SR-'. $cleanedName . '-' . $date.  '.pdf');
            }
            else{
                return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf');
            }

             // Stream the generated PDF to the browser
    
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function pdfSalesDownload($id,$includeSeal,$includeStatus)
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
        $html = $this->salesPdf($invoice, $grandTotalInWords, $includeSeal, $includeStatus);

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

private function salesPdf($invoice, $grandTotalInWords, $includeSeal, $includeStatus)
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
        </div>';
if($includeStatus == 1){
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> SALES INVOICE - '. $invoice->statusInfo->name .'</h3>';

}
else{
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> SALES INVOICE</h3>';

}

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
                        <p>Amount in Words: <span>' . $grandTotalInWords . '</span></p>';

                        if(!empty($invoice->note)){
                          $html .='<p>Note: <span>' . $invoice->note. '</span></p>';
                        }

                    $html .='</td>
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



public function whatsAppMessage($id,$templateName,$mobile,$pdfType,$includeSeal,$includeStatus)
{
    try {
        $url = 'https://authkey.io/restapi/requestjson.php';
        $wabaNumber = '919385992862';  // WhatsApp Business Account number
        $apiKey = '0e6adb73cdc8063c';      // API Key

       $data = $this->whatsAppData($id,$templateName,$mobile,$pdfType,$includeSeal,$includeStatus);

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
public function whatsAppData($id,$templateName,$mobile,$pdfType,$includeSeal,$includeStatus){
 // Prepare the JSON data
$commonTempName = "app_temp_com";

 
 if ($templateName == "sr_link_inv") {
    $billing = BillingSr::find($id);

    if($mobile == 0){
        $mobile = $billing->clientInfo->mobile_no;
    }

    $url = env('BILL_URL').$id.'/'.$pdfType.'/'.$includeSeal.'/'.$includeStatus;
    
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


 
return $data;

}

public function salesOpen(Request $request){

        $menuID = $request->id;
        $settings = $this->settings;
        $user = Auth::user();
        $client = $request->input('invoice_client', 0);   
        $invoiceNo = $request->input('open_invoice', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $totalAmountQuery = SalesOpen::query();
        $waitingAmountQuery = SalesOpen::query();
        $paidAmountQuery = SalesOpen::query();
        $partialAmountQuery = SalesOpen::query();

        $query = SalesOpen::with(['statusInfo','updatedByInfo:id,name','createdByInfo:id,name','clientInfo:id,name,mobile_no','billItemInfo'])->orderBy('id', 'desc');

        if ($client != 0) {
            $query->where('client_id', $client); 

            $totalAmountQuery->where('client_id', $client);
            $waitingAmountQuery->where('client_id', $client);
            $paidAmountQuery->where('client_id', $client);
            $partialAmountQuery->where('client_id', $client);

            
        }
     
        

        if ($invoiceNo != 0) {
            $query->where('invoice_no', $invoiceNo);

            $totalAmountQuery->where('client_id', $client);
            $waitingAmountQuery->where('client_id', $client);
            $paidAmountQuery->where('client_id', $client);
            $partialAmountQuery->where('client_id', $client);

        }
    
    
        if ($statusId != 0) {
            $query->where('status', $statusId);

            $totalAmountQuery->where('status', $statusId);
            $waitingAmountQuery->where('status', $statusId);
            $paidAmountQuery->where('status', $statusId);
            $partialAmountQuery->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {
            // Split the date range into start and end date
            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                // Filter the query based on the date range
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

                $totalAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $waitingAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $paidAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
                $partialAmountQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);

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
        

        $totalAmount = $totalAmountQuery->whereNot('status',45)->sum('total_amount');
        $waitingAmount = $waitingAmountQuery->where('status', 45)->sum('total_amount');
        $paidAmount = $paidAmountQuery->where('status',47)->sum('total_amount');
        $partialAmount = $partialAmountQuery->where('status',48)->sum('paid_amount');
        $dueAmount = $totalAmount - ($paidAmount + $partialAmount);

        $totalAmount =  NumberFormatter::formatIndian($totalAmount);
        $waitingAmount =  NumberFormatter::formatIndian($waitingAmount);
        $paidAmount =  NumberFormatter::formatIndian($paidAmount);
        $dueAmount =  NumberFormatter::formatIndian($dueAmount);
        
        $invoiceList = $query->paginate(10)->appends($request->query());

        
        $statusList = $this->status($menuID,[0]);

        $clientIDs = SalesOpen::distinct()->pluck('client_id')->toArray();

        // $clientList = User::whereIn('id',$clientIDs)->orderBy('id', 'desc')->get();
        $clientList = User::orderBy('id', 'desc')->get();

        $products = SalesOpenItem::distinct()->pluck('product');

        if ($client != 0) {
            $invoiceNo = SalesOpen::select('invoice_no')->whereNotNull('invoice_no')->where('client_id',$client)->get();

        }
        else{
            $invoiceNo = SalesOpen::select('invoice_no')->whereNotNull('invoice_no')->get();
        }  
        
        $startDate = now()->month >= 4 
                ? now()->startOfYear()->addMonths(3) // April 1 of the current year
                : now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year

            $endDate = $startDate->copy()->addYear()->subDay(); // March 31 of the next year

            $billCount = SalesOpen::whereBetween('created_at', [$startDate, $endDate])->count();

            $saleInvoiceNo = $settings->sales_open_prefix. $settings->sales_open_suffix . "/" . ($settings->sales_open_count + $billCount);



        return view('content.srinfo.sales-open', compact('saleInvoiceNo','totalAmount','waitingAmount','paidAmount','dueAmount','invoiceList','statusList','products','invoiceNo','clientList','menuID'));

}

public function salesOpenCreation(Request $request){

    $request->validate([ 
            'client_id' => 'required|integer',
            'product' => 'nullable|array',
            'qty' => 'nullable|array',
            'tax' => 'nullable|array',
            'rate' => 'nullable|array',
            'amount' => 'nullable|array',
            'total_amount' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();
            $user = Auth::user();
            $settings = $this->settings;
            $clientId = $request->client_id;
            // Handle client creation
            
            
            if($clientId == 0){
                return response()->json(['success' => false, 'message' => 'Please Add the Client first!'], 400);
            }
            
            $salesOpen = SalesOpen::create([
                        'invoice_no' => $request->invoice_no,
                        'invoice_date' => $request->invoice_date,
                        'client_id' => $clientId,
                        'created_by' => $user->id,
                        'total_amount' => $request->total_amount, 
                        'status' => 45,
            ]);

    
            // Create orders if products are provided
            if ($request->has('product') && is_array($request->product)) {

                foreach ($request->product as $index => $productName) {
                    if (!empty($productName)) {
                        // Handle product creation if product_id is 0 or missing
                        
            
                       $salesOpenItem = SalesOpenItem::create([
                        'invoice_id' => $salesOpen->id,
                        'product' => $productName,
                        'description' => $request->description[$index] ?? '',
                        'qty' => $request->qty[$index] ?? 0,
                        'rate' => $request->rate[$index] ?? 0,
                        'total_amount' => $request->amount[$index] ?? 0,
                        'created_by' => $user->id,
                       ]);

                
                }
            }
        }
            
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sales Open created successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
}

public function salesOpenUpdate(Request $request){

    $request->validate([
            'id' => 'required|integer',
            'invoice_no' => 'nullable ',
            'invoice_date' => 'nullable',
            'qty' => 'nullable|array',
            'rate' => 'nullable|array',
            'purchase_amount' => 'nullable|array',
            'total_amount' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();
            $user = Auth::user();
            $settings = $this->settings;
            $id = $request->id;
            
            
            $salesOpen = SalesOpen::find($id);
            
            if($salesOpen){
                $salesOpen->invoice_date = $request->invoice_date;
                $salesOpen->total_amount = $request->total_amount;
                $salesOpen->updated_by = $user->id;
                $salesOpen->save();

                $salesOpenItemIDs = $request->billItem_id;
                $existingItemIds = $salesOpen->billItemInfo()->pluck('id')->toArray();
    
            // Identify and force delete the services that are no longer needed
            $deleteIDs = array_diff($existingItemIds, $salesOpenItemIDs);

            if (!empty($deleteIDs)) {
                $salesOpen->billItemInfo()->whereIn('id', $deleteIDs)->forceDelete();
            }


                if ($request->has('billItem_id') && is_array($request->billItem_id)) {

                    foreach ($request->billItem_id as $index => $billID) {
                        if ($billID != 0) {

                            

                            $salesOpenItem = SalesOpenItem::find($billID);

                            if($salesOpenItem){
                                $salesOpenItem->product = $request->product[$index] ?? '';
                                $salesOpenItem->description = $request->description[$index] ?? '';
                                $salesOpenItem->qty = $request->qty[$index] ?? 0;
                                $salesOpenItem->rate = $request->rate[$index] ?? 0;
                                $salesOpenItem->total_amount = $request->purchase_amount[$index] ?? 0;
                                $salesOpenItem->save();
                            }
                            
                    }
                    else{ 
                            

                    $salesOpenItem = SalesOpenItem::create([
                        'invoice_id' => $salesOpen->id,
                        'product' => $request->product[$index] ?? '',
                        'description' => $request->description[$index] ?? '',
                        'qty' => $request->qty[$index] ?? 0,
                        'rate' => $request->rate[$index] ?? 0,
                        'total_amount' => $request->purchase_amount[$index] ?? 0,
                        'created_by' => $user->id,
                       ]);


                    }
                }
            }
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sales Open updated successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
}

public function salesOpenSatausUpdate(Request $request){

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
    
                $salesOpen = SalesOpen::find($id);

                
                if ($salesOpen) {
                    $salesOpen->status = $status;
                    $salesOpen->updated_by = $user->id;
                    if($status == 47 || $status == 48){
                        $salesOpen->paid_amount += $request->paid_amount;
                        $salesOpen->paid_date = Carbon::now();
                    }                             
                    $salesOpen->save();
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

    public function purchaseOrderNoteUpdation(Request $request){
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
    
                $purchase = PurchaseOrder::find($id);
            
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


    public function pdfPurchaseOrder(Request $request, $id,$includeSeal,$includeStatus,$includeDownload)
{
    try {
        
            $settings = $this->settings;

            $invoice = PurchaseOrder::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);
        
            if (substr($invoice->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->purchaseOrderPdf($invoice,$grandTotalInWords,$includeSeal,$includeStatus);
        
            

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($invoice->dealerInfo->billing_name);

            $dateType = $settings->dateFormate;

            $date = $this->dateFormat($invoice->created_at,$dateType);

            if($includeDownload == 1){
                return $pdf->download('SR-'. $cleanedName . '-' . $date.  '.pdf');
            }
            else{
                return $pdf->stream('SR-'. $cleanedName . '-' . $date.  '.pdf');
            }

             // Stream the generated PDF to the browser
    
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function pdfPurchaseOrderDownload($id,$includeSeal,$includeStatus)
{
    try {
        // Retrieve the invoice or throw an exception if not found
        $invoice = PurchaseOrder::findOrFail($id);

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
        $html = $this->purchaseOrderPdf($invoice, $grandTotalInWords, $includeSeal, $includeStatus);

        // Load the HTML into Dompdf
        $pdf = App::make('dompdf.wrapper');
        $pdf->loadHTML($html);

        // Clean the client's name for the file name
        $cleanedName = $this->cleaneName($invoice->dealerInfo->billing_name);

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

private function purchaseOrderPdf($invoice, $grandTotalInWords, $includeSeal, $includeStatus)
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

    $sno = 1;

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
        </div>';
if($includeStatus == 1){
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> PURCHASE ORDER - '. $invoice->statusInfo->name .'</h3>';

}
else{
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> PURCHASE ORDER </h3>';

}

$html.='
<!-- Table -->
<table style="width: 100%; border-collapse: collapse; border: 1px solid #000; margin-top: 1px;">
    <tr margin-top: 1px;>
    <td style="width: 60%; border-right: 1px solid rgb(105, 105, 105); vertical-align: top; padding: 6px; margin-top: 1px;">
        <table style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans; border:none; margin-top: 1px;">
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 90px; border:none;">Name</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. strtoupper($invoice->dealerInfo->billing_name) .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Mobile</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $invoice->dealerInfo->billing_mobile .'</td>
            </tr>';
         if (!empty($invoice->dealerInfo->billing_address)) { 
            $html .= '<tr>
                <td style="font-size: 13px; font-weight: bold; vertical-align: top; border:none;">Address</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong>'. $invoice->dealerInfo->billing_address .'</td>
            </tr>';
            } 
            if ($invoice->type != 2 && !empty($invoice->dealerInfo->gst_no)) { 
           $html .=' <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">GST</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong>'. $invoice->dealerInfo->gst_no .'</td>
            </tr>';
             } 
        $html .='</table>
    </td>

    <td style="width: 40%; vertical-align: top; padding: 6px; margin-top: 1px;">
        <table style="width: 100%; border-collapse: collapse; font-family: DejaVu Sans; margin-top: 1px;">
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 100px; border:none;">Order No</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $invoice->invoice_no .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Order Date</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '.Carbon::parse($invoice->created_at)->format('d-m-Y').'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Ref No</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '.$invoice->ref_no.'</td>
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
    
        $html .= '<th style="width: 8%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">GST%</th>';
    

    $html .= '<th style="width: 6%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Qty</th>
    <th style="width: 13%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Rate</th>
    <th style="width: 13%; font-family: DejaVu Sans; font-size: 13px; font-weight: bold; text-align: center; vertical-align: middle; padding: 5px;">Amount</th>
</tr>

</thead>
            <tbody>';
            foreach ($invoice->purchaseItemInfo as $item) {
                $html .= '<tr>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: left; vertical-align: middle; padding: 6px;">' . $sno++ . '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: left; vertical-align: middle; padding: 6px;">
                                ' . $item->productInfo->name . ' ';
                $html .= '</td>
                            <td style="font-family: DejaVu Sans; font-size: 12px; font-weight: bold; text-align: center; vertical-align: middle; padding: 6px;">' . ($item->productInfo->hsncode =="nill" ? ' ' : $item->productInfo->hsncode ). '</td>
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
            
                       $html .= ' <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">CGST:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->cgst_amt) . '</span>
                    </td>
                    <td style="text-align: center; border: none; padding: 0;font-family: DejaVu Sans; font-size:12px; vertical-align: middle;">
                        <strong style="color: red; vertical-align: middle;">SGST:</strong> 
                        <span style="color: black; vertical-align: middle;">' . NumberFormatter::formatIndian($invoice->sgst_amt) . '</span>
                    </td>';
                    
                    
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
                       
                       $html .= '<p>Total Bill Amount: <span>' . NumberFormatter::formatIndian($invoice->total_amt) . '</span></p>
                        <p>Amount in Words: <span>' . $grandTotalInWords . '</span></p>';

                        if(!empty($invoice->note)){
                          $html .='<p>Note: <span>' . $invoice->note. '</span></p>';
                        }

                    $html .='</td>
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

}
