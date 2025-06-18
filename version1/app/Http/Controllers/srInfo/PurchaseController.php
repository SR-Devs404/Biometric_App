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

                            if($productData){
                                $productData->hsncode = $request->hsn_code[$index] ?? '';
                                $productData->rate = $request->product_rate[$index] ?? 0;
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
                                'purchase_item_id' => $purchaseItem->id,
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

                StockSr::whereIn('purchase_item_id',$deleteIDs)->delete();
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

                       $categoryIds = [50, 51];

                        if (in_array($productData->categoryid, $categoryIds)) {
                            $qty = 1;
                        } else {
                            $qty = $request->qty[$index] ?? 0;
                        }

                    //    $orderCount = OrderSr::where('purchase_id',$purchase->id)->count();

                    //    if($orderCount == 0){

                        for ($i = 0; $i < $qty; $i++) {

                            StockSr::create([
                                'purchase_item_id' => $purchaseItem->id,
                                'product_id' => $productID,
                                'dealer_id' => $purchase->supplier_id,
                                'created_by' => $user->id,
                                'status' => 17,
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
                    $purchaseRetrun->note = $note;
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

        $query = PurchaseReturn::with(['statusInfo', 'dealerInfo:id,name','updatedByInfo:id,name','createdByInfo:id,name','prInfo:id,invoice_no',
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

        $purchaseInvoiceNos = PurchaseSr::select('id','invoice_no','supplier_id')->with('dealerInfo')->whereNotNull('invoice_no')->get();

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
                        'purchase_item_id' => $purchaseItemID->id,
                       ]);


                            if (!empty($purchaseItemID)) {

                                StockSr::whereIn('purchase_item_id',$purchaseItemID->id)->delete();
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
}
