<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Punch;
use App\Models\Shift;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use App\Models\LeaveDays;
use App\Helpers\AttendanceStatusHelper;
use Illuminate\Support\Facades\Log;

class AttendanceService
{
    /**
     * Called immediately after a punch is saved.
     */
   public function updateAttendanceAfterPunch($employee, $punchTime)
    {
         Log::info('UPDATE ATTENDANCE AFTER PUNCH CALLED', [
        'employee_id' => $employee->id,
        'employee_code' => $employee->employee_code,
        'punch_time' => $punchTime,
    ]);
        $date = Carbon::parse($punchTime)->toDateString();

        $attendance = Attendance::firstOrCreate(
            [
                'user_id'  => $employee->id,
                'att_date' => $date,
            ],
            [
                'status' => 3,
                'day'           => 0,
                'shift_id'      => $employee->shift_id,
                'device_id'     => $employee->device_id,
                'group_id'      => $employee->group_id,
                'department_id' => $employee->department,
                'role_id'       => $employee->role_id,
            ]
        );
        
    Log::info('ATTENDANCE FOUND', [
        'attendance_id' => $attendance->id,
        'employee'      => $employee->employee_code,
        'status'        => $attendance->status,
        'shift_id'      => $attendance->shift_id,
    ]);

        $shift = Shift::find($attendance->shift_id);

        if (!$shift) {
              Log::error('SHIFT NOT FOUND', [
            'employee' => $employee->employee_code,
            'shift_id' => $attendance->shift_id,
        ]);
            return;
        }
          Log::info('CALLING UPDATE ATTENDANCE DATA', [
        'employee' => $employee->employee_code,
        'date'     => $date,
        'shift_id' => $shift->id,
    ]);

        $this->updateAttendanceData($employee, $date, $shift);
    }

    /**
     * Create attendance if it doesn't exist.
     */
   

