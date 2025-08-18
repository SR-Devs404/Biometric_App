<?php

namespace App\Http\Controllers\biometric;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveDays;
use App\Models\User;
use App\Models\PayRoll;
use App\Models\PayRollItems;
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


    $dateRange = $request->pr_date;
    $startDate = $endDate = null;

    if (!empty($dateRange)) {
        $dates = explode(' to ', $dateRange);
        if (count($dates) == 2) {
            $startDate = $dates[0];
            $endDate   = $dates[1];
        }
    }    

    // Create PayRoll master
    $payRoll = PayRoll::create([
        'pr_no'      => $request->pr_no, 
        'pr_from'    => $startDate,
        'pr_to'      => $endDate,
        'created_by' => Auth::user()->id,
    ]);

    // Aggregate Attendance
    $attendance = Attendance::select(
            'user_id','device_id','group_id','shift_id',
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

    // Loop each employee & calculate salary
    foreach ($attendance as $att) {
        $user  = Employee::find($att->user_id);
        $shift = Shift::find($att->shift_id);

        if (!$user || !$shift) {
            continue;
        }

        // Work days from previous leave calculation logic
        $workDays = $att->workDays ?? 0;
        $shiftWorkHours   = $shift->total_work_hours;
        $totalContractHrs = $workDays * $shiftWorkHours;

        $perHourSalary = $totalContractHrs > 0 
            ? $user->base_salary / $totalContractHrs 
            : 0;

        // Helper: convert HH:MM:SS to hours
        $toHours = function($time) {
            return (strtotime("1970-01-01 $time UTC") - strtotime("1970-01-01 00:00:00 UTC")) / 3600;
        };

        $workHours     = $toHours($att->totalWorkHours);
        $extraDayHours = $toHours($att->totalExtraDayHours);
        $overTimeHours = $toHours($att->overTime);

        // Earnings
        $basePay     = $perHourSalary * $workHours;
        $extraDayPay = $extraDayHours * $user->ed_rate;
        $otPay       = $overTimeHours * $user->ot_rate;
        $grossSalary = $basePay + $extraDayPay + $otPay;

        // Deductions (percentages)
        $pfAmount  = ($grossSalary * $user->pf) / 100;
        $esiAmount = ($grossSalary * $user->esi) / 100;
        $ptAmount  = ($grossSalary * $user->pt) / 100;
        $tdsAmount = ($grossSalary * $user->tds) / 100;

        $totalDeductions = $pfAmount + $esiAmount + $ptAmount + $tdsAmount;
        $netSalary       = $grossSalary - $totalDeductions;

        // Save PayRollItems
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
            'created_by'       => Auth::user()->id,
            'updated_by'       => Auth::user()->id,
        ]);
    }

    $totalPayrollAmount = PayRollItems::where('pr_id', $payRoll->id)->sum('net_amount');

    $payRoll->update([
        'pr_amount' => $totalPayrollAmount,
        'updated_by' => Auth::user()->id,
    ]);

    DB::commit();

        return response()->json(['success' => true, 'message' => 'PayRoll Genreated Successfully!'], 200);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}


}
