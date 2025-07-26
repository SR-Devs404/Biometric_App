<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Punch;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Group;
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
    public function punchList(Request $request)
{
    $menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $user = $request->input('user_id', 0);
    $statusId = $request->input('status_id', 2);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    // ✅ Ensure default values for start and end date to prevent "undefined variable"
    $startDate = Carbon::today()->toDateString();
    $endDate = Carbon::today()->toDateString();

    $deviceQuery = Device::query();
    $userQuery = Employee::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $todayPunchQuery = Punch::query();

    $query = Punch::with(['deviceInfo', 'userInfo:id,name', 'shiftInfo'])->orderBy('id', 'desc');

    if ($device != 0) {
        $query->where('device_id', $device);
        $userQuery->where('device_id', $device);
        $todayPunchQuery->where('device_id', $device);
    }

    if ($shift != 0) {
        $query->where('shift_id', $shift);
        $userQuery->where('shift_id', $shift);
        $todayPunchQuery->where('shift_id', $shift);
    }

    if ($group != 0) {
        $userIDs = Employee::where('group_id', $group)->pluck('id')->toArray();
        $query->whereIn('user_id', $userIDs);
        $userQuery->whereIn('id', $userIDs);
        $todayPunchQuery->whereIn('user_id', $userIDs);
    }

    if ($user != 0) {
        $query->where('user_id', $user);
        $userQuery->where('id', $user);
        $todayPunchQuery->where('user_id', $user);
    }

    if ($statusId != 2) {
        $query->where('c1', $statusId);
        $todayPunchQuery->where('c1', $statusId);
    }

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
            $todayPunchQuery->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
        }
    } else {
        $todayPunchQuery->whereDate('punch_date', $startDate);
    }

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('c2', 'LIKE', "%{$search}%")
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('shiftInfo', function ($q) use ($search) {
                    $q->where('shift', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('deviceInfo', function ($q) use ($search) {
                    $q->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
        });
    }

    $punchList = $query->paginate(10)->appends($request->query());

    $totalPunch = Punch::count();
    $todayPunch = $todayPunchQuery->count();

    $devices = $deviceQuery->where('status', 1)->get();
    $users = $userQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();

    // ✅ Count IN/OUT users based on their last punch
    $inCount = 0;
    $outCount = 0;

    foreach ($users as $emp) {
        $lastPunch = Punch::where('user_id', $emp->id)
            ->when(!empty($filterDateRange), function ($q) use ($startDate, $endDate) {
                $q->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
            }, function ($q) use ($startDate) {
                $q->whereDate('punch_date', $startDate);
            })
            ->orderBy('punch_date', 'desc')
            ->first();

        if ($lastPunch) {
            if ($lastPunch->c1 == 1) {
                $inCount++;
            } elseif ($lastPunch->c1 == 0) {
                $outCount++;
            }
        }
    }

    return view('content.biometric.punch', compact(
        'punchList',
        'totalPunch',
        'todayPunch',
        'devices',
        'users',
        'shifts',
        'groups',
        'inCount',
        'outCount'
    ));
}

public function employeeList(Request $request){
$menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $statusId = $request->input('status_id', 0);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $startDate = Carbon::today()->toDateString();
    $endDate = Carbon::today()->toDateString();

    $deviceQuery = Device::query();
    $userQuery = Employee::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $todayPunchQuery = Punch::query();

    $query = Punch::with(['deviceInfo', 'userInfo:id,name', 'shiftInfo'])->orderBy('id', 'desc');

    if ($device != 0) {
        $query->where('device_id', $device);
        $userQuery->where('device_id', $device);
        $todayPunchQuery->where('device_id', $device);
    }

    if ($shift != 0) {
        $query->where('shift_id', $shift);
        $userQuery->where('shift_id', $shift);
        $todayPunchQuery->where('shift_id', $shift);
    }

    if ($group != 0) {
        $userIDs = Employee::where('group_id', $group)->pluck('id')->toArray();
        $query->whereIn('user_id', $userIDs);
        $userQuery->whereIn('id', $userIDs);
        $todayPunchQuery->whereIn('user_id', $userIDs);
    }

    if ($user != 0) {
        $query->where('user_id', $user);
        $userQuery->where('id', $user);
        $todayPunchQuery->where('user_id', $user);
    }

    if ($statusId != 2) {
        $query->where('c1', $statusId);
        $todayPunchQuery->where('c1', $statusId);
    }

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
            $todayPunchQuery->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
        }
    } else {
        $todayPunchQuery->whereDate('punch_date', $startDate);
    }

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('c2', 'LIKE', "%{$search}%")
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('shiftInfo', function ($q) use ($search) {
                    $q->where('shift', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('deviceInfo', function ($q) use ($search) {
                    $q->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
        });
    }

    $punchList = $query->paginate(10)->appends($request->query());

    $totalPunch = Punch::count();
    $todayPunch = $todayPunchQuery->count();

    $devices = $deviceQuery->where('status', 1)->get();
    $users = $userQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();

    // ✅ Count IN/OUT users based on their last punch
    $inCount = 0;
    $outCount = 0;

    foreach ($users as $emp) {
        $lastPunch = Punch::where('user_id', $emp->id)
            ->when(!empty($filterDateRange), function ($q) use ($startDate, $endDate) {
                $q->whereBetween(DB::raw('DATE(punch_date)'), [$startDate, $endDate]);
            }, function ($q) use ($startDate) {
                $q->whereDate('punch_date', $startDate);
            })
            ->orderBy('punch_date', 'desc')
            ->first();

        if ($lastPunch) {
            if ($lastPunch->c1 == 1) {
                $inCount++;
            } elseif ($lastPunch->c1 == 0) {
                $outCount++;
            }
        }
    }

    return view('content.biometric.punch', compact(
        'punchList',
        'totalPunch',
        'todayPunch',
        'devices',
        'users',
        'shifts',
        'groups',
        'inCount',
        'outCount'
    ));
}

}
