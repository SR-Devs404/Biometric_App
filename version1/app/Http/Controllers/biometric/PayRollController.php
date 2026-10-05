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
use App\Models\SalarySetting;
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

        Log::info('PAYROLL: raw pr_date received', ['pr_date' => $dateRange]);

        if (!empty($dateRange)) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $startDate = trim($dates[0]);
                $endDate   = trim($dates[1]);
            }
        }

        Log::info('PAYROLL: parsed dates', ['startDate' => $startDate, 'endDate' => $endDate]);

        if (!$startDate || !$endDate) {
            DB::rollBack();
            Log::error('PAYROLL: date parsing FAILED - startDate or endDate is null', ['pr_date' => $dateRange]);
            return response()->json(['success' => false, 'message' => 'Invalid date range format. Expected "YYYY-MM-DD to YYYY-MM-DD".'], 500);
        }

        $existPayRoll = PayRoll::whereDate('pr_from', $startDate)->whereDate('pr_to', $endDate)->first();

        if ($existPayRoll) {
            DB::rollBack();
            Log::warning('PAYROLL: duplicate payroll period', ['startDate' => $startDate, 'endDate' => $endDate]);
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

        Log::info('PAYROLL: master record created', ['payroll_id' => $payRoll->id]);

        // -------------------------------
        // 3. Aggregate Attendance Data & Create Items
        // -------------------------------
        $result = $this->payRollItemCreation($payRoll, $startDate, $endDate);

        if ($result !== true) {
            DB::rollBack();
            Log::error('PAYROLL: item creation returned failure', ['result' => $result]);
            return response()->json(['success' => false, 'message' => $result], 500);
        }

        $itemCount = PayRollItems::where('pr_id', $payRoll->id)->count();
        Log::info('PAYROLL: items created count', ['payroll_id' => $payRoll->id, 'item_count' => $itemCount]);

        DB::commit();

        return response()->json(['success' => true, 'message' => 'PayRoll Generated Successfully!', 'items_created' => $itemCount], 200);

    } catch (\Throwable $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        Log::error('PAYROLL: exception in payRollCreation', [
            'error' => $e->getMessage(),
            'file'  => $e->getFile(),
            'line'  => $e->getLine(),
        ]);
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}

