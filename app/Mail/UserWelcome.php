<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use App\Models\LoginRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserWelcome extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $content;
    public $subject;

    public function __construct($user)
    {
        $this->subject = 'Welcome to '.config('app.name');

        $token = md5(uniqid(random_int(1,1000000000), true));
        $url = config('app.url').'/login/token/'.$token;
        $text = 'Set my timezone';

        // create new login request
        $login = new LoginRequest;
        $login->user_id = $user->id;
        $login->token = $token;
        $login->save();

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>Welcome to '.config('app.name').'.</p>
        <p>We hope you find this to be the best way to see who\'s visiting your website.</p>
        <p>To get started please do the following:-</p>
        <p>
        <b>1.</b> Set timezone<br>
        <b>2.</b> Add website<br>
        <b>3.</b> Install tracking code<br>
        <b>4.</b> See website visitors<br>
        </p>
        <p>If you have any questions please reply to this email.</p>'.
        Helpers::emailButton($url, $text);

        SaveEmail::save($user, $this->subject, $this->content);
    }


    public function build()
    {

        return $this->subject($this->subject)
                    ->view('emails.template');
    }

}
