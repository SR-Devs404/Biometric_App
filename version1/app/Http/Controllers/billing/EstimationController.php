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

class EstimationController extends Controller
{
    public function estimationListAkc(Request $request)
{
    // Fetch filter inputs from the request
    $clientId = $request->input('client_id', 0);  // Default to 0 if no client selected
    $billType = $request->input('bill_type', 0);  // Default to 0 if no bill type selected
    $statusId = $request->input('status_id', 0);  // Default to 0 if no status selected
    $filterDateRange = $request->input('filter_date_range'); // Date range filter
    $search = $request->input('search');          // Search query

    // Build the query for estimates
    $query = EstimateAkc::with(['statusInfo', 'clientInfo:id,user_id,name,email', 'createdByInfo:id,name', 'updatedByInfo:id,name'])->orderBy('id', 'desc');
    // Apply filters conditionally
    if ($clientId != 0) {
        $query->where('user_id', $clientId);
    }

    if ($billType != 0) {
        $query->where('type', $billType);
    }

    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

    // Apply date range filter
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

    // Apply search filter (search by estimation number or client name)
    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('est_no', 'LIKE', "%{$search}%")  // Search in estimation number
                  ->orWhereHas('clientInfo', function ($q) use ($search) {
                      $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                  })
                  ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");  // Search in client name
                });
        });
    }

    // Paginate results
    $estimateList = $query->paginate(10)->appends($request->query());

    // Fetch data for the filters
    $clientList = User::select(['id', 'user_id', 'name'])->where('type', 1)->get();
    $statusList = Status::all();
    $templates = Template::all();

    return view('content.estimate.akc.estimate.estimate-list-akc', compact('estimateList', 'clientList', 'templates', 'statusList'));
}

    
    public function estimationAkc(Request $request, $clientID,$temp,$type)
{
        $client = User::find($clientID);

        $latestEstimate = EstimateAkc::withTrashed()->latest('id')->first();
    
        $estCount = $latestEstimate ? $latestEstimate->id : 0; // If no records, default to 0
        
        $estNo = "Est-" . ($estCount + 1);

        $categories = EstimateServiceAkc::select('category')->where('type', $type)->get();
        $descriptions = EstimateServiceAkc::where('type', $type)->distinct()->pluck('description')->toArray();

    
    if($temp == 0){

        if($type == 1){


            return view('content.estimate.akc.estimate.estimate-add-akclight', compact('client', 'categories','descriptions','estNo'));
        }
        elseif($type == 2){

        }

        elseif($type == 3){

            return view('content.estimate.akc.work.work-add-akc', compact('client', 'categories','descriptions','estNo'));

        }
        
    }
    else{
        $estimateService = EstimateServiceAkc::where('temp_id', $temp)->get();

        if($type == 1){
    
            return view('content.estimate.akc.estimate.estimate-temp-akc', compact('client','categories','descriptions','estNo','estimateService'));
    
        }
        elseif($type == 2){

        }
        elseif($type == 3){
    
            return view('content.estimate.akc.work.work-temp-akc', compact('client','categories','descriptions','estNo','estimateService'));

        }
    
    }
    
}

