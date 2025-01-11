<?php

namespace App\Http\Controllers\crm;

use App\Http\Controllers\Controller;
use App\Models\CommonData;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Headerpage;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LegerController extends Controller
{
    // Header Master  Module
public function expenseList(){

    $expenseList = Expense::with('statusInfo')->with('headerInfo')->with('userInfo:id,name')->with('updatedByInfo:id,name')->paginate(10);

    $headerList = Headerpage::all();
   // $statusList = Status::all();
    return view('content.leger.expense-list', compact('expenseList','headerList'));

}
public function expenseCreation(Request $request){
       
    
  $created_by = Auth::user()->id;
    try {
        // Start the transaction
        DB::beginTransaction();

        // Create new tenant entry in the tenants table
        $groupData = Expense::create([
            'headerid' => $request->headerid,
            'description' => $request->description,
            'amount' => $request->amount,
            'created_by' => $created_by,            
            'in_date' => $request->in_date,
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
public function expenseAdd(Request $request)
{       
    $headerList = Headerpage::all();
    $descriptions = collect();
    return view('content.leger.expense-add',compact('headerList','descriptions'));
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
}
