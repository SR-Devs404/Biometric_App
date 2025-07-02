<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\JobListSr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Helpers\NumberFormatter;
use Illuminate\Support\Facades\App;

class Analytics extends Controller
{
  public function index()
  {
    if(Auth::user()->role_id == 4){

      return redirect()->route('agreement');

    }
    else{
    $user = Auth::user();

        if($user->theme == 1){
            return view('content.dashboard.dashboard-dark');
        }
        else{
            return view('content.dashboard.dashboard');
        }

    }
  }

  public function agreement(Request $request){

    $client = Auth::user();

    $job = JobListSr::find($client->job_id);

    
    if($client->agreement == 1){
      $jobId = $job->job_id;
      $content = $job->agree_note;
    $serviceAmount = $job->service_amount;
    $productAmount = $job->order_amount;
    $totalAmount = $serviceAmount + $productAmount;

        return view('content.srinfo.agreement', compact('jobId','content','serviceAmount','productAmount','totalAmount','client','job'));
    }
    else{
        return redirect()->route('logout');
    }

  }

  public function agree(Request $request){
    try {
        DB::beginTransaction();

        $user = Auth::user();
        $job = JobListSr::find($user->job_id);
        $client = User::find($user->id);

        if ($job) {
            $job->update([
                'status' => 37,
                'agree' => 1,
                'agree_date' => Carbon::now(),
                'updated_by' => $user->id,
            ]);

            $client->update([
                'agreement' => 0,
                'job_id' => 0,
                'name' => $request->full_name,
            ]);


        }    
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Agreement Agreed!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 400);
    }

  }

  public function receipt($clientId,$jobId,$type){
    try {

        $client = User::find($clientId);
        $job = JobListSr::find($jobId);

        $html = $this->receiptPdf($client,$job);

        $pdf = App::make('dompdf.wrapper');
        $pdf->loadHTML($html);

        $fileName = sprintf('Agreement-%s-%s.pdf', $this->cleaneName($client->name), Carbon::now());

        if($type == 1){
        return $pdf->download($fileName);
        }
        else{
        return $pdf->stream($fileName);
        }

    } catch (\Exception $e) {
        return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
    }
  }

  private function receiptPdf($client, $job)
{
    $seal = public_path('assets/img/icons/brands/SR_SEAL.png');

    $serviceAmount = NumberFormatter::formatIndian($job->service_amount ?? 0);
    $productAmount = NumberFormatter::formatIndian($job->order_amount ?? 0);
    $totalAmount = NumberFormatter::formatIndian($job->total_amount ?? 0);
    $content = $job->agree_note ?? 'No additional notes.';
    $agreeDate = Carbon::parse($job->agree_date)->format('d-m-Y');

    $theme = $this->theme;

    $html = '
<html>
<head>
    <style>
        @page {
            margin: 25px 20px;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            line-height: 1.8;
            color: #333;
            background-color: #fdfdfd;
            padding: 10px;
        }
        .header {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            color: ' . $theme->primaryColor . ';
            margin-bottom: 10px;
        }
        .sub-header {
            text-align: center;
            font-size: 13px;
            color: #555;
            margin-bottom: 25px;
        }
        .section-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            color: #333;
            margin: 20px 0 15px;
            text-decoration: underline;
        }
        .agreement-note {
            border: 1px solid #999;
            padding: 18px;
            margin-bottom: 25px;
            background-color: #f4f8fc;
            border-radius: 8px;
        }
        .agreement-note p {
            margin: 6px 0;
            font-size: 14px;
        }
        .terms {
            margin-top: 20px;
            text-align: center;
        }
        .terms h4 {
            font-size: 15px;
            text-decoration: underline;
            margin-bottom: 10px;
            color: #2F4F4F;
        }
        .terms ul {
            margin: 0;
            padding-left: 20px;
        }
        .terms ul li {
            margin-bottom: 6px;
        }
        .signature-block {
            margin-top: 60px;
            text-align: center;
        }
        .sign-box {
            display: inline-block;
            width: 45%;
            vertical-align: top;
            text-align: center;
        }
        .seal {
            width: 80px;
            margin: 10px auto;
        }
        .client-name {
            margin-top: 10px;
            text-decoration: underline;
            font-weight: bold;
            font-size: 14px;
        }
        .sign-label {
            margin-top: 20px;
            font-weight: bold;
            color: #333;
        }
        .date {
            font-size: 12px;
            color: #666;
            margin-top: 2px;
        }
    </style>
