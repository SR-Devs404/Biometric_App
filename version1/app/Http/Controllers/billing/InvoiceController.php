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

    public function invoiceAkc(Request $request,$client,$temp,$type){

        $client = User::find($request->client);

        $latestInvoice = InvoiceAkc::withTrashed()->latest('id')->first();
    
        $invCount = $latestInvoice ? $latestInvoice->id : 0; // If no records, default to 0
        
        $invNo = "Inv-" . ($invCount + 1);

        $categories = InvoiceServiceAkc::select('category')->where('type', $type)->get();
        $descriptions = InvoiceServiceAkc::where('type', $type)->distinct()->pluck('description')->toArray();

        $preInvoice = InvoiceAkc::select('id')->where('user_id',$client)->where('type',$type)->latest('id')->first();

        if(!empty($preInvoice)){
            
            $invoice = InvoiceAkc::find($preInvoice);
        }
        else{

            $preEstimate = EstimateAkc::select('id')->where('user_id',$client)->where('type', 3)->latest('id')->first();

            $invoice = EstimateAkc::find($preEstimate);
        }

    
    if($temp == 0){

        if($type == 4){


            return view('content.invoice.akc.work.work-add-akc', compact('client', 'categories','descriptions','invNo','invoice'));
        }
        elseif($type == 5){

        }
        
    }
    else{
        $estimateService = InvoiceServiceAkc::where('temp_id', $temp)->get();

        if($type == 1){
    
            return view('content.estimate.akc.estimate.estimate-temp-akc', compact('client','categories','descriptions','invNo','estimateService'));
    
        }
        elseif($type == 2){

        }
        elseif($type == 3){
    
            return view('content.estimate.akc.work.work-temp-akc', compact('client','categories','descriptions','invNo','estimateService'));

        }
    
    }
    }
}
