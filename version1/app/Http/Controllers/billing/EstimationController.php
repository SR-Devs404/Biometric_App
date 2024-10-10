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

    $estimate = EstimateAkc::with(['userInfo:id,name','estServiceInfo'])->find($id);

    $groupedServices = $estimate->estServiceInfo->groupBy('category');

    $numberTransformer = $numberToWords->getNumberTransformer('en');

    $grandTotalInWords = $numberTransformer->toWords($estimate->grand_total);

    $grandTotalInWords = ucwords($grandTotalInWords);

    return view('content.estimate.estimate-view-akc', compact('estimate','grandTotalInWords','groupedServices'));

}

public function akcpdf(Request $request, $id, $type)
{
    if ($type == "estimate") {
        
        // Convert logo to Data URL
        $logoPath = public_path('assets/img/icons/brands/akc_pdf.png');
        
        if (!file_exists($logoPath)) {
            abort(404, 'Logo not found.');
        }
        
        // Convert image to Data URL
        $logoDataURL = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));

        // Fetch estimate details
        $estimate = EstimateAkc::with(['userInfo:id,name', 'estServiceInfo'])->find($id);
        
        if (!$estimate) {
            abort(404, 'Estimate not found.');
        }

        // Group services by category
        $groupedServices = $estimate->estServiceInfo->groupBy('category');

        // Convert grand total to words
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');
        
        if (is_numeric($estimate->grand_total)) {
          $grandTotalInWords = ucwords($numberTransformer->toWords($estimate->grand_total));
          } else {
              abort(500, 'Invalid grand total.');
          }

       // Create a new PDF instance
       $pdfOptions = new Options();
       $pdfOptions->set('isHtml5ParserEnabled', true);
       $pdfOptions->set('isPhpEnabled', true);
       
       // Instantiate Dompdf
       $pdf = new Dompdf($pdfOptions);
       
       // Load HTML content into the PDF
       $htmlContent = view('content.pdf.akc.estimate-pdf', [
           'estimate' => $estimate,
           'groupedServices' => $groupedServices,
           'grandTotalInWords' => $grandTotalInWords,
           'logo' => $logoDataURL,
       ])->render();

       // Debugging line to check rendered HTML (remove after debugging)
       // dd($htmlContent);

       // Load HTML into Dompdf
       $pdf->loadHtml($htmlContent);

       // Render the PDF
       $pdf->render();

       // Return the generated PDF as a download response
       return response()->stream(function() use ($pdf) {
           echo $pdf->output();
       }, 200, [
           'Content-Type' => 'application/pdf',
           'Content-Disposition' => 'attachment; filename="Akc-' . str_replace(' ', '_', trim($estimate->userInfo->name)) . '.pdf"',
       ]);
   }
}
public function convertImageToDataURL($imagePath)
{
    // Get the full path of the image
    $fullPath = public_path($imagePath);

    // Check if the file exists
    if (!file_exists($fullPath)) {
        return null; // or handle the error as needed
    }

    // Get the file contents
    $fileContents = file_get_contents($fullPath);

    // Get the file type
    $fileType = pathinfo($fullPath, PATHINFO_EXTENSION);

    // Encode the file contents to Base64
    $base64 = base64_encode($fileContents);

    // Create the Data URL
    return 'data:image/' . $fileType . ';base64,' . $base64;
}

}
