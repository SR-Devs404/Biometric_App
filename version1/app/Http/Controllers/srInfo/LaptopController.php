<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaptopDetails;
use App\Models\LaptopSr;
use App\Models\Status;
use App\Models\Productcategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LaptopController extends Controller
{
    //
    public function laptopEntry(){

        $entryList = LaptopSr::with(['statusInfo','userInfo:id,name','updatedByInfo:id,name'])->paginate(10);

    $productCategory = Productcategory::all();
    $statusList = Status::all();

    $laptops = LaptopDetails::all();
   


    return view('content.srinfo.laptopEntry', compact('entryList','productCategory','statusList','laptops'));

    
    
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
}
