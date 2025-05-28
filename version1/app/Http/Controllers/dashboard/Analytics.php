<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\JobListSr;
use Illuminate\Contracts\Queue\Job;
use Illuminate\Support\Facades\Auth;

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

    $serviceAmount = $job->service_amount;
    $productAmount = $job->orderAmount;
    $totalAmount = $serviceAmount + $productAmount;

        return view('content.srinfo.agreement', compact('content','serviceAmount','productAmount','totalAmount'));
  }
}
