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
    
    $user = Auth::user();

            return view('content.dashboard.dashboards-analytics');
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

private function cleaneName($name){

        $cleanedName = preg_replace('/[^a-zA-Z0-9_]/', '_', $name);

        $cleanedName = preg_replace('/_+/', '_', $cleanedName);

        $cleanedName = trim($cleanedName, '_');

        return $cleanedName;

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

    
}
