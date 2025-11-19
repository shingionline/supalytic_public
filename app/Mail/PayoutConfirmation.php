<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PayoutConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $user;
    public $amount;
    public $subject;

    public function __construct($user, $amount, $reference)
    {
        $this->subject = 'Payment confirmation';

        $this->amount = $amount;

        $url = config('app.url').'/transactions';
        $text = 'See transactions';

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p><b>R '.Helpers::formatPrice($amount).'</b> has been paid to the following bank account.</p>
        <p>
        <div><b>Bank Name:</b> '.$user->bank_name.'</div>
        <div><b>Account Name:</b> '.$user->bank_account_name.'</div>
        <div><b>Account Number:</b> '.$user->bank_account_number.'</div>
        <div><b>Branch Code:</b> '.$user->bank_branch_code.'</div>
        </p>
        <p>Reference '.$reference.'</p>
        <p>The funds should reflect in your account within 24-48 hours.</p>
        <p>Thank you for using '.config('app.name').'.</p>'.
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