public function estimationCreationAkc(Request $request){

    $request->validate([
        'id' => 'required|integer',
        'categories.*' => 'required|string',
        'descriptions.*' => 'nullable|string',
        'areas.*' => 'nullable|numeric',
        'rates.*' => 'nullable|numeric',
        'totals.*' => 'nullable|numeric',
        'remarks.*' => 'nullable|string',
        'grand_total' => 'nullable|numeric',
        'unit.*' => 'nullable',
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

public function estimationEditAkc(Request $request,$id,$type){
    
    $categories = EstimateServiceAkc::select('category')->where('type',$type)->distinct()->get();

    $estimate = EstimateAkc::with(['userInfo:id,name','estServiceInfo'])->find($id);

    $descriptions = EstimateServiceAkc::where('type',$type)->distinct()->pluck('description')->toArray();

    if($type == 1){
        return view('content.estimate.akc.estimate.estimate-edit-akc', compact('categories','descriptions','estimate'));
    }
    elseif($type == 2){
        return view('content.estimate.akc.estimate.estimate-edit-akc', compact('categories','descriptions','estimate'));
    }
    elseif($type == 3){
        return view('content.estimate.akc.work.work-edit-akc', compact('categories','descriptions','estimate'));
    }


}
public function estimationUpdateAKC(Request $request) {
    $request->validate([
        'id' => 'required|integer',
        'service_id' => 'required|array',
        's_no.*' => 'nullable|integer',
        'categories.*' => 'nullable|string',
        'descriptions.*' => 'nullable|string',
        'areas.*' => 'nullable|numeric',
        'rates.*' => 'nullable|numeric',
        'totals.*' => 'nullable|numeric',
        'remarks.*' => 'nullable|string',
        'total_amount' => 'required|numeric',
        'grand_total' => 'required|numeric',
        'discount' => 'nullable|numeric',
        'unit.*' => 'nullable'
    ]);

    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();
        $id = $request->id;

        // Find the estimate record
        $estimate = EstimateAkc::find($id);

        // Fetch existing service IDs related to the estimate
        $servicesIDs = $request->service_id;
        $existingServiceIds = $estimate->estServiceInfo()->pluck('id')->toArray();

        // Identify and force delete the services that are no longer needed
        $deleteIDs = array_diff($existingServiceIds, $servicesIDs);
        if (!empty($deleteIDs)) {
            $estimate->estServiceInfo()->whereIn('id', $deleteIDs)->forceDelete();
        }

        // Update existing services or create new ones
        foreach ($request->service_id as $key => $serviceID) {
            if ($serviceID != 0) {
                EstimateServiceAkc::where('id', $serviceID)->update([
                    'user_id' => $estimate->user_id,
                    's_no' => $request->s_no[$key] ?? null,
                    'category' => $request->categories[$key] ?? null,
                    'description' => $request->descriptions[$key] ?? null,
                    'area' => $request->areas[$key] ?? null,
                    'rate' => $request->rates[$key] ?? null,
                    'amount' => $request->totals[$key] ?? null,
                    'remarks' => $request->remarks[$key] ?? null,
                    'unit' => $request->unit[$key] ?? null,
                    'type' => $request->tempType,
                    'project_id' => 1,
                    'total_amount' => $request->total_amount,
                    'grand_total' => $request->grand_total,
                    'discount' => $request->discount,
                    'updated_by' => $user->id
                ]);
            } else {
                EstimateServiceAkc::create([
                    'user_id' => $estimate->user_id,
                    's_no' => $request->s_no[$key] ?? null,
                    'est_id' => $estimate->id,
                    'category' => $request->categories[$key] ?? null,
                    'description' => $request->descriptions[$key] ?? null,
                    'area' => $request->areas[$key] ?? null,
                    'rate' => $request->rates[$key] ?? null,
                    'amount' => $request->totals[$key] ?? null,
                    'remarks' => $request->remarks[$key] ?? null,
                    'unit' => $request->unit[$key] ?? null,
                    'type' => $request->tempType,
                    'project_id' => 1,
                    'total_amount' => $request->total_amount,
                    'grand_total' => $request->grand_total,
                    'discount' => $request->discount,
                    'created_by' => $user->id,
                ]);
            }
        }

        // Update estimate with new totals
        $estimate->total_amount = $request->total_amount;
        $estimate->grand_total = $request->grand_total;
        $estimate->discount = $request->discount;
        $estimate->updated_by = $user->id;
        $estimate->save();

        // Commit transaction
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Estimation Updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'An error occurred while updating the estimation.'], 400);
    }
}

