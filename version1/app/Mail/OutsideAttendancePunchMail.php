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
        $punchUrl = route('punch', [
            'token' => $this->outsideAttendance->punch_token
        ]);

        return $this->subject('Outside Attendance Punch Request')
            ->view('content.biometric.outsidePunch')
            ->with([
                'outsideAttendance' => $this->outsideAttendance,
                'punchUrl' => $punchUrl,
            ]);
    }
}