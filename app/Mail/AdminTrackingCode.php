<?php

namespace App\Mail;

use App\Models\User;
use App\Helpers\Helpers;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AdminTrackingCode extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $site;
    public $subject;
    public $content;

    public function __construct($site, $message)
    {
        $this->site = $site;

        $this->subject = $message . ' - ' . $this->site->name;
        
        $user = User::find($site->user_id);

        $url = config('app.url').'/secret/'.$user->id;
        $text = 'View sites';

        $this->content = '
        <p>
        <b>Site name:</b> '.$site->name .'<br>
        <b>Site ID:</b> '.$site->id .'<br>
        <b>Owner:</b> '.$user->name . ' ' . $user->surname .'<br>
        <b>City:</b> '.$user->city .'<br>
        <b>Country:</b> '.$user->country .'<br>
        <b>Email:</b> '.$user->email .'<br>
        <b>IP:</b> '. Helpers::getIpAddress() .'<br>
        --------<br>'. Helpers::getAgent() .'<br>
        </p>'.Helpers::emailButton($url, $text);
    }


    public function build()
    {
        return $this->subject($this->subject)
                    ->view('emails.template');
    }

}
