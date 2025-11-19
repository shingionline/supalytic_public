<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubscriptionCancelled extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $user;
    public $product;
    public $message;
    public $subject;

    public function __construct($user, $product, $message)
    {
        $this->subject = 'Subscription cancelled';

        $url = config('app.url').'/subscriptions';
        $text = 'Go to subscriptions';

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>Your payment of $ '.Helpers::formatPrice($product->price) .' for '. strtolower($product->name) .' subscription has failed.</p>
        <p>We got the following message from the payment provider</p>
        <p><b>' . $message .'</b></p>
        <p>Because this is the third failed payment your subscription has been cancelled.</p>'.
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
