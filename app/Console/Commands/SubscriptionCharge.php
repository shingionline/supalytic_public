<?php

namespace App\Console\Commands;

use Exception;
use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Transaction;
use App\Models\Subscription;
use Illuminate\Console\Command;
use App\Mail\SubscriptionCancelled;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionPaymentFailed;
use App\Mail\SubscriptionPaymentSuccess;

class SubscriptionCharge extends Command
{
    protected $signature = 'subscription:charge';

    protected $description = 'Charge subscription payments';

    const SUBSCRIPTION = 1;

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $day = date('j');
        $period = date('F Y');

        echo "Period: " . $period . "\n";

        $subscriptions = Subscription::orderBy('id', 'asc')
                            ->with('user')
                            ->with('product')
                            ->get();

        foreach ($subscriptions as $subscription) {

            $check = SubscriptionPayment::where('subscription_id', $subscription->id)
            ->where('result', 'succeeded')
            ->where('period', $period)
            ->first();

            if (!$check) {
                
                try {

                    Stripe::setApiKey(env('STRIPE_SECRET'));

                    $result = Charge::create ([
                        "amount" => 100 * $subscription->product->price,
                        "currency" => "usd",
                        "customer" => $subscription->user->stripe_customer_id,
                        "description" => $subscription->product->description
                    ]);

                    // record transaction
                    $this->recordTransaction($subscription);

                    // send success email
                    $this->sendSuccessEmail($subscription);

                    $response = [
                        'success' => true,
                        'message' => $result->status
                    ];

                } catch (Exception $e) {

                    $message = $e->getMessage();

                    // send failed email
                    if ($day == 14) {
                        $this->sendCancelledEmail($subscription, $message);
                        $subscription->delete();
                    } else $this->sendFailedEmail($subscription, $message);

                    $response = [
                        'success' => false,
                        'message' => $message
                    ];
                }

                $this->recordChargeAttempt($subscription, $response, $period);

                $this->showOutput($subscription->id, $response['message']);

            } else $this->showOutput($subscription->id, 'Already charged');
            
        }

    }

    public function sendSuccessEmail($subscription) 
    {
        Mail::to($subscription->user->email)->send(new SubscriptionPaymentSuccess($subscription->user, $subscription->product));
    }

    public function sendFailedEmail($subscription, $message) 
    {
        Mail::to($subscription->user->email)->send(new SubscriptionPaymentFailed($subscription->user, $subscription->product, $message));
    }

    public function sendCancelledEmail($subscription, $message) 
    {
        Mail::to($subscription->user->email)->send(new SubscriptionCancelled($subscription->user, $subscription->product, $message));
    }

    public function recordTransaction($subscription) 
    {
        $transaction = new Transaction;
        $transaction->transaction_type_id = self::SUBSCRIPTION;
        $transaction->user_id = $subscription->user_id;
        $transaction->amount  = $subscription->product->price;
        $transaction->save();
    }

    public function showOutput($subscription_id, $message) 
    {
        echo "Subscription ID: " . $subscription_id . " - " . $message . "\n";
    }

    public function recordChargeAttempt($subscription, $response, $period) 
    {
        SubscriptionPayment::firstOrCreate(
            [
                'subscription_id' => $subscription->id,
                'period' => $period,
                'amount' => $subscription->product->price,
                'result' => $response['message']
            ]
        );
    }
    
}
