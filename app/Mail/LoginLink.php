<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use App\Models\LoginRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class LoginLink extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $content;
    public $subject;

    public function __construct($user, $token)
    {
        $this->subject = 'Your login link';

        $url   = config('app.url').'/login/token/'.$token;
        $text  = 'Login';

        // create new login request
        $login = new LoginRequest;
        $login->user_id = $user->id;
        $login->token = $token;
        $login->save();

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>Please use the following link to login.</p>'.
        Helpers::emailButton($url, $text);

        SaveEmail::save($user, $this->subject, $this->content);
    }


    public function build()
    {

        return $this->subject($this->subject)
                    ->view('emails.template');
    }

}
