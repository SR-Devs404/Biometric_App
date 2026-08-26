<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AttendanceConfiguredReportMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Attendance report data
     */
    public $reportData;

    /**
     * Create a new message instance.
     */
    public function __construct($reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject(
                'Attendance Report - '
                . ($this->reportData['branch'] ?? 'ALL')
                . ' - '
                . ($this->reportData['date'] ?? now()->format('Y-m-d'))
            )
            ->view('content.emails.attendance_configured_report')
            ->with($this->reportData);
    }
}