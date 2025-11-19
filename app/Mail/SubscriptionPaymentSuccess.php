<?php

namespace App\Mail;

use App\Helpers\Helpers;
use App\Classes\SaveEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubscriptionPaymentSuccess extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $content;
    public $user;
    public $product;
    public $subject;

    public function __construct($user, $product)
    {
        $this->subject = 'Subscription payment confirmation';
        
        $url = config('app.url').'/websites';
        $text = 'Go to websites';

        $this->content = '
        <p>Dear '.$user->name .',</p>
        <p>Your payment of $ '.Helpers::formatPrice($product->price) .' has been received for '. strtolower($product->name) .' subscription.</p>'.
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
