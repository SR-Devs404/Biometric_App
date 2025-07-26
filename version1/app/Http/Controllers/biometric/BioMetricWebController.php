<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Settings;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class BioMetricWebController extends Controller
{
    public function punchList(Request $request){

        $menuID = $request->id;

        $device = $request->input('device_id',0);
        $shift = $request->input('shift_id',0);
        $group = $request->input('group_id',0);
        $user = $request->input('user_id',0);  
        $statusId = $request->input('status_id', 0);  
        $filterDateRange = $request->input('filter_date_range'); 
        $search = $request->input('search');    

        $query = Punch::with(['deviceInfo','userInfo:id,name','shiftInfo:id,name'])->orderBy('id', 'desc');

        if ($device != 0) {
            $query->where('device_id', $device); 
        }

        if ($shift != 0) {
            $query->where('shift_id', $shift); 
        }

        if ($user != 0){

            $query->where('user_id', $shift);
        }

        if ($statusId != 0) {
            $query->where('c1', $statusId);
        }

        if (!empty($filterDateRange)) {

            $dates = explode(' to ', $filterDateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate = $dates[1];
    
                $query->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);

            }
        }
       

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('location', 'LIKE', "%{$search}%")
                      ->orWhere('branch', 'LIKE', "%{$search}%")
                      ->orWhere('device_ip', 'LIKE', "%{$search}%")
                      ->orWhereHas('status', function ($q) use ($search) {
                          $q->where('name', 'LIKE', "%{$search}%");
                      });
            });
        }

        $deviceList = $query->paginate(10)->appends($request->query());

        $totalCount = Device::count();

        $activeCount = Device::where('status', 1)->count();

        $inActiveCount = Device::where('status', 2)->count();


        $statusList = $this->status($menuID, [1]);

        $locations = Device::select('location')->where('status', 1)->distinct()->get();

        if(!empty($location)){
            $branches = Device::select('branch')->where('status',1)->where('location',$location)->distinct()->get();
        }
        else{
            $branches = Device::select('branch')->where('status',1)->distinct()->get();
        }

          return view('content.crm.device', compact('totalCount','activeCount','inActiveCount','deviceList','statusList','locations','branches'));

    }

}