public function payRollItemCreation($payRoll, $startDate, $endDate)
{
    try {
        $settings   = SalarySetting::first();
        $basicPct   = $settings->basic_salary_percentage ?? 50;
        $daPct      = $settings->da_percentage ?? 40;
        $pfCeiling  = $settings->pf_wageceiling ?? 15000;
        $pfCap      = $settings->pf_caps ?? 1800;
        $esiCeiling = $settings->esi_wageceiling ?? 21000;

        Log::info('PAYROLL: settings loaded', [
            'settings_found' => $settings ? true : false,
            'basicPct' => $basicPct, 'daPct' => $daPct,
        ]);

        $toSeconds = function ($time) {
            if (!$time) return 0;
            list($h, $m, $s) = array_pad(sscanf($time, "%d:%d:%d"), 3, 0);
            return $h * 3600 + $m * 60 + $s;
        };
        $formatTime = function ($seconds) {
            $hours   = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $seconds = $seconds % 60;
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        };
        $toHours = function ($time) {
            if (!$time) return 0;
            list($h, $m, $s) = explode(':', $time);
            return ($h * 3600 + $m * 60 + $s) / 3600;
        };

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
            ->map(function ($row) use ($toSeconds, $formatTime) {
                $workHours     = $toSeconds($row->workHours);
                $outSideWork   = $toSeconds($row->outSideWork);
                $extraDay      = $toSeconds($row->extraDay);
                $edOutSideWork = $toSeconds($row->edOutSideWork);

                $row->totalWorkHours     = $formatTime($workHours + $outSideWork);
                $row->totalExtraDayHours = $formatTime($extraDay + $edOutSideWork);
                return $row;
            });

        Log::info('PAYROLL: attendance query result', [
            'raw_count' => $attendance->count(),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);

        if ($attendance->count() === 0) {
            Log::warning('PAYROLL: attendance query returned ZERO rows - check att_date column format/values matches startDate/endDate exactly');
        }

        $attendanceByUser = $attendance->groupBy('user_id');

        $employees = Employee::all();
        Log::info('PAYROLL: total employees found', ['count' => $employees->count()]);

        if ($employees->count() === 0) {
            Log::error('PAYROLL: Employee::all() returned ZERO rows - check table name/connection');
        }

        $totalPeriodDays = Carbon::parse($startDate)->daysInMonth;
        $createdCount = 0;
        $skippedCount = 0;

        foreach ($employees as $user) {
            $userGroups = $attendanceByUser->get($user->id);

            if ($userGroups && $userGroups->count() > 0) {
                foreach ($userGroups as $att) {
                    $shift = Shift::find($att->shift_id);
                    if (!$shift) {
                        Log::warning('PAYROLL: SKIPPED - shift not found for attendance row', [
                            'user_id' => $user->id, 'shift_id' => $att->shift_id,
                        ]);
                        $skippedCount++;
                        continue;
                    }

                    try {
                        $this->createPayRollItem($payRoll, $user, $shift, $att, $startDate, $endDate, $totalPeriodDays,
                            $basicPct, $daPct, $pfCeiling, $pfCap, $esiCeiling, $toHours);
                        $createdCount++;
                    } catch (\Throwable $e) {
                        Log::error('PAYROLL: FAILED to create item for employee (has attendance)', [
                            'user_id' => $user->id,
                            'error' => $e->getMessage(),
                            'line' => $e->getLine(),
                        ]);
                        $skippedCount++;
                    }
                }
            } else {
                $shift = Shift::find($user->shift_id ?? null);
                if (!$shift) {
                    Log::warning('PAYROLL: SKIPPED - fully absent employee has no default shift_id set', [
                        'user_id' => $user->id,
                        'user_shift_id_field' => $user->shift_id ?? 'FIELD DOES NOT EXIST',
                    ]);
                    $skippedCount++;
                    continue;
                }

                $att = (object) [
                    'user_id'            => $user->id,
                    'device_id'          => null,
                    'group_id'           => null,
                    'shift_id'           => $shift->id,
                    'p_days'             => 0,
                    'totalWorkHours'     => '00:00:00',
                    'totalExtraDayHours' => '00:00:00',
                    'overTime'           => '00:00:00',
                ];

                try {
                    $this->createPayRollItem($payRoll, $user, $shift, $att, $startDate, $endDate, $totalPeriodDays,
                        $basicPct, $daPct, $pfCeiling, $pfCap, $esiCeiling, $toHours);
                    $createdCount++;
                } catch (\Throwable $e) {
                    Log::error('PAYROLL: FAILED to create item for fully-absent employee', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                        'line' => $e->getLine(),
                    ]);
                    $skippedCount++;
                }
            }
        }

        Log::info('PAYROLL: loop finished', ['created' => $createdCount, 'skipped' => $skippedCount]);

        $totalPayrollAmount = PayRollItems::where('pr_id', $payRoll->id)->sum('net_amount');

        $payRoll->update([
            'pr_amount'  => $totalPayrollAmount,
            'updated_by' => Auth::id(),
        ]);

        return true;

    } catch (\Throwable $e) {
        Log::error('PAYROLL: exception in payRollItemCreation', [
            'error' => $e->getMessage(),
            'file'  => $e->getFile(),
            'line'  => $e->getLine(),
        ]);
        throw new \Exception("Payroll item creation failed: " . $e->getMessage());
    }
}

