<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaptopDetails;
use App\Models\LaptopSr;
use App\Models\Status;
use App\Models\Productcategory;

class LaptopController extends Controller
{
    //
    public function laptopEntry(){

        $entryList = LaptopSr::with(['statusInfo','userInfo:id,name','updatedByInfo:id,name','categoryInfo:id,name','gstInfo:id,name'])->paginate(10);

    $productCategory = Productcategory::all();
    $statusList = Status::all();
   


    return view('content.srinfo.laptopEntry', compact('entryList','productCategory','statusList'));

    
    
    }
}
