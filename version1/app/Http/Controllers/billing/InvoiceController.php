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
use App\Helpers\IndianNumberTransformer;
use App\Helpers\NumberFormatter;


class InvoiceController extends Controller
{
    public function invoiceListAkc(Request $request){

        $clientId = $request->input('client_id', 0);  // Default to 0 if no client selected
        $billType = $request->input('bill_type', 0);  // Default to 0 if no bill type selected
        $statusId = $request->input('status_id', 0);  // Default to 0 if no status selected
        $filterDateRange = $request->input('filter_date_range'); // Date range filter
        $search = $request->input('search');          // Search query


        $query = InvoiceAkc::with(['statusInfo','clientInfo:id,user_id,name,email','createdByInfo:id,name','updatedByInfo:id,name'])->orderBy('id', 'desc');

        if ($clientId != 0) {
            $query->where('user_id', $clientId);
        }
    
        if ($billType != 0) {
            $query->where('type', $billType);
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
                $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            }
        }

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('inv_no', 'LIKE', "%{$search}%")  // Search in estimation number
                      ->orWhereHas('clientInfo', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                      })
                      ->orWhereHas('statusInfo', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                    });
            });
        }

        $invoiceList = $query->paginate(10)->appends($request->query());


        $clientList = User::select(['id', 'user_id', 'name'])->where('type', 1)->get();

        $statusList = Status::all();

        $templates = Template::all();

        $invoiceCount = InvoiceAkc::count(); // Total number of invoices

        $paidAmount = InvoiceAkc::sum('paid_amount');
        $dueAmount = InvoiceAkc::sum('due_amount');

        $totalAmount = $paidAmount + $dueAmount;


        return view('content.invoice.akc.invoice-list-akc',compact('invoiceList','clientList','templates','statusList','invoiceCount','totalAmount','paidAmount','dueAmount'));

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
            $preEstimate = EstimateAkc::where('user_id', $clientID)->where('type', $type)->latest('id')->first();
            $newBill = 0;
            if ($preEstimate) {
                // Pass the ID to find()
                $invoice = EstimateAkc::find($preEstimate->id);
            } else {
                // Return an empty InvoiceAkc model instance
                $invoice = new InvoiceAkc();
                $invoice->setRelation('invServiceInfo', collect([])); // Set empty collection for the relationship
            }
        }
        

        if($type == 1){


            return view('content.invoice.akc.work.work-add-akc', compact('client', 'categories','descriptions','invNo','invoice','newBill'));
        }
        elseif($type == 2){
            return view('content.invoice.akc.work.work-add-akc', compact('client', 'categories','descriptions','invNo','invoice','newBill'));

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
    
    
            
            $invoice = InvoiceAkc::create([
                'user_id' => $request->id,
                'project_id' => 1,
                'inv_no'=> $request->inv_no,
                'total_amount' => $request->total_amount_1,
                'grand_total' => $request->grand_total,
                'type' => $request->tempType,
                'created_by' => $user->id,
                'status' => 12,
                'total_amount_2' => $request->total_amount_2,
                'due_amount' => $request->grand_total,
                'received_amount' => $request->received,
            ]);
    
        foreach ($request->categories as $key => $category) {
            InvoiceServiceAkc::create([
                'user_id' => $request->id,
                's_no' => $request->s_no[$key] ?? null,
                'inv_id'=> $invoice->id,
                'category' => $category,
                'description' => $request->descriptions[$key] ?? null,
                'area' => $request->areas[$key] ?? null,
                'rate' => $request->rates[$key] ?? null,
                'unit' => $request->unit1[$key] ?? null,
                'unit_2' => $request->unit2[$key] ?? null,
                'amount' => $request->totals1[$key] ?? null,
                'amount_2' => $request->totals2[$key] ?? null,
                'remarks' => $request->remarks[$key] ?? null,
                'type' => $request->tempType,
                'project_id' => 1,
                'total_amount' => $request->total_amount_1,
                'grand_total' => $request->grand_total,
                'created_by' => $user->id,
            ]);
        }
    
        DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Invoice created successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }


    public function invoiceEditAkc(Request $request,$id,$type){
        
    $categories = InvoiceServiceAkc::select('category')->where('type',$type)->distinct()->get();

    $invoice = InvoiceAkc::find($id);

    $descriptions = InvoiceServiceAkc::where('type',$type)->distinct()->pluck('description')->toArray();

    if($type == 1){
        return view('content.invoice.akc.work.work-edit-akc', compact('categories','descriptions','invoice'));
    }
    elseif($type == 2){
        return view('content.estimate.akc.invoice.invoice-edit-akc', compact('categories','descriptions','invoice'));
    }
    
    }
    
    public function invoiceUpdateAKC(Request $request){

        $request->validate([
            'id' => 'required|integer',
            'totals2.*' => 'nullable|numeric',
            'remarks.*' => 'nullable|string',
            'grand_total' => 'nullable|numeric',
            'unit1.*' => 'nullable',
            'unit2.*' => 'nullable',
            'total_amount_2' => 'nullable|numeric'
        ]);
    
        $user = Auth::user();
    
        try {
            // Start the transaction
            DB::beginTransaction();
    
    
            
            $invoice = InvoiceAkc::where('id',$request->id)->update([
                'total_amount' => $request->total_amount_1,
                'grand_total' => $request->grand_total,
                'updated_by' => $user->id,
                'status' => 12,
                'total_amount_2' => $request->total_amount_2,
                'due_amount' => $request->grand_total,
            ]);
    
        foreach ($request->service_id as $key => $serviceID) {
            InvoiceServiceAkc::where('id', $serviceID)->update([
                's_no' => $request->s_no[$key] ?? null,
                'unit_2' => $request->unit2[$key] ?? null,
                'amount_2' => $request->totals2[$key] ?? null,
                'remarks' => $request->remarks[$key] ?? null,
                'grand_total' => $request->grand_total,
                'updated_by' => $user->id,
            ]);
        }
    
        DB::commit();
        
                return response()->json(['success' => true, 'message' => 'Invoice Updated successfully!'], 200);
        
            } catch (\Exception $e) {
                // Rollback the transaction on error uiuoirewruwoerwe
                if (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
        
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
            }
        
    }

    public function invoiceViewAkc(Request $request,$id,$type){

        $invoice = InvoiceAkc::find($id);
    
        $groupedServices = $invoice->invServiceInfo->groupBy('category');
    
        $indianNumberTransformer = new IndianNumberTransformer();
    
        $grandTotalInWords = $indianNumberTransformer->toWords($invoice->grand_total);
    
        if (substr($invoice->grand_total, -1) == '0') {
            $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
        }
    
        $grandTotalInWords = ucwords($grandTotalInWords);
    
        if($type == 1){
            return view('content.invoice.akc.work.work-view-akc', compact('invoice','grandTotalInWords','groupedServices'));
    
        }
        elseif($type == 2){
    
        }
    
    }


    public function invoiceBillUpdateAKC(Request $request)
{
    $request->validate([
        'id' => 'required|integer',
        'amount' => 'nullable|numeric',
        'note' => 'required|string',
        'status' => 'required|integer'
    ]);

    $user = Auth::user();
    $id = $request->id;
    
    // If the amount is null, default it to 0
    $amount = $request->amount ?? 0;
    $note = $request->note;
    $status = $request->status;

    try {
        // Start the transaction
        DB::beginTransaction();

        $invoice = InvoiceAkc::find($id);

        if ($invoice) {
            // Update the amounts and notes
            $invoice->increment('paid_amount', $amount);
            $invoice->increment('received_amount', $amount);
            $invoice->decrement('due_amount', $amount);

            $invoice->paid_date = Carbon::now(); 
            $invoice->remarks = $note;
            $invoice->status = $status;
            $invoice->save();
        }

        DB::commit();
        
        return response()->json(['success' => true, 'message' => 'Invoice updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
}

    
    public function akcpdf(Request $request, $id, $type)
{
    try {
        if ($type == 1) {

            $invoice = InvoiceAkc::findOrFail($id);

            $groupedServices = $invoice->invServiceInfo->groupBy('category');
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($invoice->grand_total);
        
            if (substr($invoice->grand_total, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
    
                $html = $this->workInvAkcPdf($invoice,$groupedServices,$grandTotalInWords);
    

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
            $pdf->setPaper('A4', 'landscape');
        
            $cleanedName = $this->cleaneName($invoice->userInfo->name);

            $dateType = "d-F-Y";

            $date = $this->dateFormat($invoice->created_at,$dateType);

            return $pdf->stream('Akc-' . $invoice->est_no . '-' . $cleanedName . '-' . $date.  '.pdf'); // Stream the generated PDF to the browser
        }
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



    private function dateFormat($date,$dateType){

        if ($dateType == "d-F-Y") {
            $dateFormat = Carbon::parse($date)->format('d-F-Y');
        } elseif ($dateType == "d F Y") {
            $dateFormat = Carbon::parse($date)->format('d F Y');
        } elseif ($dateType == "Y-m-d") {
            $dateFormat = Carbon::parse($date)->format('Y-m-d');
        } elseif ($dateType == "Y/m/d") {
            $dateFormat = Carbon::parse($date)->format('Y/m/d');
        } elseif ($dateType == "d/m/Y") {
            $dateFormat = Carbon::parse($date)->format('d/m/Y');
        } elseif ($dateType == "d-m-Y") {
            $dateFormat = Carbon::parse($date)->format('d-m-Y');
        } elseif ($dateType == "Y M d") {
            $dateFormat = Carbon::parse($date)->format('Y M d');
        } elseif ($dateType == "Y F d") {
            $dateFormat = Carbon::parse($date)->format('Y F d');
        } elseif ($dateType == "d M Y") {
            $dateFormat = Carbon::parse($date)->format('d M Y');
        } elseif ($dateType == "d.m.Y") {
            $dateFormat = Carbon::parse($date)->format('d.m.Y');
        } elseif ($dateType == "Y.m.d") {
            $dateFormat = Carbon::parse($date)->format('Y.m.d');
        } elseif ($dateType == "m/d/Y") {
            $dateFormat = Carbon::parse($date)->format('m/d/Y');
        } elseif ($dateType == "m-d-Y") {
            $dateFormat = Carbon::parse($date)->format('m-d-Y');
        } elseif ($dateType == "m F Y") {
            $dateFormat = Carbon::parse($date)->format('m F Y');
        } elseif ($dateType == "m M Y") {
            $dateFormat = Carbon::parse($date)->format('m M Y');
        } elseif ($dateType == "d/m/y") {
            $dateFormat = Carbon::parse($date)->format('d/m/y');
        } elseif ($dateType == "d-m-y") {
            $dateFormat = Carbon::parse($date)->format('d-m-y');
        } elseif ($dateType == "d.m.y") {
            $dateFormat = Carbon::parse($date)->format('d.m.y');
        } elseif ($dateType == "y/m/d") {
            $dateFormat = Carbon::parse($date)->format('y/m/d');
        } elseif ($dateType == "y-m-d") {
            $dateFormat = Carbon::parse($date)->format('y-m-d');
        } else {
            // Default format if none of the cases match
            $dateFormat = Carbon::parse($date)->format('Y-m-d');
        }

        return $dateFormat;
    }
    private function cleaneName($name){

        $cleanedName = preg_replace('/[^a-zA-Z0-9_]/', '_', $name);

        $cleanedName = preg_replace('/_+/', '_', $cleanedName);

        $cleanedName = trim($cleanedName, '_');

        return $cleanedName;

    }
    private function workInvAkcPdf($invoice,$groupedServices,$grandTotalInWords){

        $logoPath = public_path('assets/img/icons/brands/AKC_landscape.png');
        $phoneIcon = public_path('assets/img/icons/brands/phone.svg');
        $emailIcon = public_path('assets/img/icons/brands/email.svg');
        $mapIcon = public_path('assets/img/icons/brands/map-marker.svg');

        // Build the HTML content directly in the backend with provided design
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Estimate PDF</title>
            <style>
                /* Global Styles */
                body {
                    position: relative; /* Set position for absolute child */
                    min-height: 100vh; /* Ensure body takes at least full height */
                    margin: 0; /* Remove default margin */
                }
        
                /* Title and Client Info */
                .client-title {
                    font-weight: bold;
                    font-size: 1.5rem;
                    color: #611e19;
                    text-align: center;
                    margin-bottom: 10px; /* Added margin for spacing */
                }
        
                /* Table Styling */
                #estimationTable {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }
        
                thead th {
                    background-color: #611e19;
                    color: white;
                    padding: 12px;
                    font-weight: bold;
                }
        
                tbody td {
                    padding: 10px;
                    border-bottom: 1px solid #ddd;
                    color: #000;
                    font-weight: bold;
                    text-align: center;
                }
        
                tfoot td {
                    font-weight: bolder;
                    color: #611e19;
                    border: 1.5px solid #611e19;
                    padding: 10px;
                }
        
                table, td {
                    border: 1.5px solid #611e19;
                }
        
                table, th {
                    border: 1.5px solid black;
                }
        
                /* Footer Styles */
                
        
                .divider {
                        position: absolute;
                        bottom: 80px; /* Positions the divider at the bottom */
                        left: 0; /* Aligns to the left */
                        right: 0; /* Stretches to the right */
                        border-top: 1px solid #611e19;
                        margin-top: 20px; /* Optional margin */
                        margin-bottom: 20px; /* Optional margin */
                    }

                    .footer {
                    position: absolute;
                    text-align: center;
                    font-size: 0.9rem;
                    color: #777;
                    bottom: 0px;
                }
        
                .contact-info {
                    color: #09264a;
                    font-weight: bold;
                    font-size: 18px;
                    margin-left: 190px;
                }
        
                
        
                .centered-text {
                    text-align: center;
                    color: black;
                    font-size: 18px;
                    margin-bottom: 50px;
                }
                    

        
                .image-container {
                    position: relative;
                    top: 10px;
                    display: flex;
                    text-align: center; /* Center the logo */
                    margin-bottom: 20px; /* Added margin for spacing */
                }
        .date-display {
            position: absolute;
            top: 110px; /* Adjust as needed */
            right: 35px; /* Adjust as needed */
            background-color: rgba(255, 255, 255, 0.7); /* Optional: background for better readability */
            padding: 5px; /* Optional: padding for aesthetics */
            border-radius: 5px; /* Optional: rounded corners */
            font-weight: bold; /* Optional: bold text */
            color: #611e19; /* Maroon color for text */
            font-size: 18px;
        }
                .logo {
                    width: 1000px; /* Adjusted width of the logo */
                    height: 200px; /* Maintain aspect ratio */
                }
            .address-section {
                text-align: left;
                padding-left: 45px;
                font-weight: bold;
                margin-top: -42px;
                font-size: 20px;
            }

            .address-section-name {
                padding-left: 80px;
                margin-top: -10px; /* Adjust this value as needed */
                font-weight: bold;
            }
                
        </style>
    </head>
    <body>
        <div class="image-container">
            <img src="' . $logoPath . '" alt="logo" class="logo">
            <div class="date-display">
                Date: ' . Carbon::parse($invoice->created_at)->format('d F Y') . '
            </div>
        </div>

        <p class="address-section"><strong>To:</strong></p>
        <p class="address-section-name"><strong>' .$invoice->userInfo->name .',<br>Salem</strong></p>

            <div class="row mb-1 text-center accent-bg">
                <p class="centered-text" style="font-size:20px; background-color:#b0b0b0;">AKC-04-24-<strong>RA BILL NO-02 </strong>DETAILS</p>
                <p style="text-align:right; padding-right: 30px; font-weight: bold; margin-top: -30px; font-family: DejaVu Sans; font-size:13px;"><strong>Total Estimated Amount: '.NumberFormatter::formatIndian($invoice->grand_total).'</strong></p>

            </div>
            <table class="table table-borderless" id="estimationTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th> Description of Work</th>
                        <th style="width: 3px;">Percentage of amount to be released</th>
                        <th style="width: 3px;">Achieved Percentage of work</th>
                        <th>Total Amount (Rs)</th>
                        <th>Amount of Completed works</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>';
        
                $rowCount = 0; // Initialize row count
                foreach ($groupedServices as $category => $services) {
                    $rowCount = count($services); // Total number of services in this category
                    foreach ($services as $index => $service) {
                        $html .= '<tr style="background-color:#f8f9fa;">
                                    <td>' . $service->s_no . '</td>';
                        // Display category only on the first row
                        if ($index === 0) {
                            $html .= '<td rowspan="' . $rowCount . '">' . $category . '</td>';
                        }
                        $html .= '<td>' . $service->description . '</td>
                                <td>' . $service->unit . '%</td>
                                <td style="background-color:#f0ca62;">' . $service->unit_2 . '%</td>
                                <td style="font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($service->amount) . '</td>
                                <td style="font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($service->amount_2) . '</td>
                                <td>' . $service->remarks . '</td>
                                </tr>';
                    }
                }
        
                $html .= '</tbody>
                        <tfoot>
    <tr>
    <td colspan="4" class="text-end" style="text-align:right; padding-right: 15px;">Total Estimate:</td>
    <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($invoice->total_amount) . '</td>
    <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;">
        <div style="display:flex;">
            <span style="margin-right:px;color:#611e19;">A: </span>' . NumberFormatter::formatIndian($invoice->total_amount_2). '
        </div>
    </td>
    </tr>
    <tr>';
      if($invoice->paid_amount == 0 && $invoice->userInfo->advance_amount == $invoice->received_amount){
                       $html .= '<td colspan="6" class="text-end" style="text-align:right; padding-right: 15px;>Received amount as Advance on '. $invoice->userInfo->advance_date .':</td>
                        <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;>
                            <div style="display:flex;">
                                <span style="margin-right:px;color:#611e19;">B: </span>' . NumberFormatter::formatIndian($invoice->received_amount) . '
                            </div>
                        </td>';
    }           
     elseif ($invoice->paid_amount == 0 && $invoice->received_amount == 0){
        $html .= '<td colspan="6" class="text-end" style="text-align:right; padding-right: 15px;>Received amount:</td>
        <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;>
            <div style="display:flex;">
                <span style="margin-right:px;color:#611e19;">B: </span> ' . NumberFormatter::formatIndian(0) . '
            </div>  
        </td>'; 
     } 
     else{
        $html .= '<td colspan="6" class="text-end" style="text-align:right; padding-right: 15px;">Received amount as on '. $invoice->paid_date .':</td>
        <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;>
            <div style="display:flex;">
                <span style="margin-right:px;color:#611e19;">B: </span> '.NumberFormatter::formatIndian($invoice->received_amount) . '
            </div>
        </td>';

     }
                        
    $html .= '</tr>
    <tr>
    <td colspan="6" class="text-end" style="text-align:right; padding-right: 15px;">Grand Total:</td>
    <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($invoice->grand_total) . '</td>
    </tr>
    </tfoot>

                    </table>
                    <p class="centered-text" style="font-weight:bold;">Amount in Words: ' . $grandTotalInWords . '</p>
                    <div class="divider"></div>
    <div class="footer">
                        <p class="contact-info">
                            <img src="' . $phoneIcon . '" alt="Phone Icon" style="width: 24px; height: 24px; vertical-align: bottom; margin-right: 8px;"> 
                            +91 80568 90077  | 
                            <img src="' . $emailIcon . '" alt="Email Icon" style="width: 26px; height: 24px; vertical-align: bottom; margin-right: 8px;">
                            akcsalem@gmail.com
                        </p>
                        <p class="contact-info">
                            <img src="' . $mapIcon . '" alt="Map Icon" style="width: 24px; height: 24px; vertical-align: middle; margin-right: 8px;">
                            G-3, Palaniappa Complex, 3rd Main Road, Shivaya Nagar, Reddiyur, Salem - 636004.
                        </p>
                    </div>                      
                    </body>
                </html>';

                return $html;
    }


}

