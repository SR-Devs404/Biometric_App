<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class ForgotPasswordBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-mobile-number');
    
  }

  public function sendOTP(Request $request){

    $request->validate([
      'mobile' => 'required|numeric|digits:10', // Ensures exactly 10-digit number
  ]);

  try {
    DB::beginTransaction();

    $mobile = $request->mobile;

    $settings = $this->settings;


    $user = User::where('mobile_no',$mobile)->first();

    if($user){
      $otp = random_int(10000, 99999);
      $user->otp = $otp;
      $user->otp_expires_at = now()->addMinutes(5);
      $user->save();

      $id = $user->id;
      $templateName ="auth_send";

      if($settings->live == 1){
            $whatsAppResponse = $this->whatsAppMessage($id,$templateName);

            if ($whatsAppResponse['status'] === 'error') {
                throw new \Exception($whatsAppResponse['message']);
            }
        }
        

      DB::commit();

      return response()->json([
          'success' => true,
          'message' => 'OTP sent successfully!',
          'user_id' => $id
      ], 200);

    }
    else{
      return response()->json(['success' => false, 'message' => 'Please enter registered number'], 400);

    }

  } catch (\Exception $e) {
    if (DB::transactionLevel() > 0) {
        DB::rollBack();
    }
    return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
}


}

public function resendOTP(Request $request){

    $request->validate([
        'user_id' => 'required|integer',
    ]);

    try {
      DB::beginTransaction();
  
      $userID = $request->user_id;

      $settings = $this->settings;
  
      $user = User::find($userID);
  
      if($user){
        $otp = random_int(10000, 99999);
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();
  
        $id = $user->id;
        $templateName ="auth_send";

        if($settings->live == 1){
            $whatsAppResponse = $this->whatsAppMessage($id,$templateName);

            if ($whatsAppResponse['status'] === 'error') {
                throw new \Exception($whatsAppResponse['message']);
            }
        }
        
        DB::commit();
  
        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully!',
        ], 200);
  
      }
      else{
        return response()->json(['success' => false, 'message' => 'Something went wrong'], 400);
  
      }
  
    } catch (\Exception $e) {
      if (DB::transactionLevel() > 0) {
          DB::rollBack();
      }
      return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
  }
}

public function authOTP(Request $request, $userID, $otp)
{
    if ($otp === "no") {
        $otp1 = $otp2 = $otp3 = $otp4 = $otp5 = null;
    } else {
        $digits = str_split((string) $otp);
        $otp1 = $digits[0] ?? null;
        $otp2 = $digits[1] ?? null;
        $otp3 = $digits[2] ?? null;
        $otp4 = $digits[3] ?? null;
        $otp5 = $digits[4] ?? null;
    }

    $user = User::find($userID);

    $otpExpiresAt = $user->otp_expires_at; // This returns the date in UTC ISO format
    $currentTime = now();
    // Detect if the link was opened from WhatsApp

    return view('content.authentications.auth-forgot-password-basic', compact('userID', 'otp1', 'otp2', 'otp3', 'otp4', 'otp5','otpExpiresAt','currentTime'));
}


public function verifyOTP(Request $request)
{
    // Validate the input OTP fields
    $request->validate([
        'user_id' => 'required|integer',
        'otp1' => 'required|string',
        'otp2' => 'required|string',
        'otp3' => 'required|string',
        'otp4' => 'required|string',
        'otp5' => 'required|string',
    ]);

    // Concatenate the OTP digits from the request
    $otp = (int)($request->otp1 . $request->otp2 . $request->otp3 . $request->otp4 . $request->otp5);

    // Retrieve the user by ID
    $user = User::find($request->user_id);

    // Check if the user exists and the OTP matches
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'User not found'], 404);
    }

    // Check if the OTP has expired
    if ($user->otp_expires_at && now()->greaterThan($user->otp_expires_at)) {
        return response()->json(['success' => false, 'message' => 'OTP has expired'], 400);
    }

    // Verify if the OTP matches
    if ($user->otp == $otp) {
        // OTP is correct
        return response()->json(['success' => true, 'message' => 'OTP verified successfully'], 200);
    } else {
        // OTP is incorrect
        return response()->json(['success' => false,'message' => 'Invalid OTP'], 400);
    }
}

public function newPassword(Request $request,$userID){

    return view('content.authentications.auth-new-password',compact('userID'));
}

public function changePassword(Request $request){
    $request->validate([
        'confirm_password' => 'required|string',
        'user_id' => 'required|integer',
    ]);

    try {
        DB::beginTransaction();
    
    $userID = $request->user_id;
    $password = $request->confirm_password;

    $user = User::find($userID);

    if($user){
        $user->password = Hash::make($password);
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

     DB::commit();
  
        return response()->json([
            'success' => true,
            'message' => 'Password Changed Successfully',
        ], 200);
  
      }
      else{
        return response()->json(['success' => false, 'message' => 'Something went wrong'], 400);
  
      }

        } catch (\Exception $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
        }

}

public function tabClose(Request $request){
    return view('content.authentications.auth-close-tab');

}


  public function whatsAppMessage($id,$templateName)
{
    try {
        $url = 'https://api.dovesoft.io/REST/directApi/message';
        $wabaNumber = '917904347400';  // WhatsApp Business Account number
        $apiKey = '388b3515daXX';      // API Key

       $data = $this->whatsAppData($id,$templateName);

        $jsonData = json_encode($data);

        // Initialize cURL session
        $ch = curl_init($url);

        // Set cURL options
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'wabaNumber: ' . $wabaNumber,
            'Key: ' . $apiKey
        ]);

        $apiResponse = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Check for cURL errors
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

public function whatsAppData($id,$templateName){
  // Prepare the JSON data
  
  if($templateName == "auth_send"){
 
     $user = User::find($id);

     $link = env('OTP_URL').$id."/".$user->otp;
 
     $data = [
         "to" => '91'.$user->mobile_no,
         "type" => "template",
         "template" => [
             "language" => [
                 "policy" => "deterministic",
                 "code" => "en"
             ],
             "name" => $templateName,
             "components" => [
                 [
                     "type" => "body",
                     "parameters" => [
                         [
                             "type" => "text",
                             "text" => $user->name
                         ],
                         [
                             "type" => "text",
                             "text" => $user->otp
                         ],
                         [
                            "type" => "text",
                            "text" => $link
                        ]
                     ]
                 ]
             ]
         ]
     ];
  }

 return $data;
 
 }
 

}
