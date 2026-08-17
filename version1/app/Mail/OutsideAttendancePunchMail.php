<?php

namespace App\Mail;

use App\Models\OutsideAttendance;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OutsideAttendancePunchMail extends Mailable
{
    use Queueable, SerializesModels;

    public OutsideAttendance $outsideAttendance;

    /**
     * Create a new message instance.
     */
    public function __construct(OutsideAttendance $outsideAttendance)
    {
        $this->outsideAttendance = $outsideAttendance;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        // FIXED: Generates the dynamic URL using your named route "outside-attendance.show"
        $punchUrl = route('outside-attendance.show', [
            'token' => $this->outsideAttendance->punch_token
        ]);

        return $this->subject('Action Required: Outside Attendance Punch Link')
            ->view('content.emails.outsidePunchNotification')
            ->with([
                'outsideAttendance' => $this->outsideAttendance,
                'punchUrl' => $punchUrl,
            ]);
    }
}
