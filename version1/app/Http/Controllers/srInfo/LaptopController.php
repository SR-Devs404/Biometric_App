<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaptopDetails;
use App\Models\AccountDetails;
use App\Models\LaptopSr;
use App\Models\Status;
use App\Models\StatusCategory;
use App\Models\Productcategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Helpers\NumberFormatter;

class LaptopController extends Controller
{
    //
    public function laptopEntry(Request $request){


        $menuID = $request->id;
        $entryName = $request->input('entryName', 0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $netAmountQuery = LaptopSr::query();
        $dueAmountQuery = LaptopSr::query();
        $dueQuery = LaptopSr::query();
        $inOrderQuery = LaptopSr::query();
        $advanceAmountQuery = LaptopSr::query();

        $query = LaptopSr::with(['statusInfo','userInfo:id,name','updatedByInfo:id,name','categoryInfo'])->orderBy('id', 'desc');

        $productCategory = Productcategory::all();

        if ($entryName != 0) {
            $query->where('id', $entryName);
            $netAmountQuery->where('id', $entryName);
            $dueAmountQuery->where('id', $entryName);
            $advanceAmountQuery->where('id', $entryName);
    
        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {

            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                $query->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);

                $netAmountQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);
                $dueAmountQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);
                $advanceAmountQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);
    
            }
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhereHas('userInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('mobile_no', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('categoryInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                      
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $entryList = $query->paginate(10)->appends($request->query());

        $netAmount = $netAmountQuery->sum('net_amt');
        $dueAmount = $dueAmountQuery->where('status',21)->sum('net_amt');
        $advanceAmount = $advanceAmountQuery->where('status',21)->sum('Adv_amt');
        $dueAmount-= $advanceAmount;
        $due = $dueQuery->where('status',21)->count();
        $inOrder = $inOrderQuery->where('status',15)->count();


        $netAmount = NumberFormatter::formatIndian($netAmount);
        $dueAmount = NumberFormatter::formatIndian($dueAmount);


        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
        $nonMenuCategory = StatusCategory::whereIn('id', [11,7])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $laptops = LaptopDetails::all();
   


    return view('content.srinfo.laptopEntry', compact('netAmount','dueAmount','due','inOrder','entryList','productCategory','statusList','laptops','menuID'));

    
    
    }

    public function laptopEntryCreation(Request $request){
       
    
        $created_by = Auth::user()->id;
          try {
              // Start the transaction
              DB::beginTransaction();
              $date = Carbon::now()->format('d-m-Y'); 
      
              // Create new tenant entry in the tenants table
              $groupData = LaptopSr::create([
                  'name' => $request->entry_name,
                  'order_date' => $request->order_date,
                  'category' => $request->categoryid,
                  'Adv_amt' => $request->Adv_amt,
                  'Adv_date' => $request->order_date,
                  'status' =>$request->statuid,
                  'note' => $date . ':' . $request->note,
                  'created_by' => $created_by,            
                  
              ]);
      
              
              DB::commit();
      
              return response()->json(['success' => true, 'message' => 'Entry created successfully!'], 200);
      
          } catch (\Exception $e) {
              // Rollback the transaction on error
              if (DB::transactionLevel() > 0) {
                  DB::rollBack();
              }
      
              return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
          }
      
      
      }


      public function laptopEntryUpdation(Request $request){
    
        // dd($request);
     
        try {
             DB::beginTransaction();
     
             $id = $request->id;
             $date = Carbon::now()->format('d-m-Y'); 
             $Entry = LaptopSr::find($id);
             $updated_by = Auth::user()->id;
             $note_new =   $request->old_note . "\n" . $date .':'. $request->note;
         
             if ($Entry) {
                 $Entry->mft = $request->mft;
                 $Entry->recived_date = $request->recived_date;
                 $Entry->Adv_amt = $request->Adv_amt;
                 $Entry->Adv_date = $request->Adv_date;
                 $Entry->net_amt = $request->net_amt;
                 $Entry->final_pay = $request->final_pay;
                 $Entry->status = $request->statuid;
                 $Entry->note = $note_new;
                 $Entry->updated_by = $updated_by;
                 $Entry->save();
     
                 DB::commit();
         
                 return response()->json(['success' => true, 'message' => 'Entry Updated successfully!'], 200);
             } else {
                 return response()->json(['success' => false, 'message' => 'Status not found!'], 404);
             }
     
          } catch (\Exception $e) {
         //     // Rollback the transaction on error
              if (DB::transactionLevel() > 0) {
                  DB::rollBack();
              }
     
              return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
          }     
     
     }


      public function laptoplistAdd(Request $request){
                $request->validate([
                    'id' => 'required|integer',
                    'order_date' => 'required',
                    'name.*' => 'required|string',
                    'sno.*' => 'nullable|string',
                    'configuration.*' => 'nullable|string',
                    'note.*' => 'nullable|string',
                    
                ]);
            
                $user = Auth::user();
            
                try {
                    // Start the transaction
                    DB::beginTransaction();
                    $date = Carbon::now()->format('d-m-Y'); 
        
                foreach ($request->name as $key => $name) {
                    LaptopDetails::create([
                      
                        'laptop_id'=> $request->id,
                        'name' => $name,
                        'serial_no' => $request->sno[$key] ?? null,
                        'config' => $request->configuration[$key] ?? null,
                        'note' => $request->note[$key] ? $date . ':' . $request->note[$key] : null,
                        'recived_date' =>$request->order_date,
                        'created_by' => $user->id,
                        'status' => 16,
                       
                    ]);
                }
            
                DB::commit();
                
                        return response()->json(['success' => true, 'message' => 'Created successfully!'], 200);
                
                    } catch (\Exception $e) {
                        // Rollback the transaction on error uiuoirewruwoerwe
                        if (DB::transactionLevel() > 0) {
                            DB::rollBack();
                        }
                
                        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
                    }
                
            
            }

           
    public function laptopList(Request $request){

        $menuID = $request->id;

        $entryName = $request->input('entryName', 0);  
        $lapName = $request->input('lapName', 0);
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');   
        
        $costQuery = LaptopDetails::query();
        $sellingCostQuery = LaptopDetails::query();
        $dueAmountQuery = LaptopDetails::query();
        $inStockQuery = LaptopDetails::query(); 

        $query = LaptopDetails::with(['statusInfo','userInfo:id,name','updatedByInfo:id,name','EntryInfo:id,name'])->orderBy('id', 'desc');

        if ($entryName != 0) {
            $query->where('laptop_id', $entryName);

            $costQuery->where('laptop_id', $entryName);
            $sellingCostQuery->where('laptop_id', $entryName);
            $dueAmountQuery->where('laptop_id', $entryName);
            $inStockQuery->where('laptop_id', $entryName); 

        }

        if ($lapName != 0) {
            $query->where('id', $lapName);

            $costQuery->where('id', $lapName);
            $sellingCostQuery->where('id', $lapName);
            $dueAmountQuery->where('id', $lapName);
            $inStockQuery->where('id', $lapName); 

        }
    
        if ($statusId != 0) {
            $query->where('status', $statusId);
        }

        if (!empty($filterDateRange)) {

            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                $query->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);

                $costQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);
                $sellingCostQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);
                $dueAmountQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]);
                $inStockQuery->whereBetween(DB::raw('DATE(recived_date)'), [$startDate, $endDate]); 

            }
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                ->orWhere('serial_no', 'LIKE', "%{$search}%")
                ->orWhere('config', 'LIKE', "%{$search}%")
                ->orWhere('customer_name', 'LIKE', "%{$search}%")
                ->orWhere('mobile', 'LIKE', "%{$search}%")
                      ->orWhereHas('userInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('mobile_no', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('EntryInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $laptopList = $query->paginate(10)->appends($request->query());

        $cost = $costQuery->sum("cost");
        $sellingCost = $sellingCostQuery->sum("selling_price");
        $dueAmount = $dueAmountQuery->where('status', 21)->sum("selling_price");
        $inStock = $inStockQuery->where('status',17)->count(); 

                    
        $cost = NumberFormatter::formatIndian($cost);
        $sellingCost = NumberFormatter::formatIndian($sellingCost);
        $dueAmount = NumberFormatter::formatIndian($dueAmount);

        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();
        $nonMenuCategory = StatusCategory::whereIn('id', [13,7])->pluck('id')->toArray();

        // Ensure menu category ID exists before merging
        $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory);

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();

        
            $laptops = LaptopDetails::all();  
            
            $entryLaps = LaptopSr::all();
        
            return view('content.srinfo.laptopList', compact('cost','sellingCost','dueAmount','inStock','laptopList','statusList','laptops','menuID','entryLaps'));
                   
}


            public function laptopListUpdation(Request $request){
    
                // dd($request);
             
                try {
                     DB::beginTransaction();
             
                     $id = $request->id;
                     $date = Carbon::now()->format('d-m-Y'); 
                     $Entry = LaptopDetails::find($id);
                     $updated_by = Auth::user()->id;
                     $note_new =  $request->note ? $request->old_note . "\n" . $date .':'. $request->note : " ";
                 
                     if ($Entry) {
                         $Entry->name = $request->name;
                         $Entry->serial_no = $request->serial_no;
                         $Entry->config = $request->config;
                         $Entry->cost = $request->cost;
                         $Entry->selling_price = $request->selling_price;
                         $Entry->selling_date = $request->selling_date;
                         $Entry->status = $request->statuid;
                         $Entry->customer_name = $request->customer_name;
                         $Entry->mobile = $request->mobile;                         
                         $Entry->note = $note_new;
                         $Entry->updated_by = $updated_by;
                         $Entry->save();
             
                         DB::commit();
                 
                         return response()->json(['success' => true, 'message' => 'Entry Updated successfully!'], 200);
                     } else {
                         return response()->json(['success' => false, 'message' => 'Status not found!'], 404);
                     }
             
                  } catch (\Exception $e) {
                 //     // Rollback the transaction on error
                      if (DB::transactionLevel() > 0) {
                          DB::rollBack();
                      }
             
                      return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
                  }     
             
             }


             

      public function bankEntryAdd(Request $request){
        $request->validate([
            'id' => 'required|integer',           
            
        ]);
    
        $user = Auth::user();
    
        try {
            // Start the transaction
            DB::beginTransaction();
            $date = Carbon::now()->format('d-m-Y'); 

        foreach ($request->payUser as $key => $name) {
            AccountDetails::create([
              
                'entryid'=> $request->id,
                'accountMode' => $request->accountMode,
                'type' => $request->type,
                'payUser' => $name,
                'payDate' => $request->payDate[$key] ?? null, 
                'payMode'=>  $request->payMode[$key] ?? null,
                'amount' => $request->amount[$key] ?? null,              
                'note' => $request->note[$key] ? $date . ':' . $request->note[$key] : null,               
                'created_by' => $user->id,
             
               
            ]);
        }
    
        DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Created successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    
    }


    public function laptopAccount(Request $request){

        $menuID = $request->id;

        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $totalAmountQuery = AccountDetails::query();

        $totalCashQuery = AccountDetails::query();

        $creditQuery = AccountDetails::query();

        $debitQuery  = AccountDetails::query();

        $query = AccountDetails::with(['userInfo:id,name','updatedByInfo:id,name','EntryInfo:id,name','laptopInfo:id,name,mobile,customer_name'])->orderBy('id', 'desc');


        if ($statusId != 0) {
            $query->where('accountMode', $statusId);

            $totalAmountQuery->where('accountMode', $statusId);

            $totalCashQuery->where('accountMode', $statusId);
        }

        if (!empty($filterDateRange)) {

            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                $query->whereBetween(DB::raw('DATE(payDate)'), [$startDate, $endDate]);

                $totalAmountQuery->whereBetween(DB::raw('DATE(payDate)'), [$startDate, $endDate]);

                $totalCashQuery->whereBetween(DB::raw('DATE(payDate)'), [$startDate, $endDate]);

                $creditQuery->whereBetween(DB::raw('DATE(payDate)'), [$startDate, $endDate]);

                $debitQuery->whereBetween(DB::raw('DATE(payDate)'), [$startDate, $endDate]);
            }
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('payUser', 'LIKE', "%{$search}%")
                ->orWhere('payMode', 'LIKE', "%{$search}%")
                ->orWhere('note', 'LIKE', "%{$search}%")
                ->orWhere('accountMode', 'LIKE', "%{$search}%")
                      ->orWhereHas('laptopInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('mobile', 'LIKE', "%{$search}%")
                          ->orWhere('customer_name', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('EntryInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $laptopAccountList = $query->paginate(10)->appends($request->query());

        $totalAmount = $totalAmountQuery->sum('amount');

        $totalCash = $totalCashQuery->where('payMode',"Cash")->sum('amount');

        $totalAmount = NumberFormatter::formatIndian($totalAmount);

       $totalCash = NumberFormatter::formatIndian($totalCash);

       $credit = $creditQuery->where('accountMode', "Credit")->sum('amount');

       $debit = $debitQuery->where('accountMode', "Debit")->sum('amount');

       $sumAmount = $credit - $debit;

       $sumAmount = NumberFormatter::formatIndian($sumAmount);


        $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

        $statusCategoryIds = [$menuCategory->id];

        // Query Status
        $statusList = Status::whereIn('category', $statusCategoryIds)->get();


        $laptops = LaptopDetails::all();
   


    return view('content.srinfo.laptopAccounts', compact('credit','debit','sumAmount','totalCash','totalAmount','laptopAccountList','statusList','laptops','menuID'));

    
    
    }



}
