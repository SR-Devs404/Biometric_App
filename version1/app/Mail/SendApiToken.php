<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendApiToken extends Mailable
{
    use Queueable, SerializesModels;

    public $apiToken;
    public $company;

    public function __construct($apiToken, $company)
    {
        $this->apiToken = $apiToken;
        $this->company = $company;
    }

    public function build()
    {
        return $this->subject('Your Biometric API Token')
                    ->view('content.authentications.emailTemplate')
                    ->with([
                        'apiToken' => $this->apiToken,
                        'company' => $this->company
                    ]);
    }

}
