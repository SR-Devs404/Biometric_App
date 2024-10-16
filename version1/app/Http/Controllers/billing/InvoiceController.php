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

        dd($request);
    }
    
}

