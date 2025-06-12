<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\JobListSr;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Analytics extends Controller
{
  public function index()
  {
    if(Auth::user()->role_id == 4){

      return redirect()->route('agreement');

    }
    else{
    return view('content.dashboard.dashboards-analytics');

    }
  }

  public function agreement(Request $request){

    $client = Auth::user();

    $content = $client->agreement_note;

    $job = JobListSr::find($client->job_id);

    
    if($client->agreement == 1){
      $jobId = $job->job_id;
    $serviceAmount = $job->service_amount;
    $productAmount = $job->orderAmount;
    $totalAmount = $serviceAmount + $productAmount;

        return view('content.srinfo.agreement', compact('jobId','content','serviceAmount','productAmount','totalAmount'));
    }
    else{
        return redirect()->route('logout');
    }

  }

  public function agree(Request $request){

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
}
