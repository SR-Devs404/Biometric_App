<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BankDetails;
use App\Models\PayRoll;
use App\Models\PayRollItems;
use App\Models\ProductStock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\RawProductStock;
use App\Models\SalesBilling;
use App\Models\SalesBillingItem;
use App\Models\SalesDc;
use App\Models\SalesDcItem;
use App\Models\SalesProforma;
use App\Models\SalesProformaItem;
use App\Models\WholeSalesBilling;
use App\Models\WholeSalesBillingItem;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;


class DeleteController extends Controller
{
public function dataDeletion(Request $request)
{
    $request->validate([
        'id' => 'required',
        'type' => 'required|string',
    ]);

    $id = $request->id;
    $type = $request->type;
    $user = Auth::user();
    try {
        DB::beginTransaction();
        if($type == "user"){
        $deleteData = User::find($id);
        }
       
        
        if($type == "payroll"){

            $deleteData = PayRoll::find($id);

            if($deleteData){

                 $itemData = PayRollItems::where('pr_id', $id)->get();

                foreach($itemData as $item){
                    $item->delete();
                }

            }
        }
        
        if($deleteData){           
            $deleteData->deleted_by = $user->id;
            $deleteData->save();
            $deleteData->delete();   
           
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Data Binned successfully!'], 200);

        }

        
        else{
            return response()->json([
                'success' => false,
                'message' => 'Data Not Found',
            ], 404);
    
        }
    
       

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

}