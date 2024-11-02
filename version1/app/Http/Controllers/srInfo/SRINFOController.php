<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use App\Models\JobListSr;
use App\Models\Status;
use Illuminate\Http\Request;

class SRINFOController extends Controller
{
    
    public function jobList(Request $request){

        $jobList = JobListSr::paginate(10);

        $statusList = Status::all();

        return view('content.srinfo.joblist', compact('jobList','statusList'));

    }
}
