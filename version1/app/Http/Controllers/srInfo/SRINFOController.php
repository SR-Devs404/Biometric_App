<?php

namespace App\Http\Controllers\srinfo;
use App\Http\Controllers\Controller;
use App\Models\JobListSr;
use Illuminate\Http\Request;
use App\Models\CommonData;
use App\Models\Menu;
use App\Models\Role;
use App\Models\Status;
use App\Models\User;
use App\Models\Technology;
use App\Models\TechnologyRole;
use App\Models\Tenant;
use App\Models\Groupname;
use App\Models\BankDetails;
use App\Models\EstimateAkc;
use App\Models\EstimateServiceAkc;
use App\Models\InvoiceAkc;
use App\Models\InvoiceServiceAkc;
use App\Models\Productcategory;
use App\Models\Template;
use App\Models\SelectSr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use NumberToWords\NumberToWords;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\App;
use App\Helpers\IndianNumberTransformer;
use App\Helpers\NumberFormatter;

class SRINFOController extends Controller
{
    
    public function jobList(Request $request){

        $jobList = JobListSr::paginate(10);

        $statusList = Status::all();

        $clientList = User::where('type',1)->get();

        return view('content.srinfo.joblist', compact('jobList','statusList','clientList'));

    }

    public function selectList(Request $request){

        $slectList = SelectSr::paginate(10);

        $serviceTypes = SelectSr::where('type',3)->get();

        $brands = SelectSr::where('type',4)->get();

        return view('content.srinfo.select', compact('slectList','serviceTypes','brands'));
    }
}
