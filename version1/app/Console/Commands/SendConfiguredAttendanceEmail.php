<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmailConfiguration;
use App\Models\Employee;
use App\Models\Attendance;
use App\Mail\AttendanceConfiguredReportMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendConfiguredAttendanceEmail extends Command
{
    protected $signature = 'attendance:send-configured-email';

    protected $description = 'Send attendance reports according to Email Configuration';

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
                    ->get();

                /*
                |--------------------------------------------------------------------------
                | ATTENDANCE COUNTS
                |--------------------------------------------------------------------------
                */

                /*
                | Present
                | Status 5 = Present
                | Status 13 = Overtime
                |
                | OT is also considered Present.
                */

                $presentCount = $attendance
                    ->whereIn('status', [5, 13])
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | ABSENT
                |--------------------------------------------------------------------------
                */

                $absentCount = $attendance
                    ->where('status', 3)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | HALF DAY
                |--------------------------------------------------------------------------
                */

                $halfDayCount = $attendance
                    ->where('status', 4)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | MEDICAL LEAVE
                |--------------------------------------------------------------------------
                */

                $medicalLeaveCount = $attendance
                    ->where('status', 6)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | CASUAL LEAVE
                |--------------------------------------------------------------------------
                */

                $casualLeaveCount = $attendance
                    ->where('status', 7)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | SPECIAL CIRCUMSTANCES
                |--------------------------------------------------------------------------
                */

                $specialCircumstancesCount = $attendance
                    ->where('status', 8)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | EXTRA DAY
                |--------------------------------------------------------------------------
                */

                $extraDayCount = $attendance
                    ->where('status', 12)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | OVERTIME
                |--------------------------------------------------------------------------
                */

                $overTimeCount = $attendance
                    ->where('status', 13)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | MISSED PUNCH
                |--------------------------------------------------------------------------
                */

                $missedPunchCount = $attendance
                    ->where('missed_punch', 1)
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | ABSENT EMPLOYEE LIST
                |--------------------------------------------------------------------------
                */

                $absentEmployees = $attendance
                    ->where('status', 3)
                    ->map(function ($attendance) {

                        return [
                            'employee_code' =>
                                $attendance->userInfo->employee_code ?? '',

                            'name' =>
                                $attendance->userInfo->name ?? '',

                            'department' =>
                                $attendance->departmentInfo->name ?? '',

                            'branch' =>
                                $attendance->deviceInfo->branch ?? '',

                            'device' =>
                                $attendance->deviceInfo->location ?? '',
                        ];

                    })
                    ->values();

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

                    'absentEmployees' =>
                        $absentEmployees,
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