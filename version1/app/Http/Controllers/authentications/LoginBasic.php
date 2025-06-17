<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;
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

    $currentHour = now()->format('H');
    $currentDay = now()->format('l');

    // Determine the tenant based on the request URL
    $host = $request->getHost();
    $tenant = Tenant::where('url', $host)->first();

    // Prepare credentials for authentication
    $credentials = [
        filter_var($request->input('email-username'), FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile_no' => $request->input('email-username'),
        'password' => $request->input('password'),
    ];

    if (Auth::attempt($credentials)) {
        // Check login time restriction for users who are not role_id = 1
        if (($currentDay === 'Sunday' || $currentHour < 10 || $currentHour >= 20) && Auth::user()->role_id != 1) {
            Auth::logout(); // Logout the user
            if($currentDay === 'Sunday'){
                return response()->json(['success' => false, 'message' => 'Login allowed only on Working Days.'], 400);
            }
            else{
                return response()->json(['success' => false, 'message' => 'Login allowed only between 10 AM and 8 PM.'], 400);
            }
        }

        $request->session()->regenerate();
        return response()->json(['success' => true, 'message' => 'Login Successful!'], 200);
    }

    return response()->json(['success' => false, 'message' => 'Incorrect Username or Password'], 400);
}



private function setTenantConnection($tenant)
    {
        // Dynamically configure the tenant's database connection
        config([
            'database.connections.tenant' => [
                'driver'    => 'mysql',
                'host'      => $tenant->database_host,
                'database'  => $tenant->database_name,
                'username'  => $tenant->database_username,
                'password'  => $tenant->database_password,
                'charset'   => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix'    => '',
                'strict'    => true,
                'engine'    => null,
            ],
        ]);

        // Reconnect to the tenant's database
        DB::purge('tenant');
        DB::reconnect('tenant');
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
