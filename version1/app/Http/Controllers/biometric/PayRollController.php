<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Group;
use App\Models\Leave;
use App\Models\LeaveDays;
use App\Models\User;
use App\Models\PayRoll;
use App\Models\PayRollItems;
use App\Models\Role;
use App\Models\Shift;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Shmop;

class PayRollController extends Controller
{
    public function payRollList(Request $request){

        $menuID = $request->id;

    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $query = PayRoll::with(['createdByInfo:id,name', 'updatedByInfo:id,name', 'prItemInfo'])->orderBy('id', 'desc');

    if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->where(function($q) use ($startDate, $endDate) {
                $q->whereBetween('pr_from', [$startDate, $endDate])
                ->orWhereBetween('pr_to', [$startDate, $endDate])
                ->orWhere(function($q2) use ($startDate, $endDate) {
                    $q2->where('pr_from', '<=', $startDate)
                        ->where('pr_to', '>=', $endDate);
                });
            });
        }
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('pr_no', 'LIKE', "%{$search}%");
        });
    }

    $payRollList = $query->paginate(10)->appends($request->query());

    $count = PayRoll::count();

    $lastId = PayRoll::latest('id')->value('id') ?? 0;


    $prNo = "PR-" . ($count + 1);
    
    return view('content.payroll.payroll', compact(
        'payRollList',
        'menuID',
        'prNo',
        'lastId'
    ));

    }

    public function payRollCreation(Request $request)
{
    $request->validate([
        'pr_no'   => 'required|string',
        'pr_date' => 'required|string',
    ]); 

    try {
        DB::beginTransaction();

        // -------------------------------
        // 1. Extract Payroll Period
        // -------------------------------
        $dateRange = $request->pr_date;
        $startDate = $endDate = null;

        if (!empty($dateRange)) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $startDate = $dates[0];
                $endDate   = $dates[1];
            }
        }    

        // -------------------------------
        // 2. Create PayRoll master record
        // -------------------------------
        $payRoll = PayRoll::create([
            'pr_no'      => $request->pr_no, 
            'pr_from'    => $startDate,
            'pr_to'      => $endDate,
            'created_by' => Auth::id(),
        ]);

        // -------------------------------
        // 3. Aggregate Attendance Data
        // -------------------------------
        $attendance = Attendance::select(
                'user_id','device_id','group_id','shift_id',
                DB::raw("SUM(day) as p_days"),
                DB::raw("SEC_TO_TIME(SUM(CASE WHEN extra_day = 0 THEN TIME_TO_SEC(work_time) ELSE 0 END)) as workHours"),
                DB::raw("SEC_TO_TIME(SUM(CASE WHEN extra_day = 0 THEN TIME_TO_SEC(out_side_work) ELSE 0 END)) as outSideWork"),
                DB::raw("SEC_TO_TIME(SUM(CASE WHEN extra_day = 1 THEN TIME_TO_SEC(work_time) ELSE 0 END)) as extraDay"),
                DB::raw("SEC_TO_TIME(SUM(CASE WHEN extra_day = 1 THEN TIME_TO_SEC(out_side_work) ELSE 0 END)) as edOutSideWork"),
                DB::raw("SEC_TO_TIME(SUM(CASE WHEN status = 13 THEN TIME_TO_SEC(over_time) ELSE 0 END)) as overTime")
            )
            ->whereBetween('att_date', [$startDate, $endDate])
            ->groupBy('user_id','device_id','group_id','shift_id')
            ->get()
            ->map(function($row) {
                $workHours     = strtotime("1970-01-01 $row->workHours UTC") - strtotime("1970-01-01 00:00:00 UTC");
                $outSideWork   = strtotime("1970-01-01 $row->outSideWork UTC") - strtotime("1970-01-01 00:00:00 UTC");
                $extraDay      = strtotime("1970-01-01 $row->extraDay UTC") - strtotime("1970-01-01 00:00:00 UTC");
                $edOutSideWork = strtotime("1970-01-01 $row->edOutSideWork UTC") - strtotime("1970-01-01 00:00:00 UTC");

                $row->totalWorkHours     = gmdate("H:i:s", $workHours + $outSideWork);
                $row->totalExtraDayHours = gmdate("H:i:s", $extraDay + $edOutSideWork);

                return $row;
            });

        // -------------------------------
        // 4. Loop employees & Calculate Salary
        // -------------------------------
        foreach ($attendance as $att) {
            $user  = Employee::find($att->user_id);
            $shift = Shift::find($att->shift_id);

            if (!$user || !$shift) {
                continue;
            }

            // -------------------------------
            // Leave Logic
            // -------------------------------
            $leaveDaysCount = 0;
            $leave = Leave::where('device_id', $att->device_id)
                        ->where('group_id', $att->group_id)
                        ->where('shift_id', $att->shift_id)
                        ->first();

            if ($leave) {
                $leaveDays = LeaveDays::where('leave_id', $leave->id)->get();
                foreach ($leaveDays as $ld) {
                    $leaveDate = Carbon::createFromDate($ld->year, $ld->month, $ld->day);
                    if ($leaveDate->between(Carbon::parse($startDate), Carbon::parse($endDate))) {
                        $leaveDaysCount++;
                    }
                }
            }

            // Total days in payroll range
            $totalPeriodDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;

            // Work days = total days - leave days
            $workDays = $totalPeriodDays - $leaveDaysCount;

            // -------------------------------
            // Helper: HH:MM:SS → decimal hours
            // -------------------------------
            $toHours = function($time) {
                if (!$time) return 0;
                list($h, $m, $s) = explode(':', $time);
                return ($h * 3600 + $m * 60 + $s) / 3600;
            };

            // Shift work hours (per day)
            $shiftWorkHours   = $toHours($shift->total_work_hours); 
            $totalContractHrs = $workDays * $shiftWorkHours;

            // Per hour salary
            $perHourSalary = $totalContractHrs > 0 
                ? $user->base_salary / $totalContractHrs 
                : 0;

            // Convert attendance hours
            $workHours     = $toHours($att->totalWorkHours);     
            $extraDayHours = $toHours($att->totalExtraDayHours); 
            $overTimeHours = $toHours($att->overTime);           

            // -------------------------------
            // Earnings
            // -------------------------------
            $basePay     = $perHourSalary * $workHours;
            $extraDayPay = $extraDayHours * $user->ed_rate;
            $otPay       = $overTimeHours * $user->ot_rate;
            $grossSalary = $basePay + $extraDayPay + $otPay;

            // -------------------------------
            // Deductions
            // -------------------------------
            $pfAmount  = ($grossSalary * $user->pf) / 100;
            $esiAmount = ($grossSalary * $user->esi) / 100;
            $ptAmount  = ($grossSalary * $user->pt) / 100;
            $tdsAmount = ($grossSalary * $user->tds) / 100;

            $totalDeductions = $pfAmount + $esiAmount + $ptAmount + $tdsAmount;
            $netSalary       = $grossSalary - $totalDeductions;

            // -------------------------------
            // Save PayRollItems
            // -------------------------------
            PayRollItems::create([
                'pr_id'            => $payRoll->id,
                'user_id'          => $att->user_id,
                'base_amount'      => round($basePay, 2),
                'pf_amount'        => round($pfAmount, 2),
                'esi_amount'       => round($esiAmount, 2),
                'pt_amount'        => round($ptAmount, 2),
                'tds_amount'       => round($tdsAmount, 2),
                'ot_amount'        => round($otPay, 2),
                'ed_amount'        => round($extraDayPay, 2),
                'total_amount'     => round($grossSalary, 2),
                'deduction_amount' => round($totalDeductions, 2),
                'net_amount'       => round($netSalary, 2),
                'total_days'       => $workDays,
                'u_total_days'     => $att->p_days,
                'leave_days'       => $leaveDaysCount,
                'created_by'       => Auth::id(),
                'updated_by'       => Auth::id(),
            ]);
        }

        // -------------------------------
        // 5. Final Payroll Update
        // -------------------------------
        $totalPayrollAmount = PayRollItems::where('pr_id', $payRoll->id)->sum('net_amount');

        $payRoll->update([
            'pr_amount'  => $totalPayrollAmount,
            'updated_by' => Auth::id(),
        ]);

        DB::commit();

        return response()->json(['success' => true, 'message' => 'PayRoll Generated Successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function payRollNoteUpdate(Request $request){
    $request->validate([
        'id' => 'required|integer',      
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();

        $id = $request->id;

        $payRoll = PayRoll::find($id);

        if($payRoll){
            $payRoll->note = $request->note;
            $payRoll->updated_by = $user->id;
            $payRoll->save();
        }

        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'Note updated successfully!'], 200);

    } catch (\Exception $e) {
        // Rollback the transaction on error
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 400);
    }

}

