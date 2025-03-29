<?php

namespace App\Http\Controllers\crm;

use App\Http\Controllers\Controller;
use App\Models\CommonData;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Headerpage;
use App\Models\Status;
use App\Models\StatusCategory;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Helpers\NumberFormatter;

class LegerController extends Controller
{
    // Header Master  Module
public function expenseList(Request $request){

    $menuID = $request->id;

    $header = $request->input('header', 0);  
    $employee = $request->input('employee', 0);  
    $statusId = $request->input('status_id', 0);  
    $filterDateRange = $request->input('filter_date_range'); 
    $search = $request->input('search');         

    $todayQuery = Expense::query();
    $thisWeekQuery = Expense::query();
    $thisMonthQuery = Expense::query();
    $thisYearQuery = Expense::query();

    $query = Expense::with('statusInfo')->with('headerInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name')->orderBy('id', 'desc');

    if ($header != 0) {
        $query->where('headerid', $header);

        $todayQuery->where('headerid', $header);
        $thisWeekQuery->where('headerid', $header);
        $thisMonthQuery->where('headerid', $header);
        $thisYearQuery->where('headerid', $header);
    }
 
    if ($employee != 0) {
        $query->where('created_by', $employee);

        $todayQuery->where('created_by', $employee);
        $thisWeekQuery->where('created_by', $employee);
        $thisMonthQuery->where('created_by', $employee);
        $thisYearQuery->where('created_by', $employee);
    }

    if ($statusId != 0) {
        $query->where('status', $statusId);

        $todayQuery->where('status', $statusId);
        $thisWeekQuery->where('status', $statusId);
        $thisMonthQuery->where('status', $statusId);
        $thisYearQuery->where('status', $statusId);
    }
    else{
         
        $todayQuery->where('status', 29);
        $thisWeekQuery->where('status', 29);
        $thisMonthQuery->where('status', 29);
        $thisYearQuery->where('status', 29); 
    }

    if (!empty($filterDateRange)) {
        // Split the date range into start and end date
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = Carbon::parse($dates[0])->toDateString();
            $endDate = Carbon::parse($dates[1])->toDateString();
    
            // Main query filtering
            $query->whereBetween(DB::raw('DATE(in_date)'), [$startDate, $endDate]);
    
            // Get the start of the week, month, and year based on the selected start date
            $startOfWeek = Carbon::parse($startDate)->startOfWeek()->toDateString();
            $endOfWeek = Carbon::parse($startDate)->endOfWeek()->toDateString();
    
            $startOfMonth = Carbon::parse($startDate)->startOfMonth()->toDateString();
            $endOfMonth = Carbon::parse($startDate)->endOfMonth()->toDateString();
    
            $startOfYear = Carbon::parse($startDate)->startOfYear()->toDateString();
            $endOfYear = Carbon::parse($startDate)->endOfYear()->toDateString();
    
            // Filter queries based on the calculated week, month, and year
            $todayQuery->whereBetween(DB::raw('DATE(in_date)'), [$startDate, $endDate]); 
            $thisWeekQuery->whereBetween(DB::raw('DATE(in_date)'), [$startOfWeek, $endOfWeek]);
            $thisMonthQuery->whereBetween(DB::raw('DATE(in_date)'), [$startOfMonth, $endOfMonth]);
            $thisYearQuery->whereBetween(DB::raw('DATE(in_date)'), [$startOfYear, $endOfYear]);
        }
    } else {
        // Default: Get today, this week, this month, and this year dynamically
        $today = Carbon::today()->toDateString();
    
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
    
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
    
        $startOfYear = Carbon::now()->startOfYear()->toDateString();
        $endOfYear = Carbon::now()->endOfYear()->toDateString();
    
        $todayQuery->whereDate('in_date', $today);
        $thisWeekQuery->whereBetween(DB::raw('DATE(in_date)'), [$startOfWeek, $endOfWeek]);
        $thisMonthQuery->whereBetween(DB::raw('DATE(in_date)'), [$startOfMonth, $endOfMonth]);
        $thisYearQuery->whereBetween(DB::raw('DATE(in_date)'), [$startOfYear, $endOfYear]);
    }
    
    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('description', 'LIKE', "%{$search}%")
            ->orWhereHas('headerInfo', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");  
                  })
                  ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");  
                  })
                  ->orWhereHas('updatedByInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");  
                  })
                  ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");  
                });
        });
    }


    $expenseList = $query->paginate(10)->appends($request->query());

    $today = $todayQuery->sum('amount');
    $thisWeek = $thisWeekQuery->sum('amount');
    $thisMonth = $thisMonthQuery->sum('amount');
    $thisYear = $thisYearQuery->sum('amount');

    $today = NumberFormatter::formatIndian($today);
    $thisWeek = NumberFormatter::formatIndian($thisWeek);
    $thisMonth = NumberFormatter::formatIndian($thisMonth);
    $thisYear = NumberFormatter::formatIndian($thisYear);


    $headerList = Headerpage::all();

    $menuCategory = StatusCategory::where('menu_id', $menuID)->first();

    $nonMenuCategory = StatusCategory::whereIn('id', [0])->pluck('id')->toArray();

    // Ensure menu category ID exists before merging
    $statusCategoryIds = array_merge($menuCategory ? [$menuCategory->id] : [], $nonMenuCategory ? [$nonMenuCategory] : []);

    // Query Status
    $statusList = Status::whereIn('category', $statusCategoryIds)->get();


    $employees = User::where('type', 2)->get();

    return view('content.leger.expense-list', compact('today','thisWeek','thisMonth','thisYear','statusList','employees','expenseList','headerList','menuID'));

}
public function expenseCreation(Request $request){
       
    
  $user = Auth::user();
    try {
        // Start the transaction
        DB::beginTransaction();

        // Create new tenant entry in the tenants table
        $groupData = Expense::create([
            'headerid' => $request->headerid,
            'description' => $request->description,
            'amount' => $request->amount,
            'created_by' => $user->id,            
            'in_date' => $request->in_date,
            'status' => 28,

        ]);

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Expense created successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }


}
public function expenseAdd(Request $request,$menuID)
{       
    $headerList = Headerpage::all();
    $descriptions = collect();
    return view('content.leger.expense-add',compact('headerList','descriptions','menuID'));
  }
  public function expenseBulkadd(Request $request)
{       
    $user = Auth::user();

    try {
        // Start the transaction
        DB::beginTransaction();

//dd($request);

       foreach ($request->headerid as $key => $header) {
      
            Expense::create([
                'headerid' => $request->headerid[$key],
                'description' => $request->remarks[$key] ?? null,  // Provide default value if empty
                'amount' => $request->totals[$key],
                'created_by' => $user->id,
                'in_date' => $request->in_date[$key],
                'status' => 28,
            ]);
        
    }
    DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Expense created successfully!'], 200);
    
        } catch (\Exception $e) {
            // Rollback the transaction on error uiuoirewruwoerwe
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }
  }

  public function expenseUpdation(Request $request){
    
    //dd($request);
 
    try {
         DB::beginTransaction();
 
         $id = $request->id;
     
         $Expense = Expense::find($id);
         $updated_by = Auth::user()->id;
      
     
         if ($Expense) {
          
             $Expense->amount = $request->amount;
             $Expense->description = $request->description;
              $Expense->updated_by = $updated_by;
             $Expense->save();
 
             DB::commit();
     
             return response()->json(['success' => true, 'message' => 'Expense Updated successfully!'], 200);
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

 public function expenseStatusUpdation(Request $request){
    
    //dd($request);
 
    try {
         DB::beginTransaction();
 
         $id = $request->expense_id;
     
         $Expense = Expense::find($id);
         $user = Auth::user();
      
     
         if ($Expense) {
          
             $Expense->status = $request->status;
             $Expense->updated_by = $user->id;
             $Expense->save();
 
             DB::commit();
     
             return response()->json(['success' => true, 'message' => 'Status Updated Successfully!'], 200);
         } else {
             return response()->json(['success' => false, 'message' => 'Expense Not Found'], 404);
         }
 
      } catch (\Exception $e) {
     //     // Rollback the transaction on error
          if (DB::transactionLevel() > 0) {
              DB::rollBack();
          }
 
          return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
      }     
 
 }
}
