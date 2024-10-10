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


class EstimationController extends Controller
{
    public function estimationListAkc(){

        $estimateList = EstimateAkc::with('statusInfo','clientInfo:id,user_id,name,email','createdByInfo:id,name','updatedByInfo:id,name')->paginate(10);

        $clientList = User::select(['id', 'user_id', 'name'])->where('type', 1)->get();

        return view('content.estimate.estimate-list-akc',compact('estimateList','clientList'));

    }

    public function estimationAkc(Request $request, $client)
{
    $client = User::find($request->client);
    
    $categories = Productcategory::all(); // Fetching categories

    $descriptions = EstimateServiceAkc::where('type', 1)->distinct()->pluck('description')->toArray();
    $latestEstimate = EstimateAkc::withTrashed()->latest('id')->first();

    $estCount = $latestEstimate ? $latestEstimate->id : 0; // If no records, default to 0
    
    $estNo = "Est-" . ($estCount + 1);

    return view('content.estimate.estimate-add-akclight', compact('client', 'categories','descriptions','estNo'));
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
    ]);

    $user = Auth::user();

    try {
        // Start the transaction
        DB::beginTransaction();

        $estimate = EstimateAkc::create([
            'user_id' => $request->id,
            'project_id' => 1,
            'est_no'=> $request->est_no,
            'total_amount' => $request->total_amount,
            'grand_total' => $request->grand_total,
            'type' => 1,
            'created_by' => $user->id,
            'status' => 12,
            'discount' => $request->discount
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
            'amount' => $request->totals[$key] ?? null,
            'remarks' => $request->remarks[$key] ?? null,
            'type' => 1,
            'project_id' => 1,
            'total_amount' => $request->total_amount,
            'grand_total' => $request->grand_total,
            'discount' => $request->discount,
            'created_by' => $user->id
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

public function estimationEditAkc(Request $request,$id){
    
    $categories = Productcategory::all(); // Fetching categories

    $estimate = EstimateAkc::with(['userInfo:id,name','estServiceInfo'])->find($id);

    $descriptions = EstimateServiceAkc::where('type', 1)->distinct()->pluck('description')->toArray();

    return view('content.estimate.estimate-edit-akc', compact('categories','descriptions','estimate'));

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
        'discount' => 'nullable|numeric'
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
                    'type' => 1,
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
                    'type' => 1,
                    'project_id' => 1,
                    'total_amount' => $request->total_amount,
                    'grand_total' => $request->grand_total,
                    'discount' => $request->discount,
                    'created_by' => $user->id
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

public function estimationViewAkc(Request $request,$id){

    $numberToWords = new NumberToWords();

    $estimate = EstimateAkc::find($id);

    $groupedServices = $estimate->estServiceInfo->groupBy('category');

    $numberTransformer = $numberToWords->getNumberTransformer('en');

    $grandTotalInWords = $numberTransformer->toWords($estimate->grand_total);

    $grandTotalInWords = ucwords($grandTotalInWords);

    return view('content.estimate.estimate-view-akc', compact('estimate','grandTotalInWords','groupedServices'));

}

public function akcpdf(Request $request, $id, $type)
{
    try {
        if ($type == "estimate") {
            // Fetch estimate data with related models
            $estimate = EstimateAkc::findOrFail($id); // Use findOrFail to handle non-existent estimates
            $groupedServices = $estimate->estServiceInfo->groupBy('category');
            $numberToWords = new NumberToWords();
            $numberTransformer = $numberToWords->getNumberTransformer('en');
            $grandTotalInWords = ucwords($numberTransformer->toWords($estimate->grand_total));

            // Get the image path
            $logoPath = public_path('assets/img/icons/brands/akc_pdf.png');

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
            
                    /* Button Styling */
                    .btn-neon {
                        background-color: #611e19;
                        border: none;
                        color: #ffffff;
                        padding: 10px 20px;
                        border-radius: 5px;
                        font-weight: bold;
                        text-transform: uppercase;
                        margin-left: 10px;
                    }
            
                    .btn-neon:hover {
                        background-color: #ffffff;
                        color: #611e19;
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
            
                    .contact-info i {
                        color: #611e19;
                        margin-right: 8px;
                    }
            
                    .centered-text {
                        text-align: center;
                        color: black;
                    }
                        .contact-info svg {
    color: #611e19; /* Icon color */
    margin-right: 8px; /* Space between icon and text */
    vertical-align: middle; /* Align icon with text */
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
                        Date: ' . \Carbon\Carbon::parse($estimate->created_at)->format('d F Y') . '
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
                                      <td>' . number_format($service->rate) . '</td>
                                      <td>' . number_format($service->amount) . '</td>
                                      <td>' . $service->remarks . '</td>
                                      </tr>';
                        }
                    }
            
                    $html .= '</tbody>
                              <tfoot>
    <tr>
        <td colspan="5" class="text-end" style="text-align:right; padding-right: 10px;">Total Estimate:</td>
        <td colspan="2" style="color: black; padding-left: 10px;">' . number_format($estimate->total_amount) . '</td>
    </tr>
    <tr>
        <td colspan="5" class="text-end" style="text-align:right; padding-right: 10px; ">Discount:</td>
        <td colspan="2" style="color: black; padding-left: 10px;">' . number_format($estimate->discount) . '</td>
    </tr>
    <tr>
        <td colspan="5" class="text-end" style="text-align:right; padding-right: 10px;">Grand Total:</td>
        <td colspan="2" style="color: black; padding-left: 10px;">' . number_format($estimate->grand_total) . '</td>
    </tr>
</tfoot>

                          </table>
                          <p class="centered-text" style="font-weight:bold;">Amount in Words: ' . $grandTotalInWords . '</p>
                          <div class="divider"></div>
<div class="footer">
    <p class="contact-info">
        <!-- Phone Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="mdi mdi-phone" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92c-1.05 0-2.1-.36-3.04-1.04-.93-.67-1.89-1.58-2.62-2.72-.67-1.05-1.01-2.35-.98-3.71.02-.67.01-1.35.02-2.01 0-.46.03-.93.09-1.39C15.62 5.2 14.62 4 13.23 4H11.03c-1.57 0-2.63.8-3.38 1.64-.75.84-1.02 1.87-.94 2.91.16 1.65-.1 3.29-1.08 4.5-1.26 1.62-2.52 2.79-3.47 3.73A21.89 21.89 0 0 0 6 22c7.2 0 12.44-6.73 12.67-14.07.04-.71.02-1.42.03-2.14 0-1.64.36-2.73-1.04-3.04z"></path>
        </svg> 
        +91 80568 90077 |
        <!-- Email Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="mdi mdi-email" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 4H2c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h20c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 4l-10 6L2 8V6l10 6 10-6v2z"></path>
        </svg>
        akcsalem@gmail.com
    </p>
    <p class="contact-info">
        <!-- Map Marker Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="mdi mdi-map-marker" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 3.75 5 11 7 13 2-2 7-9.25 7-13 0-3.87-3.13-7-7-7zm0 9c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3z"></path>
        </svg>
        G-3, Palaniappa Complex, 3rd Main Road, Shivaya Nagar, Reddiyur, Salem - 636004.
    </p>
</div>
                      </body>
                      </html>';
            
                      // Load the HTML content into the PDF generator (like Dompdf or Snappy)
            $pdf = \App::make('dompdf.wrapper');
            $pdf->loadHTML($html);
            return $pdf->stream('estimate_' . $estimate->id . '.pdf'); // Stream the generated PDF to the browser
        }
    } catch (\Exception $e) {
        // Handle exceptions as needed
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


}
