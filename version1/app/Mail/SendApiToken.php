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

    public $apiUrl;

    public function __construct($apiToken, $company, $apiUrl)
    {
        $this->apiToken = $apiToken;
        $this->company = $company;
        $this->apiUrl = $apiUrl;

    }

    public function build()
    {
        return $this->subject('Your Biometric API Token')
                    ->view('content.authentications.emailTemplate')
                    ->with([
                        'apiToken' => $this->apiToken,
                        'company' => $this->company,
                        'apiUrl' => $this->apiUrl,
                    ]);
    }

}