public function payrollItemList(Request $request){
$menuID = $request->id;

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $userID = $request->input('user_id', 0);
    $department = $request->input('department_id', 0);
    $statusId = $request->input('status_id', 0);
    $page = $request->input('pageNo', 10);
    $filterDateRange = $request->input('filter_date_range');
    $search = $request->input('search');

    $deviceQuery = Device::query();
    $shiftQuery = Shift::query();
    $groupQuery = Group::query();
    $roleQuery = Role::query();
    $departmentQuery = Department::query();

    $daysInMonth = 0;
    $leaveDayQuery = LeaveDays::query(); 

    $query = Attendance::with(['statusInfo','deviceInfo','shiftInfo','roleInfo','groupInfo','departmentInfo','userInfo','updatedByInfo:id,name'])->orderBy('id', 'desc');

    if ($device != 0) {
        $query->where('device_id', $device);
        
    }

    if ($shift != 0) {
        $query->where('shift_id', $shift);   
    }

    if($role != 0){
        $query->where('role_id', $role); 
    
    }

    if ($group != 0) {
        $query->where('group_id', $group);
        
    }

    if ($userID != 0) {
        $query->where('user_id', $userID);
    }

    if ($department != 0) {
        $query->where('department_id', $department);
    }

    
    if ($statusId != 0) {
        $query->where('status', $statusId);
    }

    if (!empty($filterDateRange)) {
    $months = [];
    $years = [];
    $dates = explode(' to ', $filterDateRange);

    if (count($dates) == 2) {
        $startDate = $dates[0];
        $endDate = $dates[1];

        $startDate1 = Carbon::parse($startDate)->startOfMonth();
        $endDate1 = Carbon::parse($endDate)->startOfMonth();

        $startDate2 = Carbon::parse($startDate);
        $endDate2 = Carbon::parse($endDate);

        while ($startDate1 <= $endDate1) {
            $month = (int) $startDate1->format('n'); // 1–12
            $year = (int) $startDate1->format('Y');

            if (!in_array($month, $months)) {
                $months[] = $month;
            }

            if (!in_array($year, $years)) {
                $years[] = $year;
            }

            $startDate1->addMonth();
        }



        $query->whereBetween("att_date", [$startDate, $endDate]);

        $daysInMonth = $startDate2->diffInDays($endDate2) + 1;

        $leaveCount = $leaveDayQuery
            ->whereIn('month', $months)
            ->whereIn('year', $years);
    }
}

    else{
            $today = now()->toDateString();

            $daysInMonth = Carbon::now()->daysInMonth;
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;
            $leaveDayQuery->where('month', $currentMonth)->where('year',$currentYear);
    } 

    if (!empty($search)) {
        $query->where(function ($query) use ($search) {
            $query->where('note', 'LIKE', "%{$search}%")                  
                ->orWhereHas('userInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('employee_code', 'LIKE', "%{$search}%")
                  ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
                })  
                ->orWhereHas('statusInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('roleInfo', function ($q) use ($search) {
                    $q->where('role', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('shiftInfo', function ($q) use ($search) {
                    $q->where('shift', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('groupInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('departmentInfo', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('deviceInfo', function ($q) use ($search) {
                    $q->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('device_id', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
        });
    }

    $attendanceList = $query->paginate($page)->appends($request->query());


    $devices = $deviceQuery->where('status', 1)->get();
    $shifts = $shiftQuery->where('status', 1)->get();
    $groups = $groupQuery->where('status', 1)->get();
    $roles = $roleQuery->where('status', 1)->get();
    $departments = $departmentQuery->where('status', 1)->get();
    $users = $totalEmpQuery->where('status', 1)->get();

    $statusList = $this->status($menuID,[0]);

    $leaveDay = $leaveDayQuery->count(); 
    $workDay = $daysInMonth - $leaveDay;

    return view('content.biometric.attendance', compact(
        'menuID',
        'attendanceList',
        'totalEmp',
        'present',
        'absent',
        'mlCount',
        'lwp',
        'speacil',
        'leaveDay',
        'workDay',
        'statusList',
        'devices',
        'shifts',
        'groups',
        'roles',
        'departments',
        'users',
        'missedPunch',
        'overTime'
    ));
}
}
