<?php

namespace App\Http\Controllers\billing;

use App\Http\Controllers\Controller;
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


class InvoiceController extends Controller
{
    public function invoiceListAkc(){

        $invoiceList = InvoiceAkc::with('statusInfo','clientInfo:id,user_id,name,email','createdByInfo:id,name','updatedByInfo:id,name')->paginate(10);

        $clientList = User::select(['id', 'user_id', 'name'])->where('type', 1)->get();

        $templates = Template::all();

        return view('content.invoice.akc.invoice-list-akc',compact('invoiceList','clientList','templates'));

    }

    public function invoiceAkc(Request $request,$clientID,$type){

        $client = User::find($clientID);

        $latestInvoice = InvoiceAkc::withTrashed()->latest('id')->first();
    
        $invCount = $latestInvoice ? $latestInvoice->id : 0; // If no records, default to 0
        
        $invNo = "Inv-" . ($invCount + 1);

        $categories = InvoiceServiceAkc::select('category')->where('type', $type)->get();
        $descriptions = InvoiceServiceAkc::where('type', $type)->distinct()->pluck('description')->toArray();

        $preInvoice = InvoiceAkc::select('id')->where('user_id', $clientID)->where('type', $type)->latest('id')->first();

        if ($preInvoice) {
            // Pass the ID to find()
            $invoice = InvoiceAkc::find($preInvoice->id);
            $newBill = 1;
        } else {
            $preEstimate = EstimateAkc::where('user_id', $clientID)->where('type', 3)->latest('id')->first();
            $newBill = 0;
            if ($preEstimate) {
                // Pass the ID to find()
                $invoice = EstimateAkc::find($preEstimate->id);
            } else {
                $invoice = null; // If no estimate is found
            }
        }

        if($type == 1){


            return view('content.invoice.akc.work.work-add-akc', compact('client', 'categories','descriptions','invNo','invoice','newBill'));
        }
        elseif($type == 2){

        }
        
    }

    public function invoiceCreationAkc(Request $request){

        $request->validate([
            'id' => 'required|integer',
            'categories.*' => 'required|string',
            'descriptions.*' => 'nullable|string',
            'areas.*' => 'nullable|numeric',
            'rates.*' => 'nullable|numeric',
            'totals1.*' => 'nullable|numeric',
            'totals2.*' => 'nullable|numeric',
            'remarks.*' => 'nullable|string',
            'grand_total' => 'nullable|numeric',
            'unit1.*' => 'nullable',
            'unit2.*' => 'nullable',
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
            $estimate = EstimateAkc::create([
                'user_id' => $request->id,
                'project_id' => 1,
                'est_no'=> $request->est_no,
                'total_amount' => $request->total_amount,
                'grand_total' => $request->grand_total,
                'type' => $request->tempType,
                'created_by' => $user->id,
                'status' => 12,
                'discount' => $request->discount ?? 0,
            ]);
    
        foreach ($request->categories as $key => $category) {
            EstimateServiceAkc::create([
                'user_id' => $request->id,
                's_no' => $request->s_no[$key] ?? null,
                'est_id'=> $estimate->id,
                'category' => $category,
                'description' => $request->descriptions[$key] ?? null,
                'area' => $request->areas[$key] ?? null,
                'rate' => $request->rates[$key] ?? null,
                'unit' => $request->unit[$key] ?? null,
                'amount' => $request->totals[$key] ?? null,
                'remarks' => $request->remarks[$key] ?? null,
                'type' => $request->tempType,
                'project_id' => 1,
                'total_amount' => $request->total_amount,
                'grand_total' => $request->grand_total,
                'discount' => $request->discount ?? 0,
                'created_by' => $user->id,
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
    
}

