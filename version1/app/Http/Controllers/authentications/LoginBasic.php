<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\URL;



class LoginBasic extends Controller
{
  public function index()
  {

    return view('content.authentications.auth-login-basic');
  }

  public function login(Request $request)
{
    $request->validate([
        'email-username' => 'required|string',
        'password' => 'required|string',
    ]);

    // Determine whether input is email or mobile number
    $loginField = filter_var($request->input('email-username'), FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile_no';

    // Prepare credentials with status check
    $credentials = [
        $loginField => $request->input('email-username'),
        'password' => $request->input('password'),
        'status' => 1, // Only allow users with status = 1
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return response()->json(['success' => true, 'message' => 'Login Successful!'], 200);
    }

    return response()->json(['success' => false, 'message' => 'Incorrect Username, Password or Inactive Account'], 400);
}


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function magicLogin(Request $request)
{
    if (! $request->hasValidSignature()) {
        return redirect('/link-expired');
    }

    $user = User::where('mobile_no', $request->mobile_no)->first();

    if (! $user) {
        return redirect('/link-expired');
    }

    if($user->agreement == 0){
        return redirect('/link-expired');
    }

    Auth::login($user);
    return redirect('/dashboard'); // or wherever your dashboard is
}
}
