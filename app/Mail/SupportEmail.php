<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Queue\ShouldQueue;

class SupportEmail extends Mailable implements ShouldQueue
{
    use SerializesModels;

    public $user;
    public $content;
    public $message;

    public function __construct($user,$message)
    {

        $this->user = $user;
        $this->message = $message;

        if ($this->message['to'] == config('app.support_email')) {
            $this->content = '
        <p>'.nl2br($message['message']) .'</p>
        <p><b>'.$user['name'] . ' ' . $user['surname'] . '</b></p>
        <p>'.$user['email'].'</p>';
        
        } else {
            $this->content = '
        <p>Dear '.$user['name'] . ',</p>
        <p>We have received your message below and you will get a reply shortly.</p>
        <p>-----------------</p>
        <p>'.nl2br($message['message']) .'</p>
        ';
        }
    }


    public function build()
    {
                
        $email = $this->subject(config('app.name').' website support');

        if ($this->message['to'] == config('app.support_email')) {
            $email->from(config('app.support_email'), $this->user->name.' '.$this->user->surname);
            $email->bcc(config('app.support_email'),config('app.name'));
            $email->replyTo($this->user->email, $this->user->name.' '.$this->user->surname);
        }

        else $email->replyTo(config('app.support_email'), config('app.name'));
        $email->view('emails.template');

        return $email;         
                    
    }

}
