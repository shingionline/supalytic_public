<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class BankingUpdated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $user;
    public $subject;

    public function __construct($user)
    {
        $this->subject = 'Banking details updated';

        $url = config('app.url').'/profile';
        $text = 'Go to profile';

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>Your banking details have been updated to the following</p>
        <p>
        <div><b>Bank Name:</b> '.$user->bank_name.'</div>
        <div><b>Account Name:</b> '.$user->bank_account_name.'</div>
        <div><b>Account Number:</b> '.$user->bank_account_number.'</div>
        <div><b>Branch Code:</b> '.$user->bank_branch_code.'</div>
        </p>'.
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
