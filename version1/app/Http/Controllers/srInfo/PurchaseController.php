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

    public function purchaseReturn(Request $request){

        $menuID = $request->id;
        $dealer = $request->input('order_dealer', 0);  
        $inovice = $request->input('purchase_invoice', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $paidAmountQuery = PurchaseReturn::query();
        $purchaseAmountQuery = PurchaseReturn::query();
        $pendingQuery = PurchaseReturn::query();

        $query = PurchaseReturn::with(['statusInfo', 'dealerInfo:id,name','updatedByInfo:id,name','createdByInfo:id,name',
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

        
        $statusList = $this->status($menuID,[0]);

        $clientList = User::all();

        $dealers = User::whereIn('role_id',[5,6])->where('is_active',1)->get();

        $products = Productmaster::all();

        $invoiceNo = PurchaseReturn::select('invoice_no')->whereNotNull('invoice_no')->get();


        $purchaseDue = PurchaseReturn::where('status', 21)->get(['id', 'supplier_id', 'total_amt', 'invoice_no']);

        return view('content.srinfo.purchase-return', compact('purchaseDue','purchaseList','dealers','statusList','productList','products','invoiceNo','clientList','pending','purchaseAmount','paidAmount','dueAmount','menuID'));


    }
}
