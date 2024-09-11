<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;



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

    // Determine the tenant based on the request URL
    $host = $request->getHost();
    $tenant = Tenant::where('url', $host)->first();

    //if ($tenant) {
        // Set the tenant database connection
       // $this->setTenantConnection($tenant);

        // Prepare credentials for authentication
        $credentials = [
            filter_var($request->input('email-username'), FILTER_VALIDATE_EMAIL) ? 'email' : 'name' => $request->input('email-username'),
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json(['success' => true, 'message' => 'Login Successful!'], 200);
        }
   // }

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

        return redirect('/auth/login-basic');
    }
}
