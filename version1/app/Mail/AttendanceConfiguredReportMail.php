<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AttendanceConfiguredReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reportData;

    public function __construct($reportData)
    {
        $this->reportData = $reportData;
    }

    public function build()
    {
        return $this->subject(
                'Daily Attendance Report - '
                . ($this->reportData['branch'] ?? 'ALL')
                . ' - '
                . $this->reportData['date']
            )
            ->view('content.emails.attendance_configured_report')
            ->with([
                'date'                      => $this->reportData['date'],
                'branch'                    => $this->reportData['branch'],
                'totalEmployees'            => $this->reportData['totalEmployees'],
                'presentCount'              => $this->reportData['presentCount'],
                'absentCount'               => $this->reportData['absentCount'],
                'halfDayCount'              => $this->reportData['halfDayCount'],
                'medicalLeaveCount'         => $this->reportData['medicalLeaveCount'],
                'casualLeaveCount'          => $this->reportData['casualLeaveCount'],
                'specialCircumstancesCount' => $this->reportData['specialCircumstancesCount'],
                'extraDayCount'             => $this->reportData['extraDayCount'],
                'overTimeCount'             => $this->reportData['overTimeCount'],
                'missedPunchCount'          => $this->reportData['missedPunchCount'],
                'lateCount'                 => $this->reportData['lateCount'],
                'absentEmployees'           => $this->reportData['absentEmployees'],
                'lateEmployees'             => $this->reportData['lateEmployees'],
                'leaveEmployees'            => $this->reportData['leaveEmployees'],
            ]);
    }
}