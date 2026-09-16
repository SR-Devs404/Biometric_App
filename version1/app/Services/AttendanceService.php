<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\Employee;
use App\Models\Punch;
use App\Models\Shift;
use App\Models\LeaveDays;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Status code for a confirmed missed punch (no matching Out found
     * after the shift/OT grace window has genuinely ended).
     */
    private const MISSED_PUNCH_STATUS = 27;

    /**
     * Status code in `leave_requests` meaning the leave was approved.
     */
    private const LEAVE_APPROVED_STATUS = 9;

    /**
     * Status code for Absent, used by finalizeAttendance() as the
     * default for any employee with no punches at all for the day.
     */
    private const ABSENT_STATUS = 3;

    /**
     * Status code in `overtime_requests` that means the request is
     * approved.
     */
    private const OT_APPROVED_STATUS = 14;

    /**
     * Fallback grace (hours) past scheduled shift end when there is NO
     * approved overtime_requests row for that employee/date at all.
     * Kept small/zero on purpose — if there's no approved OT request,
     * there's no reason to wait before flagging a missed punch.
     */
    private const NO_OT_REQUEST_GRACE_HOURS = 0;

    /**
     * Called immediately after a punch is saved.
     */
    public function updateAttendanceAfterPunch($employee, $punchTime)
    {
        Log::info('UPDATE ATTENDANCE AFTER PUNCH CALLED', [
            'employee_id'   => $employee->id,
            'employee_code' => $employee->employee_code,
            'punch_time'    => $punchTime,
        ]);
        
        $date = Carbon::parse($punchTime)->toDateString();

        $attendance = Attendance::firstOrCreate(
            [
                'user_id'  => $employee->id,
                'att_date' => $date,
            ],
            [
                'status'        => 3, // Default: Absent
                'day'           => 0,
                'shift_id'      => $employee->shift_id,
                'device_id'     => $employee->device_id ?? 0,
                'group_id'      => $employee->group_id,
                'department_id' => $employee->department,
                'role_id'       => $employee->role_id,
            ]
        );

        $shift = Shift::find($attendance->shift_id);
        if (!$shift) {
            Log::error('SHIFT NOT FOUND', ['employee' => $employee->employee_code, 'shift_id' => $attendance->shift_id]);
            return;
        }

        $this->updateAttendanceData($employee, $date, $shift);
    }

    /**
     * Update attendance from punches.
     */
   private function updateAttendanceData($employee, $date, $shift)
{
    $attendance = Attendance::where('user_id', $employee->id)->where('att_date', $date)->first();
    if (!$attendance) { return; }

    $device = Device::find($employee->device_id);

    // Fetch raw terminal punches from the database for this date
    $rawPunches = Punch::where('employee_id', $employee->id)
        ->whereDate('punch_date', $date)
        ->orderBy('punch_date')
        ->get();

    if ($rawPunches->isEmpty()) { return; }

    /*
    |--------------------------------------------------------------------------
    | ⚠️ TIME-THROTTLED PUNCH SEQUENCE SANITIZER
    |--------------------------------------------------------------------------
    | Automatically detects and removes hardware re-triggers within 5 minutes.
    | Dynamically rebuilds the directional 'c1' and 'c2' properties to guarantee
    | a perfect Alternating Cycle (In -> Out -> In -> Out) for calculations.
    */
    $punches = collect();
    $lastProcessedTime = null;
    $currentDirection = 1; // 1 = In, 0 = Out

    foreach ($rawPunches as $punch) {
        $punchTime = Carbon::parse($punch->punch_date);

        if ($lastProcessedTime !== null) {
            $secondsDifference = $punchTime->diffInSeconds($lastProcessedTime);

            // Filter out accidental double face-scans within 5 minutes (300 seconds)
            if ($secondsDifference < 300) {
                Log::info("HIKVISION DOUBLE-PUNCH FILTERED: Dropping rapid face re-trigger", [
                    'employee'     => $employee->employee_code,
                    'skipped_id'   => $punch->id,
                    'seconds_diff' => $secondsDifference,
                    'time'         => $punch->punch_date
                ]);
                continue; // Skip this duplicate entry!
            }
        }

        // Enforce alternating directions cleanly on the clean punches collection
        $punch->c1 = $currentDirection;
        $punch->c2 = ($currentDirection === 1) ? 'In' : 'Out';

        $punches->push($punch);
        $lastProcessedTime = $punchTime;

        // Switch direction state for the next accepted punch block
        $currentDirection = ($currentDirection === 1) ? 0 : 1;
    }

    Log::info('SANITZED PUNCHES FOUND FOR ATTENDANCE', [
        'employee' => $employee->employee_code,
        'count'    => $punches->count(),
        'punches'  => $punches->map(function ($p) { return ['id' => $p->id, 'time' => $p->punch_date, 'c1' => $p->c1, 'c2' => $p->c2]; })->toArray(),
    ]);

    $inPunch  = $punches->where('c1', 1)->first();
    $outPunch = $punches->where('c1', 0)->last();

    $inTime  = $inPunch ? Carbon::parse($inPunch->punch_date) : null;
    $outTime = $outPunch ? Carbon::parse($outPunch->punch_date) : null;

    // --- Compute shift boundaries ONCE ---
    $shiftStart = Carbon::parse($date . ' ' . $shift->work_from);
    $shiftEnd   = Carbon::parse($date . ' ' . $shift->work_to);

    if ($shiftEnd->lt($shiftStart)) { $shiftEnd->addDay(); }
    if ($outTime && $shiftEnd->gt($shiftStart) && $outTime->lt($shiftStart)) { $outTime->addDay(); }

    // --- Missed punch: only judge once the shift has actually ended ---
    $isPastDate    = Carbon::parse($date)->lt(Carbon::today());

    /*
    |--------------------------------------------------------------------------
    | NEW: OT-REQUEST-AWARE GRACE CHECK BEFORE FLAGGING MISSED PUNCH
    |--------------------------------------------------------------------------
    | Reaching scheduled shift end isn't enough on its own to call a punch
    | "missed" — the employee may have an APPROVED overtime request
    | covering this date, in which case we wait until that OT window's
    | end time before giving up on a real Out punch. With no approved OT
    | request, there's no reason to wait — missed_punch can be judged
    | right at shift end.
    */
    $otRequest = DB::table('overtime_requests')
        ->where('user_id', $employee->id)
        ->where('ot_date', $date)
        ->where('status', self::OT_APPROVED_STATUS)
        ->whereNull('deleted_at')
        ->first();

    $otGraceEnd = $shiftEnd->copy()->addHours(self::NO_OT_REQUEST_GRACE_HOURS);

    if ($otRequest && $otRequest->over_time_to) {
        $otEnd = Carbon::parse($date . ' ' . $otRequest->over_time_to);

        // OT runs after shift end, so if the OT end clock-time parses as
        // earlier than the (already day-adjusted) shift end, it actually
        // rolls into the next calendar day — same pattern used for
        // $outTime above for overnight shifts.
        if ($otEnd->lt($shiftEnd)) {
            $otEnd->addDay();
        }

        $otGraceEnd = $otEnd;

        Log::info('ATTENDANCE: approved OT request found, extending missed-punch grace', [
            'employee'     => $employee->employee_code,
            'att_date'     => $date,
            'ot_grace_end' => $otGraceEnd->toDateTimeString(),
        ]);
    }

    $otGraceOver = $isPastDate || Carbon::now()->gte($otGraceEnd);

    $totalPunches = $punches->count();

    if ($otGraceOver) {
        // Shift is over AND (if applicable) the approved OT window has
        // passed — safe to fully validate the punch pair.
        $attendance->missed_punch = ($totalPunches % 2 != 0 || !$inPunch || !$outPunch) ? 1 : 0;
    } else {
        // Shift still running, or still within an approved OT window —
        // missing OUT punch is expected, don't flag it. Only flag if the
        // IN side itself looks broken (odd count > 1 = stray extra scan).
        $attendance->missed_punch = ($totalPunches > 1 && $totalPunches % 2 != 0) ? 1 : 0;
    }

    // --- Late / early-out (uses the SAME $shiftStart / $shiftEnd computed above) ---
    $lateTime = null; $earlyOut = null; $lateMinutes = 0; $earlyMinutes = 0;

    $allowedIn  = $shiftStart->copy()->addMinutes($shift->grace_after_start);
    $allowedOut = $shiftEnd->copy()->subMinutes($shift->grace_before_end);

    if ($inTime && $inTime->gt($allowedIn)) {
        $lateMinutes = $allowedIn->diffInMinutes($inTime);
        $lateTime    = gmdate('H:i:s', $lateMinutes * 60);
    }

    if ($outTime && $outTime->lt($allowedOut)) {
        $earlyMinutes = $outTime->diffInMinutes($allowedOut);
        $earlyOut     = gmdate('H:i:s', $earlyMinutes * 60);
    }

    $workTime = null; $breakTime = null; $overTime = null; $status = 3;

    if ($inTime) {
        if (in_array($attendance->status, [6, 7, 8, 12,33])) {
            $status = $attendance->status;
        } else {
            $status = 5; // Present
        }

        $attendance->in_time  = $inTime->format('H:i:s');
        $attendance->out_time = $outTime ? $outTime->format('H:i:s') : null;

        if ($status == 5) { $attendance->day = 1; }
        elseif ($status == 4) { $attendance->day = 0.5; }
        elseif ($status == 12) { $attendance->day = 1; $attendance->extra_day = 1; }

        if ($outTime && !$inTime->equalTo($outTime)) {
            $sorted = $punches->sortBy('punch_date')->values();
            $totalWorkSeconds = 0; $totalBreakSeconds = 0;

            for ($i = 0; $i < $sorted->count() - 1; $i++) {
                $curr = $sorted[$i]; $next = $sorted[$i + 1];
                if ($curr->c1 == 1 && $next->c1 == 0) {
                    $totalWorkSeconds += Carbon::parse($curr->punch_date)->diffInSeconds(Carbon::parse($next->punch_date));
                }
                if ($curr->c1 == 0 && $next->c1 == 1) {
                    $totalBreakSeconds += Carbon::parse($curr->punch_date)->diffInSeconds(Carbon::parse($next->punch_date));
                }
            }

            if ($device && $device->break == 1) {
                $shiftBreakSeconds = CarbonInterval::createFromFormat('H:i:s', $shift->break_hours)->totalSeconds;
                if ($totalBreakSeconds > $shiftBreakSeconds) {
                    $totalWorkSeconds -= ($totalBreakSeconds - $shiftBreakSeconds);
                }
            }

            $totalWorkSeconds = max(0, $totalWorkSeconds);
            $workTime         = gmdate('H:i:s', $totalWorkSeconds);
            $breakTime        = gmdate('H:i:s', $totalBreakSeconds);

            $expectedSeconds = CarbonInterval::createFromFormat('H:i:s', $shift->total_work_hours)->totalSeconds;

            if (!in_array($attendance->status, [6, 7, 8, 12])) {
                if ($totalWorkSeconds < ($expectedSeconds / 2)) {
                    $status = 4; // Half Day status
                    $attendance->day = 0.5;
                } else {
                    $status = 5; // Present status
                    $attendance->day = 1;
                }
            }

            $absentSeconds = max(0, $expectedSeconds - $totalWorkSeconds);
            $attendance->absent_time = gmdate('H:i:s', $absentSeconds);

            /*
            |----------------------------------------------------------------
            | NEW: OVERTIME CALCULATION
            |----------------------------------------------------------------
            | OT = actual worked time beyond the shift's expected duration
            | (shift->total_work_hours). Stored in the existing `over_time`
            | column (H:i:s), same format as your other duration fields.
            |
            | NOTE: gmdate('H:i:s', ...) wraps at 24h, same limitation your
            | existing work_time/absent_time fields already have — fine for
            | normal daily OT, just flagging it.
            */
            $otSeconds = max(0, $totalWorkSeconds - $expectedSeconds);
            $overTime  = gmdate('H:i:s', $otSeconds);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | NEW: MISSED PUNCH STATUS OVERRIDE
    |--------------------------------------------------------------------------
    | A confirmed missed punch (shift/OT window has genuinely ended, no
    | matching Out) gets its own status (27) instead of quietly staying
    | Present — the missed_punch flag was already being set, but nothing
    | was reflecting it in `status`, so it never showed up correctly in
    | reports/filters built off status. Never overrides a leave/holiday
    | status — those still take priority.
    */
    $isConfirmedMissedPunch = $otGraceOver
        && $attendance->missed_punch == 1
        && $inTime
        && !in_array($attendance->status, [6, 7, 8, 12, 33]);

    if ($isConfirmedMissedPunch) {
        $status = self::MISSED_PUNCH_STATUS;
    }

    $attendance->status         = $status;
    $attendance->work_time      = $workTime;
    $attendance->break_time     = $breakTime;
    $attendance->late_time      = $lateTime;
    $attendance->early_out      = $earlyOut;
    $attendance->late_minutes   = $lateMinutes;
    $attendance->early_minutes  = $earlyMinutes;
    $attendance->over_time      = $overTime;
    $attendance->first_punch_id = $inPunch->id ?? null;
    $attendance->last_punch_id  = $outPunch->id ?? null;
    $attendance->save();

    Log::info('UPDATE ATTENDANCE DATA COMPLETE', [
        'employee'      => $employee->employee_code,
        'work_time'     => $workTime,
        'over_time'     => $overTime,
        'status'        => $status,
        'late_minutes'  => $lateMinutes,
        'missed_punch'  => $attendance->missed_punch,
    ]);
} 
public function finalizeAttendance($date)
{
    // Get all active employees
    $employees = Employee::where('status', 1)
        ->whereNotNull('shift_id')
        ->get();

    foreach ($employees as $employee) {

        // =====================================================
        // 1. CHECK ATTENDANCE ALREADY EXISTS
        // =====================================================
        $attendance = Attendance::where('user_id', $employee->id)
            ->where('att_date', $date)
            ->first();

        // Already exists -> DO NOTHING
        if ($attendance) {
            continue;
        }

        // =====================================================
        // 2. CREATE ATTENDANCE ONLY IF NOT EXISTS
        // =====================================================
        $attendance = Attendance::create([
            'user_id'       => $employee->id,
            'att_date'      => $date,
            'status'        => 3,
            'day'           => 0,
            'shift_id'      => $employee->shift_id,
            'device_id'     => $employee->device_id,
            'group_id'      => $employee->group_id,
            'department_id' => $employee->department,
            'role_id'       => $employee->role_id,
        ]);

        // =====================================================
        // 3. GET SHIFT
        // =====================================================
        $shift = Shift::find($employee->shift_id);

        if ($shift) {
            $this->updateAttendanceData(
                $employee,
                $date,
                $shift
            );
        }

        // Refresh latest attendance data
        $attendance->refresh();

        // =====================================================
        // 4. HOLIDAY / WEEK OFF CHECK
        // =====================================================
        $carbonDate = Carbon::parse($date);

        $isHoliday = LeaveDays::where('day', $carbonDate->day)
            ->where('month', $carbonDate->month)
            ->where('year', $carbonDate->year)
            ->exists();

        if ($isHoliday && $attendance->status == 3) {

            $attendance->status = 12; // Holiday / Week Off
            $attendance->day = 1;
            $attendance->save();

            continue;
        }
    }
    
    }
  

public function createDailyAttendance($date = null)
{
    $date = $date ?? Carbon::today()->toDateString();
    $dateObj = Carbon::parse($date);

    Log::info('CREATE DAILY ATTENDANCE STARTED', [
        'date' => $date,
    ]);

    $employees = Employee::where('status', 1)
        ->whereNotNull('group_id')
        ->get();

    Log::info('Employees found for daily attendance', [
        'count' => $employees->count(),
        'date' => $date,
    ]);

    // Get all group_ids that have an active leave marked for this date
    $groupIdsOnLeave = DB::table('leave_days')
        ->join('leaves', 'leaves.id', '=', 'leave_days.leave_id')
        ->where('leave_days.day', $dateObj->day)
        ->where('leave_days.month', $dateObj->month)
        ->where('leave_days.year', $dateObj->year)
        ->where('leaves.status', 1)
        ->pluck('leaves.group_id')
        ->toArray();

    /*
    |--------------------------------------------------------------------------
    | NEW: APPROVED INDIVIDUAL LEAVE REQUESTS FOR THIS DATE
    |--------------------------------------------------------------------------
    | Separate from the group/holiday `leave_days` table above — this is
    | per-employee leave (Medical, Casual, etc.) submitted through
    | LeaveRequest and approved (status = 9). `leave_type` on the
    | request already stores the target attendance status id directly
    | (6 = Medical Leave, 7 = Casual Leave, ...), so it can be assigned
    | as-is. Takes priority over the holiday/absent default below.
    |
    | NOTE: if an employee already has more than one approved leave
    | request covering this date (shouldn't normally happen), keyBy()
    | keeps the last one encountered — fine for the common case, but
    | flag it if overlapping leave requests are actually possible in
    | your workflow.
    */
    $approvedLeaveByUser = LeaveRequest::where('status', self::LEAVE_APPROVED_STATUS)
        ->whereDate('leave_from', '<=', $date)
        ->whereDate('leave_to', '>=', $date)
        ->get()
        ->keyBy('user_id');

    foreach ($employees as $employee) {

        /*
        | Only decide status for a BRAND NEW row. If an attendance row
        | already exists for this employee/date (e.g. created earlier
        | today by a punch via updateAttendanceAfterPunch), we leave it
        | alone here — same "don't touch existing rows" behavior as
        | before, just made explicit since we now need to branch on
        | leave data before creating.
        */
        $attendanceExists = Attendance::where('user_id', $employee->id)
            ->where('att_date', $date)
            ->exists();

        if ($attendanceExists) {
            continue;
        }

        $leaveRequest = $approvedLeaveByUser->get($employee->id);

        if ($leaveRequest) {
            $status = $leaveRequest->leave_type; // 6 = Medical, 7 = Casual, ...
            $note   = $leaveRequest->reason;
        } else {
            // 33 = Holiday, 3 = Absent (existing default)
            $status = in_array($employee->group_id, $groupIdsOnLeave) ? 33 : 3;
            $note   = null;
        }

        $attendance = Attendance::create([
            'user_id'       => $employee->id,
            'att_date'      => $date,
            'status'        => $status,
            'day'           => 0,
            'note'          => $note,
            'shift_id'      => $employee->shift_id,
            'device_id'     => $employee->device_id,
            'group_id'      => $employee->group_id,
            'department_id' => $employee->department,
            'role_id'       => $employee->role_id,
        ]);

        Log::info('Attendance checked', [
            'employee_id'   => $employee->id,
            'attendance_id' => $attendance->id,
            'date'          => $date,
            'status'        => $status,
            'from_leave'    => (bool) $leaveRequest,
            'was_created'   => $attendance->wasRecentlyCreated,
        ]);
    }

    Log::info('CREATE DAILY ATTENDANCE FINISHED', [
        'date' => $date,
    ]);

    return true;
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
