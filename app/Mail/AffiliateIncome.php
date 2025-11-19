<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AffiliateIncome extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $user;
    public $project;
    public $amount;
    public $subject;

    public function __construct($user, $project, $amount)
    {
        $this->amount = $amount;

        $this->subject = "You've earned $ ".Helpers::formatPrice($this->amount);

        $url = config('app.url').'/transactions';
        $text = 'See transactions';

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>You have earned <b>$ '.Helpers::formatPrice($amount).'</b> from the affiliate program.</p>
        <p>Client - '.$project->user->name.' '.$project->user->surname.'</p>
        <p>Project - '.$project->title.'</p>
        <p>Thank you for promoting '.config('app.name').'.</p>'.
        Helpers::emailButton($url, $text);

        SaveEmail::save($user, $this->subject, $this->content);
    }


    public function build()
    {

        return $this->subject($this->subject)
                    ->bcc(config('app.support_email'),config('app.name'))
                    ->view('emails.template');
    }

}
