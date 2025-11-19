<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubscriptionPaymentFailed extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $user;
    public $product;
    public $message;
    public $subject;

    public function __construct($user, $product, $message)
    {
        $this->subject = 'Subscription payment failed';
        
        $url_1 = config('app.url').'/billing';
        $url_2 = config('app.url').'/subscriptions';
        $text_1 = 'Go to billing';
        $text_2 = 'Go to subscriptions';

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>Your payment of $ '.Helpers::formatPrice($product->price) .' for '. strtolower($product->name) .' subscription has failed.</p>
        <p>We got the following message from the payment provider</p>
        <p><b>' . $message .'</b></p>
        <p>You can change your card in the billing section if you need to.</p>
        <p>If you do not cancel the service, we\'ll try to charge your card again after 7 days.</p>'.
        Helpers::emailButton($url_1, $text_1) . 
        Helpers::emailButton($url_2, $text_2);

        SaveEmail::save($user, $this->subject, $this->content);
    }


    public function build()
    {
        return $this->subject($this->subject)
                    ->bcc(config('app.support_email'),config('app.name'))
                    ->view('emails.template');
    }

}
