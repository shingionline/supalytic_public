<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TrialEnded extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $content;

    public function __construct($user)
    {
        $this->subject = 'Your trial has ended';

        $url = config('app.url') . '/subscriptions';
        $text = 'Get a subscription';

        $this->content = '
        <p>Dear ' . $user->name . ',</p>
        <p>We hope you\'ve enjoyed using Supalytic. Your free trial has now ended.</p>
        <p>Please order a subscription to continue monitoring your websites.</p>' .
        Helpers::emailButton($url, $text);

        SaveEmail::save($user, $this->subject, $this->content);
    }


    public function build()
    {
        return $this->subject($this->subject)
            ->bcc(config('app.support_email'), config('app.name'))
            ->view('emails.template');
    }
}