</head>
<body>
    <div class="header">SR INFOSOLUTIONS</div>
    <div class="sub-header">
        No.322, Anugraha Building, LIC Colony,<br>
        Opp. New Bus Stand, Hotel Vasantham Road,<br>
        Salem, Tamilnadu - 636004
    </div>

    <div class="section-title">Job Approval Agreement - ' . $job->job_id . '</div>

    <div class="agreement-note">
        <p><b>Note:</b> ' . $content . '</p>
        <p><b>Service Amount:</b> ' . $serviceAmount . '</p>
        <p><b>Product Amount:</b> ' . $productAmount . '</p>
        <p><b>Total Amount:</b> ' . $totalAmount . '</p>
    </div>

    <div class="terms">
        <h4>Terms & Conditions</h4>
        <ul>
            <strong><li>Once you agree, the decision is final and cannot be revoked.</li>
            <li>No bargaining or price negotiations will be entertained after agreement.</li>
            <li>Any backlash or negative behavior post-agreement will not be tolerated.</li>
            <li>The service/product will commence immediately after approval.</li>
            <li>Disagreement will lead to immediate return of the request.</li></strong>
        </ul>
    </div>

    <div class="signature-block">
        <div class="sign-box">
            <div class="sign-label">For SR INFOSOLUTIONS</div>
            <img class="seal" src="' . $seal . '" alt="Seal">
            <div class="sign-label">Authorised Signatory</div>
        </div>
        <div class="sign-box">
            <div class="sign-label">For Client</div>
            <div class="client-name" style="padding-top: 20px;">' . $client->name . ' / '.$agreeDate.' </div>
            <div class="sign-label" style="padding-top: 35px;">Authorised Signatory</div>
        </div>
    </div>
</body>
</html>';

return $html;

}

  public function disagree(Request $request)
{
    try {
        DB::beginTransaction();

        $user = Auth::user();
        $job = JobListSr::find($user->job_id);
        $settings = $this->settings;
        $client = User::find($user->id);

        if ($job) {
            $job->update([
                'status' => 11,
                'updated_by' => $user->id,
            ]);

            $client->update([
                'agreement' => 0,
                'job_id' => 0,
            ]);

            if($settings->live == 1){
            $templateName = "return";
            $whatsAppResponse = $this->whatsAppMessage($job->id, $templateName, 0);

            if ($whatsAppResponse['status'] === 'error') {
                throw new \Exception($whatsAppResponse['message']);
            }
          }
        }

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Agreement Disagreed!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 400);
    }
}

  public function whatsAppMessage($id,$templateName,$mobile)
{
    try {
        $url = 'https://authkey.io/restapi/requestjson.php';
        $wabaNumber = '919385992862';  // WhatsApp Business Account number
        $apiKey = '0e6adb73cdc8063c';      // API Key

       $data = $this->whatsAppData($id,$templateName,$mobile);

        $jsonData = json_encode($data);

        // Initialize cURL session
        $ch = curl_init($url);

        // Set cURL options
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . $apiKey, // add space after 'Basic'
            'Content-Type: application/json'
        ]);

$apiResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);


        if ($apiResponse === false) {
            throw new \Exception('Request failed: ' . curl_error($ch));
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'status' => 'success',
                'message' => 'Message sent successfully.',
                'response' => json_decode($apiResponse, true)
            ];
        } else {
            throw new \Exception('Failed to send message. API Response: ' . $apiResponse);
        }
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    } finally {
        if (isset($ch)) {
            curl_close($ch);
        }
    }
}
public function whatsAppData($id,$templateName,$mobile){
 // Prepare the JSON data

 if($templateName == "return"){
    $job = JobListSr::find($id);

    if($mobile == 0){
        $mobile = $job->clientInfo->mobile_no;
    }

    $content = "We regret to inform you that your service Reference No: *[" . $job->job_id . "]* for your laptop/desktop cannot be completed due to unforeseen issues or conditions. Action Required: *Please arrange to collect your laptop/desktop as soon as possible.*";

    $data = [
        "country_code" => "91",
        "mobile" => $mobile,
        "wid" => "8501",
        "type" => "text",
        "bodyValues" => [
                    "1" => $job->clientInfo->name,
                    "2" => $content,
                ],
    ];
 }
 
return $data;

}
private function cleaneName($name){

        $cleanedName = preg_replace('/[^a-zA-Z0-9_]/', '_', $name);

        $cleanedName = preg_replace('/_+/', '_', $cleanedName);

        $cleanedName = trim($cleanedName, '_');

        return $cleanedName;

    }

    public function agreePage(Request $request){

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return view('content.authentications.agree');
    }

    public function disagreePage(Request $request){

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return view('content.authentications.disagree');
    }

    public function linkExpired(Request $request){

        return view('content.authentications.link-expired');
    }

    public function dashboardData(Request $request){

        $todayJob = $openJob = $completedJob = $deliveredJob = $approvalWaiting = $approvedJob = $returnJob = $warning = $totalService = $completedService = $notCompletedService = 0;

        try {
            $startDate = $request->start_date ?? null;
            $endDate = $request->end_date ?? null;
            
            if ($startDate && $endDate) {
                $todayJob = $this->todayJob($startDate,$endDate);
                $openJob = $this->openJob($startDate,$endDate);
                $completedJob = $this->completedJob($startDate,$endDate);
                $deliveredJob = $this->deliveredJob($startDate,$endDate);
                $approvalWaiting = $this->approvalWaiting($startDate,$endDate);
                $approvedJob = $this->approvedJob($startDate,$endDate);
                $returnJob = $this->returnJob($startDate,$endDate);
                $warning = $this->warning($startDate,$endDate);
                $totalService = $this->totalService($startDate,$endDate);
                $completedService = $this->completedService($startDate,$endDate);
                $notCompletedService = $this->notCompletedService($startDate,$endDate);

                //chart
                $dailyService = $this->dailyService($startDate,$endDate);
                $monthlyService = $this->monthlyService($startDate,$endDate);
                $yearlyService = $this->yearlyService($startDate,$endDate);
                $yearlyOpen = $this->yearlyOpen($startDate,$endDate);
                $yearlyCompleted = $this->yearlyCompleted($startDate,$endDate);
                $yearlyDeliver = $this->yearlyDeliver($startDate,$endDate);
                $yearlyReturn = $this->yearlyReturn($startDate,$endDate);
            }

        return response()->json([
            'success' => true,
            'todayJob' => $todayJob,
            'openJob' => $openJob,
            'completedJob' => $completedJob,
            'deliveredJob' => $deliveredJob,
            'approvalWaiting' => $approvalWaiting,
            'approvedJob' => $approvedJob,
            'returnJob' => $returnJob,
            'warning' => $warning,
            'totalService' => $totalService,
            'completedService' => $completedService,
            'notCompletedService' => $notCompletedService,
            'dailyService' => $dailyService, 
            'monthlyService' => $monthlyService, 
            'yearlyService' => $yearlyService,
            'yearlyOpen' => $yearlyOpen,
            'yearlyCompleted' => $yearlyCompleted,
            'yearlyDeliver' => $yearlyDeliver,
            'yearlyReturn' => $yearlyReturn,
        ],200);

    } catch (\Exception $e) {
        // Rollback the transaction on error uiuoirewruwoerwe
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }
    }

    public function todayJob($startDate,$endDate){

        $todayJob = JobListSr::whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->count();

        return $todayJob;

    }

    public function openJob($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query  = JobListSr::where('status',5);

        if ($start->diffInDays($end) >= 28) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $openJob = $query->count();

        return $openJob;

    }

    public function completedJob($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::where('status',7);

        if ($start->diffInDays($end) >= 28) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $completedJob = $query->count();


        return $completedJob;
    }

    public function deliveredJob($startDate,$endDate){

        $deliveredJob = JobListSr::whereIn('status',[8,19,34])->whereBetween('delivered_date', [$startDate, $endDate])->count();

        return $deliveredJob;

    }

    public function approvalWaiting($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::where('status',36);

        if ($start->diffInDays($end) >= 28) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $approvalWaiting = $query->count();

        return $approvalWaiting;
    }

    public function approvedJob($startDate,$endDate){


        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::where('status',37);

        // if ($start->diffInDays($end) >= 28) {
        $query->whereBetween('agree_date', [$startDate, $endDate]);
        // }

        $approvedJob = $query->count();

        return $approvedJob;

    }

    public function returnJob($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::where('status',11);

        if ($start->diffInDays($end) >= 27) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $returnJob = $query->count();


        return $returnJob;
    }

    public function warning($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::where('status',35);

        if ($start->diffInDays($end) >= 27) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $warning = $query->count();


        return $warning;
    }

    public function totalService($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::query();

        if ($start->diffInDays($end) >= 364) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $totalService = $query->count();

        return $totalService;
    }

    public function completedService($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::whereIn('status',[7,8,19,34]);

        if ($start->diffInDays($end) >= 364) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $completedService = $query->count();



        return $completedService;

    }

    public function notCompletedService($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::whereNotIn('status',[7,8,19,34]);

        if ($start->diffInDays($end) >= 364) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $notCompletedService = $query->count();



        return $notCompletedService;

    }

    public function dailyService($startDate,$endDate){

        $startDate = $startDate ? Carbon::parse($startDate)->startOfDay() : null;
    $endDate = $endDate ? Carbon::parse($endDate)->endOfDay() : null;

    // Get the current week range (Monday to Sunday)
    $currentWeekStart = Carbon::now()->startOfWeek(); // Monday 00:00:00
    $currentWeekEnd = Carbon::now()->endOfWeek();     // Sunday 23:59:59

    // Validate if the given range is exactly one full week (Monday–Sunday)
    $isFullWeek = $startDate && $endDate &&
                  $startDate->copy()->startOfWeek()->eq($startDate) &&
                  $endDate->copy()->endOfWeek()->eq($endDate);

    // If not a full week, default to the current week
    if (!$isFullWeek) {
        $startDate = $currentWeekStart;
        $endDate = $currentWeekEnd;
    }


    $dailyService = [];

    // Loop through each day in the selected range
    for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
        
        $todayJob = JobListSr::whereDate('created_at', $date)->count();


        $dailyService[] = $todayJob;
    }

    return $dailyService;

    }

    public function monthlyService($startDate,$endDate){

        $startDate = $startDate ? Carbon::parse($startDate)->startOfMonth() : Carbon::now()->startOfMonth();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfMonth() : Carbon::now()->endOfMonth();


    $weeklyService = [];
    $totalDays = $startDate->daysInMonth; // Total days in the month
    $weekDays = ceil($totalDays / 4); // Divide the month into exactly 4 weeks

    $weekStart = $startDate->copy();

    for ($i = 0; $i < 4; $i++) {
        $weekEnd = $weekStart->copy()->addDays($weekDays - 1); // Ensure equal weeks

        // Make sure the last week doesn't exceed the month
        if ($weekEnd->gt($endDate)) {
            $weekEnd = $endDate;
        }

        
        $weekService = $this->todayJob($weekStart,$weekEnd);
        $weeklyService[] = $weekService;

        // Move to the next period
        $weekStart = $weekEnd->copy()->addDay();
    }

    return $weeklyService;

    }

    public function yearlyService($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

    $monthlyRevenue = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

        // Ensure we stay within the selected date range
        if ($monthEnd->gt($endDate)) {
            $monthEnd = $endDate;
        }
        
        $monthRevenue = $this->todayJob($monthStart,$monthEnd);
        $monthlyRevenue[] = $monthRevenue;

    }

    return $monthlyRevenue;
}

