<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Models\EmailSent;
use App\Classes\SaveEmail;
use App\Jobs\BroadcastJob;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class InstallCode extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $site;
    public $subject;
    public $content;

    public function __construct($user, $site)
    {
        $this->user = $user;
        $this->site = $site;

        $this->subject = 'Tracking code for ' . $this->site->name;

        $url = config('app.url') . '/websites';
        $text = 'Go to dashboard';

        $this->content = '
        <p>Dear ' . $user->name . ',</p>
        <p>It looks like the tracking code for <b>' . $site->name . '</b> has not been installed.</p>
        <p>Please install the tracking code to see a live feed of your website visitors.</p>
        <p>If you have any questions please reply to this email.</p>' .
        Helpers::emailButton($url, $text);

        SaveEmail::save($user, $this->subject, $this->content);
    }

    public function build()
    {
        return $this->subject($this->subject)
            ->view('emails.template');
    }
}