    /**
     * Update attendance from punches.
     * (We'll move your existing updateAttendanceData() here.)
     */
     private function updateAttendanceData($employee, $date, $shift)
    {
        Log::info('UPDATE ATTENDANCE DATA START', [
        'employee' => $employee->employee_code,
        'date'     => $date,
        'shift_id' => $shift->id,
    ]);
         $totalWorkSeconds = 0;
                $totalBreakSeconds = 0;

        $attendance = Attendance::where('user_id', $employee->id)
            ->where('att_date', $date)
            ->first();

        if (!$attendance) {
            return;
        }
        
        $device = Device::find($employee->device_id);

        $punches = Punch::where('employee_id', $employee->id)
            ->whereDate('punch_date', $date)
            ->orderBy('punch_date')
            ->get();
            Log::info('PUNCHES FOUND FOR ATTENDANCE', [
    'employee' => $employee->employee_code,
    'count'    => $punches->count(),
    'punches'  => $punches->map(function ($punch) {
        return [
            'id'   => $punch->id,
            'time' => $punch->punch_date,
            'c1'   => $punch->c1,
            'c2'   => $punch->c2,
        ];
    })->toArray(),
]);

        if ($punches->isEmpty()) {
            return;
        }

        $inPunch = $punches->where('c1', 1)->first();
        $outPunch = $punches->where('c1', 0)->last();

        //Mising punch Update
        $totalPunches = $punches->count();

     $attendance->missed_punch = 0;

        if ($totalPunches % 2 != 0) {
            $attendance->missed_punch = 1;
        }

        if ($inPunch && $inPunch->c1 != 1) {
            $attendance->missed_punch = 1;
        }

        if ($outPunch && $outPunch->c1 != 0) {
            $attendance->missed_punch = 1;
        }
        $inTime = $inPunch ? Carbon::parse($inPunch->punch_date) : null;
        $outTime = $outPunch ? Carbon::parse($outPunch->punch_date) : null;
        $lateTime = null;
        $earlyOut = null;
        $lateMinutes = 0;
        $earlyMinutes = 0;

$shiftStart = Carbon::parse($date . ' ' . $shift->work_from);
$shiftEnd   = Carbon::parse($date . ' ' . $shift->work_to);

// Night Shift
if ($shiftEnd->lt($shiftStart)) {
    $shiftEnd->addDay();
}

// Adjust punch times for night shift
if ($outTime && $shiftEnd->gt($shiftStart) && $outTime->lt($shiftStart)) {
    $outTime->addDay();
}

$allowedIn = $shiftStart->copy()->addMinutes($shift->grace_after_start);
$allowedOut = $shiftEnd->copy()->subMinutes($shift->grace_before_end);
//late 
if ($inTime && $inTime->gt($allowedIn)) {

    $lateMinutes = $allowedIn->diffInMinutes($inTime);

    $lateTime = gmdate('H:i:s', $lateMinutes * 60);

}
//Early Out Calculation
if ($outTime && $outTime->lt($allowedOut)) {

    $earlyMinutes = $outTime->diffInMinutes($allowedOut);

    $earlyOut = gmdate('H:i:s', $earlyMinutes * 60);

}

        $workTime = null;
        
        $breakTime = null;
        $overTime = null;
       $status = 3;

if ($inTime) {

    // Employee has punched
    if (in_array($attendance->status, [6, 7, 8, 12])) {
        // Keep Leave / Holiday / Extra Day
        $status = $attendance->status;
    } else {
        // Punch found = Present
        $status = 5;
    }

    Log::info('ATTENDANCE STATUS CHANGED AFTER PUNCH', [
        'employee' => $employee->employee_code,
        'old_status' => $attendance->status,
        'new_status' => $status,
        'in_time' => $inTime->format('Y-m-d H:i:s'),
    ]);


            // Store first punch immediately
           $attendance->in_time = $inTime?->format('H:i:s');
             $attendance->out_time = $outTime?->format('H:i:s');
         
         
    // Set attendance day immediately
    if ($status == 5) {
        $attendance->day = 1;
    } elseif ($status == 4) {
        $attendance->day = 0.5;
    } elseif ($status == 12) {
        $attendance->day = 1;
        $attendance->extra_day = 1;
    }

            if ($outTime && !$inTime->equalTo($outTime)) {

               
                $sorted = $punches->sortBy('punch_date')->values();

                for ($i = 0; $i < $sorted->count() - 1; $i++) {

                    $curr = $sorted[$i];
                    $next = $sorted[$i + 1];

                    if ($curr->c1 == 1 && $next->c1 == 0) {
                        $totalWorkSeconds += Carbon::parse($curr->punch_date)
                            ->diffInSeconds(Carbon::parse($next->punch_date));
                    }

                    if ($curr->c1 == 0 && $next->c1 == 1) {
                        $totalBreakSeconds += Carbon::parse($curr->punch_date)
                            ->diffInSeconds(Carbon::parse($next->punch_date));
                    }
                }

                if ($device && $device->break == 1) {

    $shiftBreakSeconds = CarbonInterval::createFromFormat(
        'H:i:s',
        $shift->break_hours
    )->totalSeconds;

    if ($totalBreakSeconds > $shiftBreakSeconds) {
        $totalWorkSeconds -= ($totalBreakSeconds - $shiftBreakSeconds);
    }

    $totalWorkSeconds = max(0, $totalWorkSeconds);
}
                $totalWorkSeconds = max(0, $totalWorkSeconds);

                $workTime = gmdate('H:i:s', $totalWorkSeconds);
                $breakTime = gmdate('H:i:s', $totalBreakSeconds);
                  
                 //Half Day Logic
             $expectedSeconds = CarbonInterval::createFromFormat(
                'H:i:s',
                $shift->total_work_hours
            )->totalSeconds;

           // Only calculate attendance status if it is NOT Leave/Holiday
if (!in_array($attendance->status, [6, 7, 8, 12])) {

    if ($totalWorkSeconds < ($expectedSeconds / 2)) {
        $status = 4; // Half Day
    } else {
        $status = 5; // Present
    }

}
            // Absent 
            $absentSeconds = max(0, $expectedSeconds - $totalWorkSeconds);

            $attendance->absent_time = gmdate('H:i:s', $absentSeconds);
           /*
|--------------------------------------------------------------------------
| Calculate Day
|--------------------------------------------------------------------------
*/

if ($status == 5) {

    // Present
    $attendance->day = 1;

} elseif ($status == 4) {

    // Half Day
    $attendance->day = 0.5;

} elseif ($status == 12) {

    // Extra Day / Holiday / Week Off
    $attendance->day = 1;
    $attendance->extra_day = 1;

} else {

    // Absent / Leave
    $attendance->day = 0;
}
            }
    $overTime = $this->calculateOvertime(
    $employee,
    $date,
    $shift,
    $inTime,
    $outTime
);

if ($overTime && !in_array($attendance->status, [6,7,8,12])) {
    $status = 13;
}
        }

        $attendance->work_time = $workTime;
$attendance->break_time = $breakTime;
$attendance->over_time = $overTime;

$attendance->late_time = $lateTime;
$attendance->late_minutes = $lateMinutes;

$attendance->early_out = $earlyOut;
$attendance->early_minutes = $earlyMinutes;

$attendance->first_punch_id = $inPunch?->id;
$attendance->last_punch_id = $outPunch?->id;

$attendance->shift_start_time = $shift->work_from;
$attendance->shift_end_time = $shift->work_to;

$attendance->status = $status;

$attendance->save();

      
    }
    private function calculateOvertime($employee, $date, $shift, $inTime, $outTime)
{
    $ot = OvertimeRequest::where('user_id', $employee->id)
        ->where('status', 14)
        ->whereDate('ot_date', $date)
        ->first();

    if (!$ot) {
        return null;
    }

    $otFrom = Carbon::parse($date.' '.$ot->over_time_from);
    $otTo   = Carbon::parse($date.' '.$ot->over_time_to);

    if ($otTo->lt($otFrom)) {
        $otTo->addDay();
    }

    if ($outTime <= $otFrom) {
        return null;
    }

    $seconds = min(
        $outTime->timestamp,
        $otTo->timestamp
    ) - $otFrom->timestamp;

    return gmdate('H:i:s', max(0, $seconds));
}

private function checkHolidayOrWeekOff($attendance, $employee, $date)
{
    $carbonDate = Carbon::parse($date);

    // Weekly Off (Sunday)
    if ($carbonDate->isSunday()) {

        $attendance->status = 12;
        $attendance->day = 1;
        $attendance->extra_day = 1;
        $attendance->save();

        return true;
    }

    // Holiday
    $holiday = LeaveDays::where('day', $carbonDate->day)
        ->where('month', $carbonDate->month)
        ->where('year', $carbonDate->year)
        ->first();

    if ($holiday) {

        $attendance->status = 12;
        $attendance->day = 1;
        $attendance->extra_day = 1;
        $attendance->note = $holiday->note;
        $attendance->save();

        return true;
    }

    return false;
}

