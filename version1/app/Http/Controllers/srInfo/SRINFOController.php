<?php

namespace App\Http\Controllers;

use App\Models\JobListSr;
use App\Models\Status;
use Illuminate\Http\Request;

class SRINFOController extends Controller
{
    
    public function jobList(Request $request){

        $jobList = JobListSr::all();

        $statusList = Status::all();

        return view('content.srinfo.joblist', compact('jobList','statusList'));

    }
}
