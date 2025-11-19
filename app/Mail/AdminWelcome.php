<?php

namespace App\Mail;

use App\Helpers\Helpers;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AdminWelcome extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $content;

    public function __construct($user)
    {
        $this->user = $user;

        $url = config('app.url').'/secret/'.$user->id;
        $text = 'Login as ' . $user->name;

        $this->content = '
        <p>
        <b>Name:</b> '.$user->name . ' ' . $user->surname .'<br>
        <b>City:</b> '.$user->city .'<br>
        <b>Country:</b> '.$user->country .'<br>
        <b>Email:</b> '.$user->email .'<br>
        <b>IP:</b> '. Helpers::getIpAddress() .'<br>
        --------<br>'. Helpers::getAgent() .'<br>
        </p>'.Helpers::emailButton($url, $text);
    }


    public function build()
    {
        return $this->subject('New registration '.$this->user->name.' '.$this->user->surname)
                    ->view('emails.template');
    }

}
