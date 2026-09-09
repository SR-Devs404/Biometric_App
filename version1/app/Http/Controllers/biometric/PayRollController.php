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

        $existPayRoll = PayRoll::whereDate('pr_from', $startDate)->whereDate('pr_to', $endDate)->first();

        if($existPayRoll){
                    return response()->json(['success' => false, 'message' => 'A payroll record already exists for the selected period.'], 500);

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

        $result = $this->payRollItemCreation($payRoll, $startDate, $endDate);

        if ($result !== true) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $result], 500);
        }
        
        DB::commit();

        return response()->json(['success' => true, 'message' => 'PayRoll Generated Successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function payRollItemCreation($payRoll,$startDate,$endDate){
    try {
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
                $toSeconds = function($time) {
                    if (!$time) return 0;
                    list($h, $m, $s) = array_pad(sscanf($time, "%d:%d:%d"), 3, 0);
                    return $h * 3600 + $m * 60 + $s;
                };

                $workHours     = $toSeconds($row->workHours);
                $outSideWork   = $toSeconds($row->outSideWork);
                $extraDay      = $toSeconds($row->extraDay);
                $edOutSideWork = $toSeconds($row->edOutSideWork);

                $totalWorkSeconds     = $workHours + $outSideWork;
                $totalExtraDaySeconds = $extraDay + $edOutSideWork;

                // ✅ custom formatter that supports >24 hours
                $formatTime = function($seconds) {
                    $hours   = floor($seconds / 3600);
                    $minutes = floor(($seconds % 3600) / 60);
                    $seconds = $seconds % 60;
                    return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                };

                $row->totalWorkHours     = $formatTime($totalWorkSeconds);
                $row->totalExtraDayHours = $formatTime($totalExtraDaySeconds);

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
                'base_amount'      => round($basePay),
                'pf_amount'        => round($pfAmount),
                'esi_amount'       => round($esiAmount),
                'pt_amount'        => round($ptAmount),
                'tds_amount'       => round($tdsAmount),
                'ot_amount'        => round($otPay),
                'ed_amount'        => round($extraDayPay),
                'total_amount'     => round($grossSalary),
                'deduction_amount' => round($totalDeductions),
                'net_amount'       => round($netSalary),
                'total_days'       => $workDays,
                'p_total_days'     => $att->p_days,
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

        return true;

    } catch (\Throwable $e) {
        // ✅ Bubble the error back to parent
        throw new \Exception("Payroll item creation failed: " . $e->getMessage());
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

public function payrollItemList(Request $request, $id){

    $device = $request->input('device_id', 0);
    $shift = $request->input('shift_id', 0);
    $group = $request->input('group_id', 0);
    $role = $request->input('role_id', 0);
    $userID = $request->input('user_id', 0);
    $department = $request->input('department_id', 0);
    $statusId = $request->input('status_id', 0);
    $page = $request->input('pageNo', 10);
    $search = $request->input('search');

    $totalSalaryQuery = PayRollItems::where('pr_id', $id);
    $usersQuery = Employee::query();

$query = PayRollItems::with(['createdByInfo:id,name','updatedByInfo:id,name','payrollInfo','userInfo' => function ($q) {
        $q->with(['roleInfo','shiftInfo','groupInfo','departmentInfo','deviceInfo']);
    }
])->where('pr_id', $id)->orderBy('id', 'desc');


    if ($device != 0) {
        $usersQuery->where('device_id', $device);  
    }

    if ($shift != 0) {
        $usersQuery->where('shift_id', $shift);
    }

    if($role != 0){
        $usersQuery->where('role_id', $role);
    }

    if ($group != 0) {
        $usersQuery->where('group_id', $group);
    }
 
    if ($department != 0) {
        $usersQuery->where('department', $department);
    }

    if ($device || $shift || $role || $group || $department) {
        $userIds = $usersQuery->pluck('id')->toArray();

        $query->whereIn('user_id', $userIds);
        $totalSalaryQuery->whereIn('user_id', $userIds);
    }    

    if ($userID != 0) {
        $query->where('user_id', $userID);
        $totalSalaryQuery->where('user_id', $userID);
    }
    
    if (!empty($search)) {
    $query->where(function ($q) use ($search) {
        // direct note field
        $q->where('note', 'LIKE', "%{$search}%")

          // user related info
          ->orWhereHas('userInfo', function ($u) use ($search) {
              $u->where('name', 'LIKE', "%{$search}%")
                ->orWhere('employee_code', 'LIKE', "%{$search}%")
                ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")

                // role
                ->orWhereHas('roleInfo', function ($r) use ($search) {
                    $r->where('role', 'LIKE', "%{$search}%");
                })

                // shift
                ->orWhereHas('shiftInfo', function ($s) use ($search) {
                    $s->where('shift', 'LIKE', "%{$search}%");
                })

                // group
                ->orWhereHas('groupInfo', function ($g) use ($search) {
                    $g->where('name', 'LIKE', "%{$search}%");
                })

                // department
                ->orWhereHas('departmentInfo', function ($d) use ($search) {
                    $d->where('name', 'LIKE', "%{$search}%");
                })

                // device
                ->orWhereHas('deviceInfo', function ($dev) use ($search) {
                    $dev->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('device_id', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
          });
    });
}

    $payrollList = $query->paginate($page)->appends($request->query());

   
    $devices = Device::where('status', 1)->get();
    $shifts = Shift::where('status',1)->get();
    $groups = Group::where('status',1)->get();
    $roles = Role::where('status', 1)->get();
    $departments = Department::where('status', 1)->get();
    $users = $usersQuery->get();

    $totalSalary = $totalSalaryQuery->sum('net_amount');
    $totalBase   = $totalSalaryQuery->sum('base_amount');
    $totalOt     = $totalSalaryQuery->sum('ot_amount');
    $totalEd     = $totalSalaryQuery->sum('ed_amount');
    $totalPf     = $totalSalaryQuery->sum('pf_amount');
    $totalEsi    = $totalSalaryQuery->sum('esi_amount');
    $totalTds   = $totalSalaryQuery->sum('tds_amount'); // typo
    $totalPt     = $totalSalaryQuery->sum('pt_amount');

    return view('content.payroll.payrollItem', compact(
        'payrollList',
        'devices',
        'shifts',
        'groups',
        'roles',
        'departments',
        'users',
        'totalSalary',
        'totalBase',
        'totalOt',
        'totalEd',
        'totalPf',
        'totalEsi',
        'totalTds',
        'totalPt',
        'id'
    ));
}

public function payRollItemUpdate(Request $request){
$request->validate([
        'id' => 'required|integer',
        'base_amount' => 'required|numeric',
        'ot_amount' => 'required|numeric',
        'ed_amount' => 'required|numeric',
        'pf_amount' => 'required|numeric',
        'esi_amount' => 'required|numeric',
        'tds_amount' => 'required|numeric',
        'pt_amount' => 'required|numeric',
        'gross_salary' => 'required|numeric',
        'deduction_amount' => 'required|numeric',
        'salary' => 'required|numeric',
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
        $prItem = PayRollItems::find($id);

        if (!$prItem) {
            return response()->json(['success' => false, 'message' => 'Data not found.'], 404);
        }

        
        // Update fields
        $prItem->base_amount = $request->base_amount ?? 0;
        $prItem->ot_amount = $request->ot_amount ?? 0;
        $prItem->ed_amount = $request->ed_amount ?? 0;
        $prItem->pf_amount = $request->pf_amount ?? 0;
        $prItem->esi_amount = $request->esi_amount ?? 0;
        $prItem->tds_amount = $request->tds_amount ?? 0;
        $prItem->pt_amount = $request->pt_amount ?? 0;
        $prItem->total_amount = $request->gross_salary ?? 0;
        $prItem->deduction_amount = $request->deduction_amount ?? 0;
        $prItem->net_amount = $request->salary ?? 0;
        $prItem->save();

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Salary Info updated successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function payRollItemNoteUpdate(Request $request){
$request->validate([
        'id' => 'required|integer',      
    ]);
  
    try {
        // Start the transaction
        DB::beginTransaction();

        $user = Auth::user();

        $id = $request->id;

        $payRoll = PayRollItems::find($id);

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

public function salaryInfoList(Request $request){

    $id = Auth::user()->emp_id;
    $filterDateRange = $request->input('filter_date_range');
    $page = $request->input('pageNo', 10);
    $search = $request->input('search');

    $totalSalaryQuery = PayRollItems::where('user_id', $id);
    $usersQuery = Employee::query();

$query = PayRollItems::with(['createdByInfo:id,name','updatedByInfo:id,name','payrollInfo','userInfo' => function ($q) {
        $q->with(['roleInfo','shiftInfo','groupInfo','departmentInfo','deviceInfo']);
    }
])->where('user_id', $id)->orderBy('id', 'desc');


if (!empty($filterDateRange)) {
        $dates = explode(' to ', $filterDateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate = $dates[1];

            $query->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        }
    } 


    
    if (!empty($search)) {
    $query->where(function ($q) use ($search) {
        // direct note field
        $q->where('note', 'LIKE', "%{$search}%")

          // user related info
          ->orWhereHas('userInfo', function ($u) use ($search) {
              $u->where('name', 'LIKE', "%{$search}%")
                ->orWhere('employee_code', 'LIKE', "%{$search}%")
                ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")

                // role
                ->orWhereHas('roleInfo', function ($r) use ($search) {
                    $r->where('role', 'LIKE', "%{$search}%");
                })

                // shift
                ->orWhereHas('shiftInfo', function ($s) use ($search) {
                    $s->where('shift', 'LIKE', "%{$search}%");
                })

                // group
                ->orWhereHas('groupInfo', function ($g) use ($search) {
                    $g->where('name', 'LIKE', "%{$search}%");
                })

                // department
                ->orWhereHas('departmentInfo', function ($d) use ($search) {
                    $d->where('name', 'LIKE', "%{$search}%");
                })

                // device
                ->orWhereHas('deviceInfo', function ($dev) use ($search) {
                    $dev->where('device_ip', 'LIKE', "%{$search}%")
                        ->orWhere('device_id', 'LIKE', "%{$search}%")
                        ->orWhere('branch', 'LIKE', "%{$search}%")
                        ->orWhere('location', 'LIKE', "%{$search}%");
                });
          });
    });
}

    $payrollList = $query->paginate($page)->appends($request->query());

   

    $totalSalary = $totalSalaryQuery->sum('net_amount');
    $totalBase   = $totalSalaryQuery->sum('base_amount');
    $totalOt     = $totalSalaryQuery->sum('ot_amount');
    $totalEd     = $totalSalaryQuery->sum('ed_amount');
    $totalPf     = $totalSalaryQuery->sum('pf_amount');
    $totalEsi    = $totalSalaryQuery->sum('esi_amount');
    $totalTds   = $totalSalaryQuery->sum('tds_amount'); // typo
    $totalPt     = $totalSalaryQuery->sum('pt_amount');

    return view('content.payroll.salaryInfo', compact(
        'payrollList',
        'totalSalary',
        'totalBase',
        'totalOt',
        'totalEd',
        'totalPf',
        'totalEsi',
        'totalTds',
        'totalPt',
    ));
}

public function regenerate(Request $request)
{
    $request->validate([
        'id' => 'required|integer',      
    ]);

    try {
        DB::beginTransaction();

        $id = $request->id;
        $payRoll = PayRoll::find($id);

        if (!$payRoll) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Payroll not found.'], 200);
        }

        // Delete old items
        PayRollItems::where('pr_id', $id)->delete();

        // Re-run item creation
        $result = $this->payRollItemCreation($payRoll, $payRoll->pr_from, $payRoll->pr_to);

        if ($result !== true) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $result], 200);
        }

        DB::commit();

        return response()->json(['success' => true, 'message' => 'Payroll regenerated successfully!'], 200);

    } catch (\Throwable $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 200);
    }
}


}