private function createPayRollItem($payRoll, $user, $shift, $att, $startDate, $endDate, $totalPeriodDays,
    $basicPct, $daPct, $pfCeiling, $pfCap, $esiCeiling, $toHours)
{
    Log::info('PAYROLL: employee salary fields', [
        'user_id' => $user->id,
        'base_salary' => $user->base_salary ?? 'NULL/MISSING',
        'p_days' => $att->p_days,
    ]);

    // -------------------------------
    // CHANGED: LOP now comes from actual Attendance.status, not "any day
    // that isn't marked present". Only Absent (3, full day) and Half Day
    // (4, 0.5 day) reduce pay — ML (6) and CL (7) are paid leave and must
    // NOT count toward the deduction.
    //
    // Fallback: if the employee has NO attendance rows at all for this
    // period (never tracked / brand new), treat the whole period as LOP —
    // same as the previous behavior for that edge case, otherwise they'd
    // get full pay with zero attendance on record.
    // -------------------------------
    $pDays = (float) $att->p_days;

    $attendanceRowCount = Attendance::where('user_id', $user->id)
        ->whereBetween('att_date', [$startDate, $endDate])
        ->count();

    if ($attendanceRowCount === 0) {
        $leaveDaysCount = $totalPeriodDays; // no attendance tracked at all — full LOP fallback
    } else {
        $absentCount = Attendance::where('user_id', $user->id)
            ->whereBetween('att_date', [$startDate, $endDate])
            ->where('status', 3)
            ->count();

        $halfDayCount = Attendance::where('user_id', $user->id)
            ->whereBetween('att_date', [$startDate, $endDate])
            ->where('status', 4)
            ->count();

        $leaveDaysCount = $absentCount + ($halfDayCount * 0.5);
    }

    // Full month days used for: LLP divisor, OT/contract-hours divisor,
    // AND the total_days column (client requirement).
    $calcDays = $totalPeriodDays;

    $shiftWorkHours   = $toHours($shift->total_work_hours);
    $totalContractHrs = $calcDays * $shiftWorkHours;
    $perHourSalary    = $totalContractHrs > 0 ? $user->base_salary / $totalContractHrs : 0;

    $workHours     = $toHours($att->totalWorkHours);
    $extraDayHours = $toHours($att->totalExtraDayHours);
    $overTimeHours = $toHours($att->overTime);

    $extraDayPay = $extraDayHours * ($user->ed_rate ?? 0);
    $otPay       = $overTimeHours * ($user->ot_rate ?? 0);

    $dailyRate    = $totalPeriodDays > 0 ? $user->base_salary / $totalPeriodDays : 0;
    $llpDeduction = $dailyRate * $leaveDaysCount;
    $paidSalary   = $user->base_salary - $llpDeduction;

    $basicAmount      = $paidSalary * ($basicPct / 100);
    $daAmount         = $basicAmount * ($daPct / 100);
    $remainingAmount  = $paidSalary - $basicAmount - $daAmount;
    $conveyanceAmount = $remainingAmount / 3;
    $medicalAmount    = $remainingAmount / 3;
    $hraAmount        = $remainingAmount / 3;

    $baseGross   = $basicAmount + $daAmount + $conveyanceAmount + $medicalAmount + $hraAmount;
    $grossSalary = $baseGross + $extraDayPay + $otPay;

    $pfPct  = $user->pf ?? 0;
    $esiPct = $user->esi ?? 0;

    $pfBasis  = $basicAmount + $daAmount;
    $pfAmount = ($pfBasis > $pfCeiling) ? $pfCap : round($pfBasis * ($pfPct / 100));

    $esiAmount = ($grossSalary >= $esiCeiling) ? 0 : ceil($grossSalary * ($esiPct / 100));

    $ptAmount  = ($grossSalary * ($user->pt ?? 0)) / 100;
    $tdsAmount = ($grossSalary * ($user->tds ?? 0)) / 100;

    $advanceAmount = 0;

    $totalDeductions = $pfAmount + $esiAmount + $ptAmount + $tdsAmount + $advanceAmount;
    $netSalary       = $grossSalary - $totalDeductions;

    $item = PayRollItems::create([
        'pr_id'             => $payRoll->id,
        'user_id'           => $user->id,
        'base_amount'       => round($baseGross),
        'basic_amount'      => round($basicAmount),
        'da_amount'         => round($daAmount),
        'conveyance_amount' => round($conveyanceAmount),
        'medical_amount'    => round($medicalAmount),
        'hra_amount'        => round($hraAmount),
        'pf_amount'         => round($pfAmount),
        'esi_amount'        => round($esiAmount),
        'pt_amount'         => round($ptAmount),
        'tds_amount'        => round($tdsAmount),
        'ot_amount'         => round($otPay),
        'ed_amount'         => round($extraDayPay),
        'advance_amount'    => round($advanceAmount),
        'total_amount'      => round($grossSalary),
        'deduction_amount'  => round($totalDeductions),
        'net_amount'        => round($netSalary),
        'total_days'        => $calcDays,     // full month days (31), per requirement
        'p_total_days'      => $att->p_days,  // actual present days
        'leave_days'        => $leaveDaysCount,
        'created_by'        => Auth::id(),
        'updated_by'        => Auth::id(),
    ]);

    Log::info('PAYROLL: item created', [
        'user_id' => $user->id, 'item_id' => $item->id,
        'p_days' => $pDays, 'leaveDaysCount' => $leaveDaysCount, 'net' => $netSalary,
    ]);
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

    // NEW: status filter — was captured from the request but never applied
    if ($statusId != 0) {
        $usersQuery->where('status', $statusId);
    }

    if ($device || $shift || $role || $group || $department || $statusId) {
        // CHANGED: fetch users once, derive IDs from the collection instead of a second query
        $users = $usersQuery->get();
        $userIds = $users->pluck('id')->toArray();

        $query->whereIn('user_id', $userIds);
        $totalSalaryQuery->whereIn('user_id', $userIds);
    } else {
        $users = $usersQuery->get();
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

    $totalSalary     = $totalSalaryQuery->sum('net_amount');
    $totalBase       = $totalSalaryQuery->sum('base_amount');
    $totalBasic      = $totalSalaryQuery->sum('basic_amount');
    $totalDa         = $totalSalaryQuery->sum('da_amount');
    $totalConveyance = $totalSalaryQuery->sum('conveyance_amount');
    $totalMedical    = $totalSalaryQuery->sum('medical_amount');
    $totalHra        = $totalSalaryQuery->sum('hra_amount');
    $totalOt         = $totalSalaryQuery->sum('ot_amount');
    $totalEd         = $totalSalaryQuery->sum('ed_amount');
    $totalPf         = $totalSalaryQuery->sum('pf_amount');
    $totalEsi        = $totalSalaryQuery->sum('esi_amount');
    $totalTds        = $totalSalaryQuery->sum('tds_amount');
    $totalPt         = $totalSalaryQuery->sum('pt_amount');
    $totalAdvance    = $totalSalaryQuery->sum('advance_amount');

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
        'totalBasic',
        'totalDa',
        'totalConveyance',
        'totalMedical',
        'totalHra',
        'totalOt',
        'totalEd',
        'totalPf',
        'totalEsi',
        'totalTds',
        'totalPt',
        'totalAdvance',
        'id'
    ));
}
public function payRollItemUpdate(Request $request){
    $request->validate([
        'id' => 'required|integer',
        'base_amount' => 'required|numeric',
        'basic_amount' => 'required|numeric',
        'da_amount' => 'required|numeric',
        'conveyance_amount' => 'required|numeric',
        'medical_amount' => 'required|numeric',
        'hra_amount' => 'required|numeric',
        'ot_amount' => 'required|numeric',
        'ed_amount' => 'required|numeric',
        'pf_amount' => 'required|numeric',
        'esi_amount' => 'required|numeric',
        'tds_amount' => 'required|numeric',
        'pt_amount' => 'required|numeric',
        'advance_amount' => 'required|numeric',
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
        $prItem->basic_amount = $request->basic_amount ?? 0;
        $prItem->da_amount = $request->da_amount ?? 0;
        $prItem->conveyance_amount = $request->conveyance_amount ?? 0;
        $prItem->medical_amount = $request->medical_amount ?? 0;
        $prItem->hra_amount = $request->hra_amount ?? 0;
        $prItem->ot_amount = $request->ot_amount ?? 0;
        $prItem->ed_amount = $request->ed_amount ?? 0;
        $prItem->pf_amount = $request->pf_amount ?? 0;
        $prItem->esi_amount = $request->esi_amount ?? 0;
        $prItem->tds_amount = $request->tds_amount ?? 0;
        $prItem->pt_amount = $request->pt_amount ?? 0;
        $prItem->advance_amount = $request->advance_amount ?? 0;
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
            $totalSalaryQuery->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]); // CHANGED: see note below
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

   

    $totalSalary     = $totalSalaryQuery->sum('net_amount');
    $totalBase       = $totalSalaryQuery->sum('base_amount');
    $totalBasic      = $totalSalaryQuery->sum('basic_amount');
    $totalDa         = $totalSalaryQuery->sum('da_amount');
    $totalConveyance = $totalSalaryQuery->sum('conveyance_amount');
    $totalMedical    = $totalSalaryQuery->sum('medical_amount');
    $totalHra        = $totalSalaryQuery->sum('hra_amount');
    $totalOt         = $totalSalaryQuery->sum('ot_amount');
    $totalEd         = $totalSalaryQuery->sum('ed_amount');
    $totalPf         = $totalSalaryQuery->sum('pf_amount');
    $totalEsi        = $totalSalaryQuery->sum('esi_amount');
    $totalTds        = $totalSalaryQuery->sum('tds_amount');
    $totalPt         = $totalSalaryQuery->sum('pt_amount');
    $totalAdvance    = $totalSalaryQuery->sum('advance_amount');

    return view('content.payroll.salaryInfo', compact(
        'payrollList',
        'totalSalary',
        'totalBase',
        'totalBasic',
        'totalDa',
        'totalConveyance',
        'totalMedical',
        'totalHra',
        'totalOt',
        'totalEd',
        'totalPf',
        'totalEsi',
        'totalTds',
        'totalPt',
        'totalAdvance',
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