public function estimationViewAkc(Request $request,$id,$type){

    $estimate = EstimateAkc::find($id);

    $groupedServices = $estimate->estServiceInfo->groupBy('category');

    $indianNumberTransformer = new IndianNumberTransformer();

    $grandTotalInWords = $indianNumberTransformer->toWords($estimate->grand_total);

    if (substr($estimate->grand_total, -1) == '0') {
        $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
    }

    $grandTotalInWords = ucwords($grandTotalInWords);

    if($type == 1){
        return view('content.estimate.akc.estimate.estimate-view-akc', compact('estimate','grandTotalInWords','groupedServices'));

    }
    elseif($type == 2){

    }
    elseif($type == 3){
        return view('content.estimate.akc.work.work-view-akc', compact('estimate','grandTotalInWords','groupedServices'));
    }

}


//*******************************PDF SECTION*******************************************************//
public function akcpdf(Request $request, $id, $type)
{
    try {
        if ($type == 1 || $type == 3) {

            $estimate = EstimateAkc::findOrFail($id);

            $groupedServices = $estimate->estServiceInfo->groupBy('category');
        
            $indianNumberTransformer = new IndianNumberTransformer();
        
            $grandTotalInWords = $indianNumberTransformer->toWords($estimate->grand_total);
        
            if (substr($estimate->grand_total, -1) == '0') {
                $grandTotalInWords = rtrim($grandTotalInWords, ' zero');
            }
        
            $grandTotalInWords = ucwords($grandTotalInWords);
        
            if($type == 1){
                $html = $this->estimateAkcPdf($estimate,$groupedServices,$grandTotalInWords);
            }
            else{
                $html = $this->workEstAkcPdf($estimate,$groupedServices,$grandTotalInWords);
            }

            $pdf = App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
        
            $cleanedName = $this->cleaneName($estimate->userInfo->name);

            $dateType = "d-F-Y";

            $date = $this->dateFormat($estimate->created_at,$dateType);

            return $pdf->stream('Akc-' . $estimate->est_no . '-' . $cleanedName . '-' . $date.  '.pdf'); // Stream the generated PDF to the browser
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

    private function estimateAkcPdf($estimate,$groupedServices,$grandTotalInWords){

        $logoPath = public_path('assets/img/icons/brands/akc_pdf.png');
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
                }
        
                
        
                .centered-text {
                    text-align: center;
                    color: black;
                    margin-bottom: 50px;
                }
                    

        
                .image-container {
                    position: relative;
                    top: 10px;
                    display: inline-block;
                    text-align: center; /* Center the logo */
                    margin-bottom: 20px; /* Added margin for spacing */
                }
        .date-display {
            position: absolute;
            top: 95px; /* Adjust as needed */
            right: 10px; /* Adjust as needed */
            background-color: rgba(255, 255, 255, 0.7); /* Optional: background for better readability */
            padding: 5px; /* Optional: padding for aesthetics */
            border-radius: 5px; /* Optional: rounded corners */
            font-weight: bold; /* Optional: bold text */
            color: #611e19; /* Maroon color for text */
        }
                .logo {
                    max-width: 700px; /* Adjusted width of the logo */
                    height: auto; /* Maintain aspect ratio */
                }
            </style>
        </head>
        <body>
            <div class="image-container">
                <img src="' . $logoPath . '" alt="logo" class="logo">
                <div class="date-display">
                    Date: ' . Carbon::parse($estimate->created_at)->format('d F Y') . '
                </div>
            </div>
            <div class="row mb-1 text-center accent-bg">
                <p class="centered-text"><strong>Proposed Residence for Mr/Mrs. ' . $estimate->userInfo->name . ' - Civil Work Quotation-reg</strong></p>
            </div>
            <table class="table table-borderless" id="estimationTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Description of Work</th>
                        <th>Area (sq.ft)</th>
                        <th>Rate (Rs/sq.ft)</th>
                        <th>Total Amount (Rs)</th>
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
                                <td>' . $service->area . '</td>
                                <td>' . NumberFormatter::formatIndian($service->rate) . '</td>
                                <td>' . NumberFormatter::formatIndian($service->amount) . '</td>
                                <td>' . $service->remarks . '</td>
                                </tr>';
                    }
                }
        
                $html .= '</tbody>
                        <tfoot>
    <tr>
    <td colspan="5" class="text-end" style="text-align:right; padding-right: 15px;">Total Estimate:</td>
    <td colspan="2" style="color: black; padding-left: 30px;">' . NumberFormatter::formatIndian($estimate->total_amount) . '</td>
    </tr>
    <tr>
    <td colspan="5" class="text-end" style="text-align:right; padding-right: 15px; ">Discount:</td>
    <td colspan="2" style="color: black; padding-left: 30px;">' . NumberFormatter::formatIndian($estimate->discount) . '</td>
    </tr>
    <tr>
    <td colspan="5" class="text-end" style="text-align:right; padding-right: 15px;">Grand Total:</td>
    <td colspan="2" style="color: black; padding-left: 30px;">' . NumberFormatter::formatIndian($estimate->grand_total) . '</td>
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

    private function workEstAkcPdf($estimate,$groupedServices,$grandTotalInWords){

        $logoPath = public_path('assets/img/icons/brands/akc_pdf.png');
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
                }
        
                
        
                .centered-text {
                    text-align: center;
                    color: black;
                    margin-bottom: 50px;
                }
                    

        
                .image-container {
                    position: relative;
                    top: 10px;
                    display: inline-block;
                    text-align: center; /* Center the logo */
                    margin-bottom: 20px; /* Added margin for spacing */
                }
        .date-display {
            position: absolute;
            top: 95px; /* Adjust as needed */
            right: 10px; /* Adjust as needed */
            background-color: rgba(255, 255, 255, 0.7); /* Optional: background for better readability */
            padding: 5px; /* Optional: padding for aesthetics */
            border-radius: 5px; /* Optional: rounded corners */
            font-weight: bold; /* Optional: bold text */
            color: #611e19; /* Maroon color for text */
        }
                .logo {
                    max-width: 700px; /* Adjusted width of the logo */
                    height: auto; /* Maintain aspect ratio */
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
                Date: ' . Carbon::parse($estimate->created_at)->format('d F Y') . '
            </div>
        </div>

        <p class="address-section"><strong>To:</strong></p>
        <p class="address-section-name"><strong>' .$estimate->userInfo->name .',<br>Salem</strong></p>

            <div class="row mb-1 text-center accent-bg">
                <p class="centered-text"><strong>Sub: Proposed construction of residential building – Quote –Abstract- reg</strong></p>
                <p style="text-align:right; padding-right: 30px; font-weight: bold; margin-top: -30px; font-family: DejaVu Sans; font-size:13px;"><strong>Total Estimated Amount: '.NumberFormatter::formatIndian($estimate->grand_total).'</strong></p>

            </div>
            <table class="table table-borderless" id="estimationTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Description of Work</th>
                        <th>Percentage of Amount to be</th>
                        <th>Total Amount (Rs)</th>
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
                                <td style="font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($service->amount) . '</td>
                                <td>' . $service->remarks . '</td>
                                </tr>';
                    }
                }
        
                $html .= '</tbody>
                        <tfoot>
    <tr>
    <td colspan="4" class="text-end" style="text-align:right; padding-right: 15px;">Total Estimate:</td>
    <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($estimate->total_amount) . '</td>
    </tr>
    <tr>
    <td colspan="4" class="text-end" style="text-align:right; padding-right: 15px; ">Discount:</td>
    <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($estimate->discount) . '</td>
    </tr>
    <tr>
    <td colspan="4" class="text-end" style="text-align:right; padding-right: 15px;">Grand Total:</td>
    <td colspan="2" style="color: black; padding-left: 30px; font-family: DejaVu Sans; font-size:13px;">' . NumberFormatter::formatIndian($estimate->grand_total) . '</td>
    </tr>
    </tfoot>

                    </table>
                    <p class="centered-text" style="font-weight:bold;">Amount in Words: ' . $grandTotalInWords . '</p>
                    <p class="centered-text" style="padding-right: 490px;">Note:</p>
                    <p class="centered-text" style="font-size: 16px; font-style: italic; margin-top: -40px;">Other specified extra works will be provided in separate running bills.</p>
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
