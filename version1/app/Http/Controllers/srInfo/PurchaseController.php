<?php

namespace App\Http\Controllers\srInfo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StatusCategory;
use App\Models\CommonData;
use App\Models\Status;
use App\Models\User;
use App\Models\Productcategory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use NumberToWords\NumberToWords;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\App;
use App\Helpers\IndianNumberTransformer;
use App\Helpers\NumberFormatter;
use App\Models\Productmaster;
use App\Models\PurchaseItemSr;
use App\Models\PurchaseSr;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\StockSr;
use App\Models\OrderSr;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Support\Facades\URL;

use Illuminate\Support\Str;


class PurchaseController extends Controller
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
        $returnQuery = PurchaseReturn::query();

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
            $returnQuery->where('supplier_id', $dealer);
            
        }
     
        if ($inovice != 0) {
            $query->where('invoice_no', $inovice);
            $returnQuery->where('invoice_no', $dealer);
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
                $returnQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');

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
        $return = $returnQuery->where('status',38)->sum('total_amt');
        $dueAmount = $purchaseAmount - $paidAmount - $return;


        $paidAmount = NumberFormatter::formatIndian($paidAmount);

        $purchaseAmount = NumberFormatter::formatIndian($purchaseAmount);

        $dueAmount = NumberFormatter::formatIndian($dueAmount);

        $purchaseList = $query->paginate(10)->appends($request->query());

        
        $statusList = $this->status($menuID,[7, 10,4]);

        $clientList = User::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::all();

        $invoiceNo = PurchaseSr::select('invoice_no')->whereNotNull('invoice_no')->get();

        $productList = OrderSr::with('productInfo:id,name')->where('dealer',$dealer)->get();

        $purchaseDue = PurchaseSr::whereIn('status',[21,14])->get(['id', 'supplier_id', 'total_amt', 'invoice_no','paid_amount','status']);

        $purchaseReturn = PurchaseReturn::where('status',38)->get(['id', 'supplier_id', 'total_amt', 'invoice_no','paid_amount','status']); 

        return view('content.srinfo.purchase', compact('purchaseDue','purchaseList','dealers','statusList','productList','products','invoiceNo','clientList','pending','purchaseAmount','paidAmount','dueAmount','menuID','purchaseReturn'));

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

                            $categoryIds = [50, 51];

                        if (in_array($productData->categoryid, $categoryIds)) {
                            $qty = 1;
                            $purchaseCost = $request->purchase_amount[$index] ?? 0;
                        } else {
                            $qty = $request->qty[$index] ?? 0;
                            $purchaseCost = $request->product_rate[$index] ?? 0;
                        }


                            if($productData){
                                $productData->hsncode = $request->hsn_code[$index] ?? '';
                                $productData->rate = $purchaseCost;
                                $productData->updated_by = $user->id;
                                $productData->status = 1;
                                $productData->save();
                            }
                        }
            
                       $purchaseItem = PurchaseItemSr::create([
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

                       
                       

                       $orderCount = OrderSr::where('purchase_id',$purchase->id)->count();

                       if($orderCount == 0){

                        for ($i = 0; $i < $qty; $i++) {

                            StockSr::create([
                                'purchase_item_id' => $purchaseItem->id,
                                'product_id' => $productID,
                                'dealer_id' => $suplierId,
                                'created_by' => $user->id,
                                'status' => 17,
                                'purchase_cost' => $productData->rate,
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

                StockSr::whereIn('purchase_item_id',$deleteIDs)->delete();
            }


                if ($request->has('purchaseItem_id') && is_array($request->purchaseItem_id)) {

                    foreach ($request->purchaseItem_id as $index => $purchaseID) {
                        if ($purchaseID != 0) {

                            $productID = $request->product_id[$index];

                            $productData = Productmaster::find($productID);

                            
                        $categoryIds = [50, 51];

                        if (in_array($productData->categoryid, $categoryIds)) {
                            $qty = 1;
                            $purchaseCost = $request->purchase_amount[$index] ?? 0;
                        } else {
                            $qty = $request->qty[$index] ?? 0;
                            $purchaseCost = $request->product_rate[$index] ?? 0;
                        }
                                if($productData){
                                    $productData->hsncode = $request->hsn_code[$index] ?? '';
                                    if($request->product_rate[$index] != 0 || !empty($request->product_rate[$index])){
                                        $productData->rate = $purchaseCost;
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

                                    StockSr::where('purchase_item_id', $purchaseID)
                                        ->update(['purchase_cost' => $productData->rate]);
                            }
                            
                    }
                    else{ 
                            $productID = $request->product_id[$index];

                            $productData = Productmaster::find($productID);

                            $categoryIds = [50, 51];

                        if (in_array($productData->categoryid, $categoryIds)) {
                            $qty = 1;
                            $purchaseCost = $request->purchase_amount[$index] ?? 0;
                        } else {
                            $qty = $request->qty[$index] ?? 0;
                            $purchaseCost = $request->product_rate[$index] ?? 0;
                        }

                                if($productData){
                                    $productData->hsncode = $request->hsn_code[$index] ?? '';
                                    if($request->product_rate[$index] != 0 || !empty($request->product_rate[$index])){
                                        $productData->rate = $purchaseCost;
                                        $productData->status = 1;
                                    }
                                    $productData->updated_by = $user->id;
                                    $productData->save();
                                }

                    $purchaseItem = PurchaseItemSr::create([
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

                       
                    //    $orderCount = OrderSr::where('purchase_id',$purchase->id)->count();

                    //    if($orderCount == 0){

                        for ($i = 0; $i < $qty; $i++) {

                            StockSr::create([
                                'purchase_item_id' => $purchaseItem->id,
                                'product_id' => $productID,
                                'dealer_id' => $purchase->supplier_id,
                                'created_by' => $user->id,
                                'status' => 17,
                                'purchase_cost' => $productData->rate,
                            ]);
                        // }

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

                $purchaseRetuns = PurchaseReturn::where('pr_id',$id)->get();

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

                foreach($purchaseRetuns as $purchaseRetrun){

                    $purchaseRetrun->paid_amount = $purchaseRetrun->total_amt;
                    $purchaseRetrun->status = 39;
                    $purchaseRetrun->paid_date = Carbon::now();
                    $purchaseRetrun->updated_by = $user->id;
                    $purchaseRetrun->save();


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

    public function purchaseReturn(Request $request){

        $menuID = $request->id;
        $dealer = $request->input('order_dealer', 0);  
        $inovice = $request->input('purchase_invoice', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $settings = $this->settings;

        $paidAmountQuery = PurchaseReturn::query();
        $purchaseAmountQuery = PurchaseReturn::query();
        $pendingQuery = PurchaseReturn::query();

        $query = PurchaseReturn::with(['statusInfo', 'dealerInfo:id,name,mobile_no,billing_name,billing_mobile,billing_address,gst_no','updatedByInfo:id,name','createdByInfo:id,name','prInfo:id,invoice_no',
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
        

        $paidAmount = $paidAmountQuery->whereNot('status',38)->sum('paid_amount');
        $purchaseAmount = $purchaseAmountQuery->sum('total_amt');
        $totalPurchaseAmount = NumberFormatter::formatIndian(PurchaseReturn::sum('total_amt'));
        $dueAmount = $purchaseAmount - $paidAmount;

        $paidAmount = NumberFormatter::formatIndian($paidAmount);

        $purchaseAmount = NumberFormatter::formatIndian($purchaseAmount);

        $dueAmount = NumberFormatter::formatIndian($dueAmount);

        $purchaseList = $query->paginate(10)->appends($request->query());

        
        $statusList = $this->status($menuID,[0]);

        $clientList = User::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::all();

        $invoiceNo = PurchaseReturn::select('invoice_no')->whereNotNull('invoice_no')->get();

        $purchaseInvoiceNos = PurchaseSr::select('id','invoice_no','supplier_id')->with('dealerInfo')->whereNotNull('invoice_no')->orderBy('id', 'desc')->get();

        $startDate = now()->month >= 4 
                ? now()->startOfYear()->addMonths(3) // April 1 of the current year
                : now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year

            $endDate = $startDate->copy()->addYear()->subDay(); // March 31 of the next year

            $billCount = PurchaseReturn::whereBetween('created_at', [$startDate, $endDate])->count();

            $returnInvoiceNo = $settings->purchase_return_prefix. $settings->purchase_return_suffix . "/" . ($settings->purchase_return_count + $billCount);


        $purchaseDue = PurchaseReturn::where('status', 21)->get(['id', 'supplier_id', 'total_amt', 'invoice_no']);

        return view('content.srinfo.purchase-return', compact('returnInvoiceNo','purchaseInvoiceNos','purchaseDue','purchaseList','dealers','statusList','products','invoiceNo','clientList','totalPurchaseAmount','purchaseAmount','paidAmount','dueAmount','menuID'));


    }

    public function purchaseReturnCreation(Request $request){
    
        $request->validate([
            'dealer' => 'required|string|max:300',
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
            
            $purchaseCount = PurchaseReturn::withTrashed()->count();
            $purchaseID = $settings->purchase_prefix . "-" . ($purchaseCount + 1);
            $purchase = PurchaseReturn::create([
                        'pr_id' => $request->pr_id,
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
                        'round_off' => $request->round_off,
                        'status' => 38,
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

                        $purchaseItemID = PurchaseItemSr::where('product_id',$productID)->where('purchase_id',$request->pr_id)->first();
            
                       $purchaseItem = PurchaseReturnItem::create([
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
                        'purchase_item_id' => $purchaseItemID->id ?? 0,
                       ]);


                            if (!empty($purchaseItemID)) {

                                StockSr::where('purchase_item_id',$purchaseItemID->id)->delete();
                            }
                
                }
            }
        }
            
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Purchase Return created successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function purchaserReturnUpdation(Request $request){
    
        $request->validate([
            'id' => 'required|integer',
            'invoice_no' => 'nullable ',
            'invoice_date' => 'nullable',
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
            
            
            $purchase = PurchaseReturn::find($id);
            
            if($purchase){
                $purchase->invoice_date = $request->invoice_date;
                $purchase->net_amt = $request->net_amount;
                $purchase->toatal_tax = $request->tax_amount;
                $purchase->total_amt = $request->total_amount;
                $purchase->sgst_amt = $request->total_sgst;
                $purchase->cgst_amt = $request->total_cgst;
                $purchase->round_off = $request->round_off;
                $purchase->updated_by = $user->id;
                $purchase->courier_amount = $request->courier;
                $purchase->courier_gst = $request->courier_gst;
                $purchase->save();

                $purchaseItemIDs = $request->purchaseItem_id;
                $existingItemIds = $purchase->purchaseItemInfo()->pluck('id')->toArray();
    
            // Identify and force delete the services that are no longer needed
            $deleteIDs = array_diff($existingItemIds, $purchaseItemIDs);

            if (!empty($deleteIDs)) {

                $delete = $purchase->purchaseItemInfo()
                            ->whereIn('id', $deleteIDs)
                            ->pluck('purchase_item_id')
                            ->toArray();

                // Soft delete purchase items (make sure this model also uses SoftDeletes)
                $purchase->purchaseItemInfo()
                        ->whereIn('id', $deleteIDs)
                        ->forceDelete();

                // Restore the related StockSr records
                StockSr::withTrashed()
                    ->whereIn('purchase_item_id', $delete)
                    ->restore();            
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

                            $purchaseItem = PurchaseReturnItem::find($purchaseID);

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

                    $purchaseItemID = PurchaseItemSr::where('product_id',$productID)->where('purchase_id',$purchase->pr_id)->first();

                    $purchaseItem = PurchaseReturnItem::create([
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
                        'purchase_item_id' => $purchaseItemID->id ?? 0,
                       ]);

                       
                    if (!empty($purchaseItemID)) {

                                StockSr::whereIn('purchase_item_id',$purchaseItemID->id)->delete();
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

    public function purchaseReturnSatausUpdate(Request $request){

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
    
                $purchase = PurchaseReturn::find($id);

                $totalPaidAmount = $purchase->paid_amount + $request->paid_amount;

                if($totalPaidAmount > $purchase->total_amt){

                return response()->json(['success' => false, 'message' => 'Paid Amount is greater than Total Amount '], 400);

                }
            
                if ($purchase) {
                    $purchase->status = $status;
                    $purchase->updated_by = $user->id;
                    $purchase->paid_date = Carbon::now();
                    $purchase->paid_amount += $request->paid_amount;               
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

    public function purchaseReturnNoteUpdation(Request $request){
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
    
                $purchase = PurchaseReturn::find($id);
            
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


    public function pdfPurchase(Request $request, $id,$includeSeal,$includeStatus,$includeDownload)
{
    try {
        
            $settings = $this->settings;

            $invoice = PurchaseReturn::findOrFail($id);
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($invoice->total_amt);
        
            if (substr($invoice->total_amt, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            
                $html = $this->purchasePdf($invoice,$grandTotalInWords,$includeSeal,$includeStatus);
        
            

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

public function pdfPurchaseDownload($id,$includeSeal,$includeStatus)
{
    try {
        // Retrieve the invoice or throw an exception if not found
        $invoice = PurchaseReturn::findOrFail($id);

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
        $html = $this->purchasePdf($invoice, $grandTotalInWords, $includeSeal, $includeStatus);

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

private function purchasePdf($invoice, $grandTotalInWords, $includeSeal, $includeStatus)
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
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> PURCHASE RETURN - '. $invoice->statusInfo->name .'</h3>';

}
else{
$html .='<h3 style="text-align: center; color: ' . $theme->primaryColor . '; margin: 5px 0;"> PURCHASE RETURN </h3>';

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
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; width: 100px; border:none;">Return No</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '. $invoice->invoice_no .'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Return Date</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '.Carbon::parse($invoice->created_at)->format('d-m-Y').'</td>
            </tr>
            <tr>
                <td style="font-size: 13px; font-weight: bold; white-space: nowrap; vertical-align: top; border:none;">Invoice No</td>
                <td style="font-size: 13px; vertical-align: top; border:none;"><strong>: </strong> '.$invoice->prInfo->invoice_no.'</td>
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


public function purchaseOrder(Request $request){

        $menuID = $request->id;
        $dealer = $request->input('order_dealer', 0);  
        $inovice = $request->input('purchase_invoice', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $settings = $this->settings;

        $totalOrderQuery = PurchaseOrder::query();
        $wOrderQuery = PurchaseOrder::query();
        $aOrderQuery = PurchaseOrder::query();
        $rOrderQuery = PurchaseOrder::query();

        $query = PurchaseOrder::with(['statusInfo', 'dealerInfo:id,name,mobile_no,billing_name,billing_mobile,billing_address,gst_no','updatedByInfo:id,name','createdByInfo:id,name',
            'purchaseItemInfo'=> function($query) {
                $query->with(['productInfo:id,name']);
                },
            ]);

        if ($dealer != 0) {
            $query->where('supplier_id', $dealer); 

            $totalOrderQuery->where('supplier_id', $dealer);
            $wOrderQuery->where('supplier_id', $dealer);
            $aOrderQuery->where('supplier_id', $dealer);
            $rOrderQuery->where('supplier_id', $dealer);
            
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

                $totalOrderQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');
                $wOrderQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');
                $aOrderQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');
                $rOrderQuery->whereBetween('invoice_date', [$startDate, $endDate])->orderBy('invoice_date', 'asc');
            
            }
        }
        else{
            $query->orderBy('id', 'desc');
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('purchase_no', 'LIKE', "%{$search}%")
                      ->orWhere('invoice_no', 'LIKE', "%{$search}%")
                      ->orWhere('ref_no', 'LIKE', "%{$search}%")
                      ->orWhereHas('dealerInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }
        

        $totalOrder = $totalOrderQuery->count();
        $wOrder = $wOrderQuery->where('status',41)->count();
        $aOrder = $aOrderQuery->where('status',42)->count();
        $rOrder = $rOrderQuery->where('status',43)->count();

        $purchaseList = $query->paginate(10)->appends($request->query());

        
        $statusList = $this->status($menuID,[0]);


        $dealers = User::all();

        $products = Productmaster::all();

        $invoiceNo = PurchaseOrder::select('invoice_no')->whereNotNull('invoice_no')->get();

        
        $startDate = now()->month >= 4 
                ? now()->startOfYear()->addMonths(3) // April 1 of the current year
                : now()->subYear()->startOfYear()->addMonths(3); // April 1 of the previous year

            $endDate = $startDate->copy()->addYear()->subDay(); // March 31 of the next year

            $billCount = PurchaseOrder::whereBetween('created_at', [$startDate, $endDate])->count();

            $orderInvoiceNo = $settings->purchase_order_prefix. $settings->purchase_order_suffix . "/" . ($settings->purchase_order_count + $billCount);


        return view('content.srinfo.purchase-order', compact('totalOrder','rOrder','aOrder','wOrder','orderInvoiceNo', 'purchaseList','dealers','statusList','products','invoiceNo','menuID'));


    }

    public function purchaseOrderCreation(Request $request){
    
        $request->validate([
            'dealer' => 'required|string|max:300',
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
            
            $purchaseCount = PurchaseOrder::withTrashed()->count();
            $purchaseID = $settings->purchase_prefix . "-" . ($purchaseCount + 1);
            $purchase = PurchaseOrder::create([
                        'ref_no' => $request->ref_no,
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
                        'round_off' => $request->round_off,
                        'status' => 41,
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
            
                       $purchaseItem = PurchaseOrderItem::create([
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

                
                }
            }
        }
            
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Purchase Order created successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function purchaserOrderUpdation(Request $request){
    
        $request->validate([
            'id' => 'required|integer',
            'invoice_no' => 'nullable ',
            'invoice_date' => 'nullable',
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
            
            
            $purchase = PurchaseOrder::find($id);
            
            if($purchase){
                $purchase->ref_no = $request->ref_no;
                $purchase->invoice_date = $request->invoice_date;
                $purchase->net_amt = $request->net_amount;
                $purchase->toatal_tax = $request->tax_amount;
                $purchase->total_amt = $request->total_amount;
                $purchase->sgst_amt = $request->total_sgst;
                $purchase->cgst_amt = $request->total_cgst;
                $purchase->round_off = $request->round_off;
                $purchase->updated_by = $user->id;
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

                            $purchaseItem = PurchaseOrderItem::find($purchaseID);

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

                    $purchaseItem = PurchaseOrderItem::create([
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
                        'purchase_item_id' => $purchaseItemID->id ?? 0,
                       ]);

                    }
                }
            }
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order updated successfully!'], 200);
    
        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
    }

    public function purchaseOrderSatausUpdate(Request $request){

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
    
                $purchase = PurchaseOrder::find($id);

                
                if ($purchase) {
                    $purchase->status = $status;
                    $purchase->updated_by = $user->id;
                    if($status == 42){
                        $purchase->approved_date = Carbon::now();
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
 
 if ($templateName == "sr_link_inv") {
    if($pdfType == 3){
    $billing = PurchaseReturn::find($id);

    $type = "Purchase Return";
    }
    else{
    $billing = PurchaseOrder::find($id);

    $type = "Purchase Order";
    }

    if($mobile == 0){
        $mobile = $billing->dealerInfo->mobile_no;
    }

    $url = env('BILL_URL').$id.'/'.$pdfType.'/'.$includeSeal.'/'.$includeStatus;
    
    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8642",
        "type" => "text",
        "bodyValues" => [
                    "1" => $billing->dealerInfo->name,
                    "2" => "Purchase Return",
                    "3" => $billing->invoice_no,
                    "4" => $url,
                ],
    ];

    
}


 
return $data;

}



}
