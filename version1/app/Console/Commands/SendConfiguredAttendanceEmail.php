<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmailConfiguration;
use App\Models\Employee;
use App\Models\Attendance;
use App\Mail\AttendanceConfiguredReportMail;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendConfiguredAttendanceEmail extends Command
{
    protected $signature = 'attendance:send-configured-email';

    protected $description = 'Send attendance reports according to Email Configuration';

    /**
     * Status codes treated as "Present" for the summary count. Overtime
     * (13) is still a working day, not an absence, so it's counted here
     * too — it's also broken out into its own summary row separately.
     * Late is no longer a distinct status; a late employee stays status
     * 5 (Present) with late_time/late_minutes populated, so no separate
     * code is needed here for that.
     */
    private const PRESENT_STATUSES = [5, 13];

    private const MISSED_PUNCH_STATUS = 27;

    public function handle()
    {
        Log::info('ATTENDANCE EMAIL COMMAND STARTED', [
    'time' => Carbon::now()->format('Y-m-d H:i:s'),
]);
        $currentTime = Carbon::now()->format('H:i');
        $today = Carbon::today()->toDateString();

        $this->info("Current Time: {$currentTime}");
        $this->info("Date: {$today}");

        /*
        |--------------------------------------------------------------------------
        | BACKFILL TODAY'S ATTENDANCE ROWS
        |--------------------------------------------------------------------------
        | Without this, any employee who never punched (or whose row was
        | never created for some other reason) has NO Attendance row for
        | today at all — which means they silently vanish from every
        | count below instead of showing up as Absent. finalizeAttendance
        | creates a default (status 3 = Absent) row for anyone missing
        | one, and recalculates from punches for anyone who has some.
        | Safe to call repeatedly — it does nothing for rows that already
        | exist and are already correct.
        */
        try {
            app(AttendanceService::class)->finalizeAttendance($today);
        } catch (Throwable $e) {
            Log::error('ATTENDANCE EMAIL: finalizeAttendance backfill failed', [
                'date'  => $today,
                'error' => $e->getMessage(),
            ]);
            // Don't abort the whole command over this — fall through to
            // the defensive per-employee counting below, which still
            // produces a correct report even if some rows are missing.
        }

        /*
        |--------------------------------------------------------------------------
        | GET ACTIVE ATTENDANCE EMAIL CONFIGURATIONS
        |--------------------------------------------------------------------------
        */

        $configurations = EmailConfiguration::where('status', 1)
            ->where('report_type', 1) // 1 = Attendance
            ->where('frequency', 1)   // 1 = Daily
            ->get();

        if ($configurations->isEmpty()) {

            $this->info(
                'No active attendance email configurations found.'
            );

            return Command::SUCCESS;
        }

        /*
        |--------------------------------------------------------------------------
        | PROCESS EACH CONFIGURATION
        |--------------------------------------------------------------------------
        */

        foreach ($configurations as $configuration) {

            try {

                /*
                |--------------------------------------------------------------------------
                | CHECK CONFIGURED SEND TIME
                |--------------------------------------------------------------------------
                */

                $configuredTime = Carbon::parse(
                    $configuration->send_time
                )->format('H:i');

                if ($configuredTime !== $currentTime) {
                    continue;
                }

                $branchName = $configuration->branch;

                $this->info(
                    "Configuration {$configuration->id} matched"
                );

                $this->info(
                    'Branch: ' .
                    ($branchName ?: 'ALL')
                );

                /*
                |--------------------------------------------------------------------------
                | EMPLOYEE QUERY
                |--------------------------------------------------------------------------
                |
                | Employee does NOT contain branch.
                |
                | Employee
                |    |
                |    | device_id
                |    ↓
                | Device
                |    |
                |    | branch
                |
                |--------------------------------------------------------------------------
                */

                $employeeQuery = Employee::where('status', 1)
                    ->whereNotNull('shift_id');

                /*
                |--------------------------------------------------------------------------
                | BRANCH FILTER
                |--------------------------------------------------------------------------
                |
                | If configuration.branch is empty:
                |     ALL branches
                |
                | If configuration.branch = Salem:
                |     Only employees whose device belongs to Salem
                |
                |--------------------------------------------------------------------------
                */

                if (!empty($branchName)) {

                    $employeeQuery->whereHas(
                        'deviceInfo',
                        function ($query) use ($branchName) {

                            $query->where(
                                'branch',
                                $branchName
                            );
                        }
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | GET EMPLOYEES
                |--------------------------------------------------------------------------
                */

                $employees = $employeeQuery
                    ->with('deviceInfo')
                    ->get();

                $employeeIds = $employees->pluck('id');

                $totalEmployees = $employees->count();

                /*
                |--------------------------------------------------------------------------
                | NO EMPLOYEES
                |--------------------------------------------------------------------------
                */

                if ($totalEmployees == 0) {

                    $this->warn(
                        "Configuration {$configuration->id}: No employees found."
                    );

                    Log::warning(
                        'Attendance email skipped - no employees found',
                        [
                            'configuration_id' =>
                                $configuration->id,

                            'branch' =>
                                $branchName ?: 'ALL',

                            'date' =>
                                $today,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | GET TODAY ATTENDANCE
                |--------------------------------------------------------------------------
                */

                $attendance = Attendance::whereDate(
                        'att_date',
                        $today
                    )
                    ->whereIn(
                        'user_id',
                        $employeeIds
                    )
                    ->with([
                        'userInfo',
                        'deviceInfo',
                        'shiftInfo',
                        'groupInfo',
                        'departmentInfo',
                        'statusInfo'
                    ])
                    ->get()
                    ->keyBy('user_id');

                /*
                |--------------------------------------------------------------------------
                | ATTENDANCE COUNTS — DEFENSIVE, PER-EMPLOYEE
                |--------------------------------------------------------------------------
                | Iterate over the FULL employee list (not just whatever
                | Attendance rows happen to exist) so an employee with no
                | row at all still counts as Absent instead of vanishing
                | from every bucket. finalizeAttendance() above should
                | already prevent missing rows, but this loop keeps the
                | report correct even if a row is missing for any reason.
                |--------------------------------------------------------------------------
                */

                $presentCount              = 0;
                $absentCount               = 0;
                $halfDayCount              = 0;
                $medicalLeaveCount         = 0;
                $casualLeaveCount          = 0;
                $specialCircumstancesCount = 0;
                $extraDayCount             = 0;
                $overTimeCount             = 0;
                $missedPunchCount          = 0;
                $lateCount                 = 0;

                $absentEmployees = collect();
                $lateEmployees   = collect();
                $leaveEmployees  = collect();

                foreach ($employees as $employee) {

                    $att = $attendance->get($employee->id);

                    // No row at all for today (shouldn't normally happen
                    // now that finalizeAttendance runs above) — treat as
                    // Absent (status 3), same default finalizeAttendance
                    // itself uses.
                    $status      = $att->status ?? 3;
                    $missedPunch = $att->missed_punch ?? 0;

                    if (in_array($status, self::PRESENT_STATUSES)) {
                        $presentCount++;
                    }

                    if ($status == 3) {
                        $absentCount++;

                        $absentEmployees->push([
                            'employee_code' => $employee->employee_code ?? '',
                            'name'          => $employee->name ?? '',
                            'department'    => $att->departmentInfo->name ?? '',
                            'branch'        => $employee->deviceInfo->branch ?? '',
                            'device'        => $employee->deviceInfo->location ?? '',
                        ]);
                    }

                    if ($status == 4)  { $halfDayCount++; }
                    if ($status == 6)  { $medicalLeaveCount++; }
                    if ($status == 7)  { $casualLeaveCount++; }
                    if ($status == 8)  { $specialCircumstancesCount++; }
                    if ($status == 12) { $extraDayCount++; }
                    if ($status == 13) { $overTimeCount++; }

                    // Status 27 is the authoritative "confirmed missed
                    // punch" signal set by AttendanceService. The
                    // missed_punch flag is also checked as a fallback in
                    // case any older row only has the flag set without
                    // the status having been updated.
                    if ($status == self::MISSED_PUNCH_STATUS || $missedPunch == 1) {
                        $missedPunchCount++;
                    }

                    // Late is no longer a separate status code — it's
                    // determined purely by whether late_time was
                    // actually populated by AttendanceService (null/empty
                    // = on time, has a value = late by that much).
                    if (!empty($att->late_time)) {
                        $lateCount++;

                        $lateEmployees->push([
                            'employee_code' => $employee->employee_code ?? '',
                            'name'          => $employee->name ?? '',
                            'department'    => $att->departmentInfo->name ?? '',
                            'in_time'       => $att->in_time ?? '',
                            'late_time'     => $att->late_time ?? '',
                            'late_minutes'  => $att->late_minutes ?? '',
                        ]);
                    }

                    // ML/CL/Leave — combined list with reason. The reason
                    // was written into attendance.note by
                    // createDailyAttendance() when it pulled the approved
                    // LeaveRequest for this date, so no extra join is
                    // needed here. If this attendance row instead came
                    // from a punch (updateAttendanceAfterPunch) rather
                    // than the daily-creation backfill, note will be
                    // empty even for an approved leave — see caveat below.
                    if (in_array($status, [6, 7])) {

                        $leaveEmployees->push([
                            'employee_code' => $employee->employee_code ?? '',
                            'name'          => $employee->name ?? '',
                            'department'    => $att->departmentInfo->name ?? '',
                            'leave_type'    => $status == 6 ? 'Medical Leave' : 'Casual Leave',
                            'reason'        => $att->note ?? '',
                        ]);
                    }
                }

                $absentEmployees = $absentEmployees->values();
                $leaveEmployees  = $leaveEmployees->values();
                $lateEmployees   = $lateEmployees->values();

                /*
                |--------------------------------------------------------------------------
                | EMAIL TO
                |--------------------------------------------------------------------------
                */

                $emailTo = $this->parseEmails(
                    $configuration->email_to
                );

                /*
                |--------------------------------------------------------------------------
                | EMAIL CC
                |--------------------------------------------------------------------------
                */

                $emailCc = $this->parseEmails(
                    $configuration->email_cc
                );

                /*
                |--------------------------------------------------------------------------
                | CHECK EMAIL
                |--------------------------------------------------------------------------
                */

                if (empty($emailTo)) {

                    $this->error(
                        "Configuration {$configuration->id}: email_to is empty."
                    );

                    Log::warning(
                        'Attendance email skipped because email_to is empty',
                        [
                            'configuration_id' =>
                                $configuration->id,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | REPORT DATA
                |--------------------------------------------------------------------------
                */

                $reportData = [

                    'configurationId' =>
                        $configuration->id,

                    'branch' =>
                        $branchName ?: 'ALL',

                    'date' =>
                        $today,

                    'totalEmployees' =>
                        $totalEmployees,

                    'presentCount' =>
                        $presentCount,

                    'absentCount' =>
                        $absentCount,

                    'halfDayCount' =>
                        $halfDayCount,

                    'medicalLeaveCount' =>
                        $medicalLeaveCount,

                    'casualLeaveCount' =>
                        $casualLeaveCount,

                    'specialCircumstancesCount' =>
                        $specialCircumstancesCount,

                    'extraDayCount' =>
                        $extraDayCount,

                    'overTimeCount' =>
                        $overTimeCount,

                    'missedPunchCount' =>
                        $missedPunchCount,

                    'lateCount' =>
                        $lateCount,

                    'absentEmployees' =>
                        $absentEmployees,

                    'lateEmployees' =>
                        $lateEmployees,

                    'leaveEmployees' =>
                        $leaveEmployees,
                ];

                /*
                |--------------------------------------------------------------------------
                | CONSOLE OUTPUT
                |--------------------------------------------------------------------------
                */

                $this->info(
                    "Total Employees: {$totalEmployees}"
                );

                $this->info(
                    "Present: {$presentCount}"
                );

                $this->info(
                    "Absent: {$absentCount}"
                );

                $this->info(
                    "Half Day: {$halfDayCount}"
                );

                $this->info(
                    "Medical Leave: {$medicalLeaveCount}"
                );

                $this->info(
                    "Casual Leave: {$casualLeaveCount}"
                );

                $this->info(
                    "Special Circumstances: {$specialCircumstancesCount}"
                );

                $this->info(
                    "Extra Day: {$extraDayCount}"
                );

                $this->info(
                    "Overtime: {$overTimeCount}"
                );

                $this->info(
                    "Missed Punch: {$missedPunchCount}"
                );

                $this->info(
                    "Late Punch: {$lateCount}"
                );

                /*
                |--------------------------------------------------------------------------
                | ABSENT LIST - CONSOLE
                |--------------------------------------------------------------------------
                */

                if ($absentEmployees->isNotEmpty()) {

                    $this->info(
                        'Absent Employees:'
                    );

                    foreach ($absentEmployees as $employee) {

                        $this->info(
                            $employee['employee_code']
                            . ' - '
                            . $employee['name']
                            . ' - '
                            . $employee['department']
                        );
                    }

                } else {

                    $this->info(
                        'No Absent Employees'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | LATE PUNCH LIST - CONSOLE
                |--------------------------------------------------------------------------
                */

                if ($lateEmployees->isNotEmpty()) {

                    $this->info(
                        'Late Punch Employees:'
                    );

                    foreach ($lateEmployees as $employee) {

                        $this->info(
                            $employee['employee_code']
                            . ' - '
                            . $employee['name']
                            . ' - in at '
                            . $employee['in_time']
                            . ' (late by '
                            . $employee['late_minutes']
                            . ' min)'
                        );
                    }

                } else {

                    $this->info(
                        'No Late Punch Employees'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | LEAVE LIST (ML/CL) - CONSOLE
                |--------------------------------------------------------------------------
                */

                if ($leaveEmployees->isNotEmpty()) {

                    $this->info(
                        'Leave Employees:'
                    );

                    foreach ($leaveEmployees as $employee) {

                        $this->info(
                            $employee['employee_code']
                            . ' - '
                            . $employee['name']
                            . ' - '
                            . $employee['leave_type']
                            . ' - '
                            . $employee['reason']
                        );
                    }

                } else {

                    $this->info(
                        'No Leave Employees'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | SEND EMAIL
                |--------------------------------------------------------------------------
                */

                Mail::to($emailTo)
                    ->cc($emailCc)
                    ->send(
                        new AttendanceConfiguredReportMail(
                            $reportData
                        )
                    );

                /*
                |--------------------------------------------------------------------------
                | SUCCESS
                |--------------------------------------------------------------------------
                */

                $this->info(
                    "Email sent successfully for Configuration {$configuration->id}"
                );

                /*
                |--------------------------------------------------------------------------
                | LOG
                |--------------------------------------------------------------------------
                */

                Log::info(
                    'Attendance Email Sent',
                    [

                        'configuration_id' =>
                            $configuration->id,

                        'branch' =>
                            $branchName ?: 'ALL',

                        'date' =>
                            $today,

                        'email_to' =>
                            $emailTo,

                        'email_cc' =>
                            $emailCc,

                        'total_employees' =>
                            $totalEmployees,

                        'present' =>
                            $presentCount,

                        'absent' =>
                            $absentCount,

                        'half_day' =>
                            $halfDayCount,

                        'medical_leave' =>
                            $medicalLeaveCount,

                        'casual_leave' =>
                            $casualLeaveCount,

                        'special_circumstances' =>
                            $specialCircumstancesCount,

                        'extra_day' =>
                            $extraDayCount,

                        'overtime' =>
                            $overTimeCount,

                        'missed_punch' =>
                            $missedPunchCount,

                        'late_punch' =>
                            $lateCount,
                    ]
                );

            } catch (Throwable $e) {
                

                /*
                |--------------------------------------------------------------------------
                | ERROR
                |--------------------------------------------------------------------------
                */

                $this->error(
                    "Configuration {$configuration->id} failed: "
                    . $e->getMessage()
                );

                Log::error(                    
                    'Attendance Email Failed',
                    [

                        'configuration_id' =>
                            $configuration->id,

                        'branch' =>
                            $configuration->branch ?: 'ALL',

                        'error' =>
                            $e->getMessage(),

                        'trace' =>
                            $e->getTraceAsString(),
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | CONTINUE NEXT CONFIGURATION
                |--------------------------------------------------------------------------
                */

                continue;
            }
        }

        return Command::SUCCESS;
    }


    /*
    |--------------------------------------------------------------------------
    | PARSE EMAIL ADDRESSES
    |--------------------------------------------------------------------------
    |
    | Supports:
    |
    | admin@test.com
    |
    | admin@test.com,manager@test.com
    |
    | admin@test.com;manager@test.com
    |
    |--------------------------------------------------------------------------
    */

    private function parseEmails($emails)
    {
        if (empty($emails)) {
            return [];
        }

        /*
        | Convert ; and new lines to comma
        */

        $emails = str_replace(
            [';', "\n", "\r"],
            ',',
            $emails
        );

        /*
        | Convert string to array
        */

        $emails = explode(
            ',',
            $emails
        );

        /*
        | Remove spaces
        */

        $emails = array_map(
            'trim',
            $emails
        );

        /*
        | Keep only valid email addresses
        */

        $emails = array_filter(
            $emails,
            function ($email) {

                return filter_var(
                    $email,
                    FILTER_VALIDATE_EMAIL
                );
            }
        );

        /*
        | Remove duplicate emails
        */

        return array_values(
            array_unique($emails)
        );
    }
}