public function yearlyOpen($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

    $monthlyRevenue = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

        // Ensure we stay within the selected date range
        if ($monthEnd->gt($endDate)) {
            $monthEnd = $endDate;
        }
        
        $monthRevenue = $this->openJob($monthStart,$monthEnd);
        $monthlyRevenue[] = $monthRevenue;

    }

    return $monthlyRevenue;
}

public function yearlyCompleted($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

    $monthlyRevenue = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

        // Ensure we stay within the selected date range
        if ($monthEnd->gt($endDate)) {
            $monthEnd = $endDate;
        }
        
        $monthRevenue = $this->completedJob($monthStart,$monthEnd);
        $monthlyRevenue[] = $monthRevenue;

    }

    return $monthlyRevenue;
}

public function yearlyDeliver($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

    $monthlyRevenue = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

        // Ensure we stay within the selected date range
        if ($monthEnd->gt($endDate)) {
            $monthEnd = $endDate;
        }
        
        $monthRevenue = $this->deliveredJob($monthStart,$monthEnd);
        $monthlyRevenue[] = $monthRevenue;

    }

    return $monthlyRevenue;
}

public function yearlyReturn($startDate, $endDate)
{
    $startDate = $startDate ? Carbon::parse($startDate)->startOfYear() : Carbon::now()->startOfYear();
    $endDate = $endDate ? Carbon::parse($endDate)->endOfYear() : Carbon::now()->endOfYear();

    $monthlyRevenue = [];

    for ($month = 1; $month <= 12; $month++) {
        $monthStart = Carbon::create($startDate->year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($startDate->year, $month, 1)->endOfMonth();

        // Ensure we stay within the selected date range
        if ($monthEnd->gt($endDate)) {
            $monthEnd = $endDate;
        }
        
        $monthRevenue = $this->returnJob($monthStart,$monthEnd);
        $monthlyRevenue[] = $monthRevenue;

    }

    return $monthlyRevenue;
}

public function service(Request $request)
{
    try {
        $startYear = $request->startYear;
        $endYear = $request->endYear;

        // Prepare an array to hold the profits for each year
        $profits = [];

        // Loop through each year in the range
        for ($year = $startYear; $year <= $endYear; $year++) {
            $startDate = "{$year}-01-01 00:00:00"; // First day of the year
            $endDate = "{$year}-12-31 23:59:59";   // Last day of the year

            // Fetch the profit for this year using the companyProfit method
            $profit = $this->todayJob($startDate, $endDate);

            // Store the result in the profits array
            $profits[] = [
                'year' => $year,
                'profit' => $profit,
            ];
        }

        // Return the profit data as JSON
        return response()->json([
            'success' => true,
            'data' => $profits
        ], 200);

    } catch (\Exception $e) {
        // If there's an error, return an error response with status 400
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 400);
    }
}

