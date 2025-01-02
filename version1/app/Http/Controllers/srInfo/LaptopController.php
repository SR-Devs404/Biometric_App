<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaptopDetails;
use App\Models\LaptopSr;
use App\Models\Status;

class LaptopController extends Controller
{
    //
    public function laptopList(){

       
       $entryList = LaptopSr::all();
        return view('content.srinfo.laptopList', compact('entryList'));
    
    }
}
