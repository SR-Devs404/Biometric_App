<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-register-basic');
  }

  public function register(Request $request)
{
    // Validate the user input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required',
        'terms' => 'accepted' // Ensure terms and conditions are accepted
    ]);

    // Generate a random password if needed
    $password = $request->password;

    // Create the user with the provided password
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($password),
    ]);

    if ($user) {
        // Redirect to the login page with a success message
        return redirect()->route('auth-login-basic')->with('alert-success', 'Registration successful.');
    } else {
        // Redirect back with an error message
        return redirect()->back()->with('alert-danger', 'Registration failed. Please try again.')->withInput();
    }
}

}
