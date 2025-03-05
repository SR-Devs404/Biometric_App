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
      'mobile' => 'required|numeric',
  ]);

    $mobile = $request->mobile;

    $user = User::where('mobile_no',$mobile)->first();

    if($user){
      
    }


  }
}
