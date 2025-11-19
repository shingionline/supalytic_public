<?php

namespace App\Http\Controllers;

use Exception;
use Stripe\Charge;
use Stripe\Stripe;
use App\Models\User;
use Stripe\Customer;
use App\Models\Product;
use App\Helpers\Helpers;
use Stripe\StripeClient;
use App\Jobs\BroadcastJob;
use App\Models\Transaction;
use App\Models\Subscription;
use Illuminate\Http\Request;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionPaymentSuccess;

class SubscriptionController extends Controller
{
    const SUBSCRIPTION = 1;

    public function index()
    {
        $user = User::find(Auth::user()->id);
        $timezone = $user->timezone;

        if (is_null($timezone)) {
            $redirect = request()->getRequestUri();
            return view('pages.timezone', compact('user', 'redirect'));
        }

        $days_left = $user->days_left();

        return view('pages.subscriptions', compact('days_left'));
    }

    public function stripe_key()
    {
        return env('STRIPE_KEY');
    }

    public function check()
    {
        try {

            $user = User::find(Auth::user()->id);

            // no sites left
            if ($user->sites_left() < 1) {

                return response()->json([
                    'message' => $this->upgradeMessage()
                ], 400);
            }

            // there are sites left
            return response()->json([
                'success' => true
            ], 200);
        } catch (Exception $e) {

            // there was an error
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function upgradeMessage()
    {
        return 'Website limit reached. Please upgrade subscription.';
    }

    public function get()
    {
        $user = Auth::user();
        $user_id = $user->id;

        $is_admin = ($user->account == 'Admin') ? true : false;

        $data = ($is_admin) ? Subscription::orderBy('id', 'desc') : Subscription::where('user_id', $user_id)->orderBy('id', 'desc');
        $data->with('product');
        return $data->get();
    }

    public function get_products()
    {
        return Product::orderBy('id', 'asc')->get();
    }

    public function buy($id)
    {
        $user = Auth::user();

        $product = Product::find($id);

        $cards = ($user->stripe_customer_id) ? $this->getStripeCards($user->stripe_customer_id) : 0;

        if (is_array($cards)) $cards = count($cards);

        return view('pages.buy-subscription', compact('product', 'cards'));
    }

    public function getStripeCards($customer_id)
    {
        try {
            $stripe = new StripeClient(env('STRIPE_SECRET'));
            return $stripe->customers->allSources(
                $customer_id,
                ['object' => 'card']
            )->data;
        } catch (Exception $e) {
            return [];
        }
    }

    public function cancel(Request $request)
    {
        try {

            $data = $request->all();

            $subscription_id = $data['subscription']['id'];

            $subscription = Subscription::find($subscription_id);
            $subscription->delete();

            $response = [
                'success' => true,
            ];
        } catch (Exception $e) {

            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function update(Request $request)
    {
        try {

            $data = $request->all();

            $new_product_id  = $data['subscription']['product_id'];
            $subscription_id = $data['subscription']['id'];

            $subscription = Subscription::find($subscription_id);
            $subscription->product_id = $new_product_id;
            $subscription->save();

            $response = [
                'success' => true,
            ];
        } catch (Exception $e) {

            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function payment(Request $request)
    {
        $user = Auth::user();

        $data = $request->all();

        $id = $data['product_id'];
        $stripeToken = $data['stripeToken'];

        $product = Product::where('id', $id)->first();

        $amount_to_pay = $product->price;

        // try to make the payment
        $payment_response = $this->stripePayment($stripeToken, $product, $amount_to_pay);

        if ($payment_response['success']) {

            $user_id = $user->id;

            // cancel any existing subscriptions
            Subscription::where('user_id', $user_id)->delete();

            // create subscription
            $subscription = new Subscription;
            $subscription->user_id = $user_id;
            $subscription->product_id = $product->id;
            $subscription->save();

            // record transaction
            $transaction = new Transaction;
            $transaction->transaction_type_id = self::SUBSCRIPTION;
            $transaction->user_id = $user_id;
            $transaction->amount = $amount_to_pay;
            $transaction->save();

            // record payment
            $this->recordSubscriptionPayment($subscription, $payment_response);

            // send confirmation email
            Mail::to($user->email)->send(new SubscriptionPaymentSuccess($user, $product));
        }

        return response()->json($payment_response);
    }

    protected function stripePayment($stripeToken, $product, $amount_to_pay)
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $user = Auth::user();

            $user = User::find($user->id);

            if (!$stripeToken) {

                Charge::create([
                    "amount" => 100 * $amount_to_pay,
                    "currency" => "usd",
                    "customer" => $user->stripe_customer_id,
                    "description" => $product->description
                ]);

                return $response = [
                    'success' => true,
                    'message' => 'succeeded'
                ];
            } else if ($user->stripe_customer_id) {

                $customer = Customer::retrieve($user->stripe_customer_id);

                // check if customer has any billing sources
                $stripe = new StripeClient(env('STRIPE_SECRET'));
                $cards = $stripe->customers->allSources(
                    $user->stripe_customer_id,
                    ['object' => 'card']
                );

                // if customer has no billing sources, add one
                $stripe = new StripeClient(env('STRIPE_SECRET'));
                if (count($cards->data) == 0) {
                    $stripe->customers->createSource(
                        $user->stripe_customer_id,
                        ['source' => $stripeToken]
                    );
                }
            } else {
                $customer = Customer::create([
                    'name' => $user->name . ' ' . $user->surname,
                    'email' => $user->email,
                    'source' => $stripeToken
                ]);

                $user->stripe_customer_id = $customer->id;
                $user->save();
            }

            Charge::create([
                "amount" => 100 * $amount_to_pay,
                "currency" => "usd",
                "customer" => $customer->id,
                "description" => $product->description
            ]);

            $response = [
                'success' => true,
                'message' => 'succeeded'
            ];

            return $response;
        } catch (Exception $e) {

            $error_message = $e->getMessage();
            $response = [
                'success' => false,
                'message' => $error_message
            ];

            return $response;
        }
    }

    public function recordSubscriptionPayment($subscription, $response)
    {
        $period = date('F Y');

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
