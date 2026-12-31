<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    // だれに送るか(名前)を受け取る
    public function __construct(public string $userName)
    {
    }

    // 封筒:メールの題名
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'ご登録ありがとうございます');
    }

    // 中身:本文は resources/views/emails/welcome.blade.php
    public function content(): Content
    {
        return new Content(view: 'emails.welcome');
    }
}
