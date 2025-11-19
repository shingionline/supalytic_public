<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $subject;

    public function __construct($message)
    {
        $this->subject = 'Log email';

        $this->content = $message;
    }

    public function build()
    {
        return $this->subject($this->subject)
                    ->view('emails.template');
    }

}
