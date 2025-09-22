<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailForgotPass extends Mailable
{
    use Queueable, SerializesModels;
    private $data=[];
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data=$data;
    }
    public function build(){
        $resetUrl = url('/member/reset-password'.'?email=' . $this->data['email']);
        return $this->from('congnguyenvan522@gmail.com','Lấy lại Password ')
        ->subject($this->data['subject'])
        ->view('emails.forgotpass')->with([
            'email'    => $this->data['email'],
            'resetUrl' => $resetUrl
            ]);
    }
}
