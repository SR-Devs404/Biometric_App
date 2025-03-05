<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;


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

    $user = User::where('mobile_no',$mobile)->first();

    if($user){
      $otp = random_int(10000, 99999);
      $user->otp = $otp;
      $user->otp_expires_at = now()->addMinutes(5);
      $user->save();

      DB::commit();

      return response()->json([
          'success' => true,
          'message' => 'OTP sent successfully!',
          'user_id' => $user->id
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
}
