<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class AccountSettingsAccount extends Controller
{
  public function index()
  {
    $roles = Role::where('type',1)->get();


    return view('content.pages.pages-account-settings-account',compact('roles'));
  }
}
