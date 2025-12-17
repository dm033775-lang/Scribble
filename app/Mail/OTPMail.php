<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OTPMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $senderName;

    public function __construct(string $otp, string $senderName = 'Moreno')
    {
        $this->otp = $otp;
        $this->senderName = $senderName;
    }

    public function build()
    {
        return $this->subject('Your OTP Code from ' . $this->senderName)
                    ->view('emails.otp')
                    ->with([
                        'otp' => $this->otp,
                        'senderName' => $this->senderName,
                    ]);
    }
}