public function cardData(Request $request){

    $type = $request->input('type');
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');

    
    if($type == "all"){

        $jobs = $this->todayJobData($startDate,$endDate);

    }
    elseif($type == "open"){
        $jobs = $this->openJobData($startDate,$endDate);
    }
    elseif($type == "completed"){
        $jobs = $this->completedJobData($startDate,$endDate);
    }
    elseif($type == "delivered"){
        $jobs = $this->deliveredJobData($startDate,$endDate);
    }
    elseif($type == "waiting"){
        $jobs = $this->approvalWaitingData($startDate,$endDate);
    }
    elseif($type == "approved"){
        $jobs = $this->approvedJobData($startDate,$endDate);
    }
    elseif($type == "return"){
        $jobs = $this->returnJobData($startDate,$endDate);
    }
    elseif($type == "warning"){
        $jobs = $this->warningData($startDate,$endDate);
    }
    elseif($type == "total_service"){
        $jobs = $this->totalServiceData($startDate,$endDate);
    }
    elseif($type == "completed_service"){
        $jobs = $this->completedServiceData($startDate,$endDate);
    }
    elseif($type == "not_completed_service"){
        $jobs = $this->notCompletedServiceData($startDate,$endDate);
    }
    return response()->json($jobs);

}

public function todayJobData($startDate,$endDate){

        $todayJob = JobListSr::with(['statusInfo','clientInfo'])->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])->get();

        return $todayJob;

    }

    public function openJobData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query  = JobListSr::with(['statusInfo','clientInfo'])->where('status',5);

        if ($start->diffInDays($end) >= 28) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $openJob = $query->get();

        return $openJob;

    }

    public function completedJobData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo'])->where('status',7);

        if ($start->diffInDays($end) >= 28) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $completedJob = $query->get();


        return $completedJob;
    }

    public function deliveredJobData($startDate,$endDate){

        $deliveredJob = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereIn('status',[8,19,34])->whereBetween('delivered_date', [$startDate, $endDate])->get();

        return $deliveredJob;

    }

    public function approvalWaitingData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->where('status',36);

        if ($start->diffInDays($end) >= 28) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $approvalWaiting = $query->get();

        return $approvalWaiting;
    }


public function approvedJobData($startDate,$endDate){


        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->where('status',37);

        // if ($start->diffInDays($end) >= 28) {
        $query->whereBetween('agree_date', [$startDate, $endDate]);
        // }

        $approvedJob = $query->get();

        return $approvedJob;

    }

    public function returnJobData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->where('status',11);

        if ($start->diffInDays($end) >= 27) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $returnJob = $query->count();


        return $returnJob;
    }

    public function warningData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->where('status',35);

        if ($start->diffInDays($end) >= 27) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $warning = $query->get();


        return $warning;
    }

    public function totalServiceData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::query();

        if ($start->diffInDays($end) >= 364) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $totalService = $query->with(['statusInfo','clientInfo:id,name,mobile_no'])->get();

        return $totalService;
    }

    public function completedServiceData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereIn('status',[7,8,19,34]);

        if ($start->diffInDays($end) >= 364) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $completedService = $query->get();



        return $completedService;

    }

    public function notCompletedServiceData($startDate,$endDate){

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $query = JobListSr::with(['statusInfo','clientInfo:id,name,mobile_no'])->whereNotIn('status',[7,8,19,34]);

        if ($start->diffInDays($end) >= 364) {
        $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }

        $notCompletedService = $query->get();



        return $notCompletedService;

    }


}
