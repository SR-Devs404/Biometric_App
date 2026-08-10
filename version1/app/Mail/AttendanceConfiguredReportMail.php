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
        return $this
            ->subject(
                'Attendance Report - '
                . $this->reportData['branch']
                . ' - '
                . $this->reportData['date']
            )
            ->view('content.emails.attendance_configured_report');
    }
}