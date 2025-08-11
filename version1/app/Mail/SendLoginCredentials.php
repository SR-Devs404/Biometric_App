<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendLoginCredentials extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $userName;

    public $password;

    public $loginUrl;

    public function __construct($name, $userName, $password, $loginUrl)
    {
        $this->name = $name;
        $this->userName = $userName;
        $this->password = $password;
        $this->loginUrl = $loginUrl;

    }

    public function build()
    {
        return $this->subject('Your Login Credentials')
                    ->view('content.mailTemplate.loginCredential')
                    ->with([
                        'name' => $this->name,
                        'userName' => $this->userName,
                        'password' => $this->password,
                        'loginUrl' => $this->loginUrl,
                    ]);
    }
}