  private function checkApprovedLeave($attendance, $employee, $date)
{
    $leave = LeaveRequest::where('user_id', $employee->id)
        ->where('status', 9)              // Approved
        ->whereDate('leave_from', '<=', $date)
        ->whereDate('leave_to', '>=', $date)
        ->first();

    if (!$leave) {
        return false;
    }

    switch ($leave->leave_type) {

        case 1:
            $attendance->status = 6; // Medical Leave
            break;

        case 2:
            $attendance->status = 7; // Casual Leave
            break;

        case 3:
            $attendance->status = 8; // Special Circumstances
            break;
    }

    $attendance->day = 1;
    $attendance->note = $leave->reason;
    Log::info('SAVING ATTENDANCE', [
    'attendance_id' => $attendance->id,
    'employee' => $employee->employee_code,
    'status' => $attendance->status,
    'day' => $attendance->day,
    'in_time' => $attendance->in_time,
    'out_time' => $attendance->out_time,
    'work_time' => $attendance->work_time,
]);
    $attendance->save();
    Log::info('ATTENDANCE SAVED SUCCESSFULLY', [
    'attendance_id' => $attendance->id,
    'employee' => $employee->employee_code,
    'status' => $attendance->status,
    'day' => $attendance->day,
]);

    return true;
}

public function createDailyAttendance($date = null)
{
    $date = $date ?? Carbon::today()->toDateString();

    $employees = Employee::where('status', 1)
        ->whereNotNull('shift_id')
        ->get();

    foreach ($employees as $employee) {

        Attendance::firstOrCreate(
            [
                'user_id' => $employee->id,
                'att_date' => $date,
            ],
            [
                'status' => 3,
                'day' => 0,
                'shift_id' => $employee->shift_id,
                'device_id' => $employee->device_id,
                'group_id' => $employee->group_id,
                'department_id' => $employee->department,
                'role_id' => $employee->role_id,
            ]
        );
    }

    return true;
}
public function finalizeAttendance($date)
{
    // Get all active employees
    $employees = Employee::where('status', 1)
    ->whereNotNull('shift_id')
    ->get();

    foreach ($employees as $employee) {

    // 1. Create attendance if not exists
    $attendance = Attendance::firstOrCreate(
        [
            'user_id' => $employee->id,
            'att_date' => $date,
        ],
        [
            'status' => 3,
            'day' => 0,
            'shift_id' => $employee->shift_id,
            'device_id' => $employee->device_id,
            'group_id' => $employee->group_id,
            'department_id' => $employee->department,
            'role_id' => $employee->role_id,
        ]
    );

    // 2. Get shift
    $shift = Shift::find($employee->shift_id);

    if ($shift) {
        $this->updateAttendanceData($employee, $date, $shift);
    }
// Refresh latest attendance data
$attendance->refresh();
 // ============================
// 3. HOLIDAY / WEEK OFF CHECK
// ============================

$isHoliday = LeaveDays::where('day', Carbon::parse($date)->day)
    ->where('month', Carbon::parse($date)->month)
    ->where('year', Carbon::parse($date)->year)
    ->exists();


if ($isHoliday && $attendance->status == 3) {

    $attendance->status = 12; // Holiday / Week Off
    $attendance->day = 1;
    $attendance->save();

    continue;
}


    /// ============================
// 4. LEAVE CHECK
// ============================
$leave = LeaveRequest::where('user_id', $employee->id)
    ->where('status', 9) // Approved
    ->whereDate('leave_from', '<=', $date)
    ->whereDate('leave_to', '>=', $date)
    ->first();
if ($leave && $attendance->status == 3) {

    switch ($leave->leave_type) {
        case 1:
            $attendance->status = 6; // Medical Leave
            break;

        case 2:
            $attendance->status = 7; // Casual Leave
            break;

        case 3:
            $attendance->status = 8; // Special Circumstances
            break;
    }

    $attendance->day = 1;
    $attendance->save();

    continue;
}
    // ============================
// 6. ABSENT FINAL CHECK
// ============================

if ($attendance->status == 3) {

    $attendance->day = 1;
    $attendance->save();

    continue;
}
 }
}
public function updateAllTodayAttendance($date)
{
    Log::info('10 MINUTE ATTENDANCE UPDATE STARTED', [
        'date' => $date,
    ]);

    $employees = Employee::where('status', 1)
        ->whereNotNull('shift_id')
        ->get();

    foreach ($employees as $employee) {

        $attendance = Attendance::where('user_id', $employee->id)
            ->where('att_date', $date)
            ->first();

        if (!$attendance) {
            Log::warning('Attendance not found', [
                'employee' => $employee->employee_code,
                'date' => $date,
            ]);

            continue;
        }

        $shift = Shift::find($employee->shift_id);

        if (!$shift) {
            Log::warning('Shift not found', [
                'employee' => $employee->employee_code,
                'shift_id' => $employee->shift_id,
            ]);

            continue;
        }

        // Recalculate attendance from today's punches
        $this->updateAttendanceData(
            $employee,
            $date,
            $shift
        );
    }

    Log::info('10 MINUTE ATTENDANCE UPDATE COMPLETED', [
        'date' => $date,
    ]);
}
   

}
