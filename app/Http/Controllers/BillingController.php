<?php

namespace App\Http\Controllers;

use Exception;
use Stripe\Stripe;
use App\Models\User;
use Stripe\Customer;
use Stripe\StripeClient;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {   
        return view('pages.billing');
    }

    public function get_cards() 
    {
        $user = Auth::user();

        $cards =  ($user->stripe_customer_id) ? $this->getStripeCards($user->stripe_customer_id) : [];

        return response()->json($cards);
    }

    public function getStripeCards($customer_id)
    {
        try {
            $stripe = new StripeClient(env('STRIPE_SECRET'));
            return $stripe->customers->allSources($customer_id,
                ['object' => 'card'])->data;
        } catch (Exception $e) {
            return [];
        }
    }

    public function new_card(Request $request)
    {
        $data = $request->all();
        $card = (!empty($data['card'])) ? $data['card'] : null;

        $response = $this->saveCard($data['stripeToken'], $card);

        return response()->json($response);
    }

    protected function saveCard($stripeToken, $card)
    {
        try {

            $user = User::find(Auth::user()->id);

            if ($user->stripe_customer_id) {

                // save new card
                $stripe = new StripeClient(env('STRIPE_SECRET'));
                $stripe->customers->createSource(
                    $user->stripe_customer_id,
                    ['source' => $stripeToken]
                );

                // remove previous card
                if ($card) {
                    $stripe = new StripeClient(env('STRIPE_SECRET'));
                    $stripe->customers->deleteSource(
                        $user->stripe_customer_id,
                        $card['id'],
                        []);
                }

            } else {

                $stripe = new StripeClient(env('STRIPE_SECRET'));
                $customer = $stripe->customers->create([
                    'name' => $user->name . ' ' . $user->surname,
                    'email' => $user->email,
                    'source' => $stripeToken
                ]);     

                $user->stripe_customer_id = $customer->id;
                $user->save();
            }

            $response = [
                'success' => true,
                'message' => 'Card saved successfully'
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

    public function remove_card(Request $request)
    {
        try {

            $data = $request->all();

            $card_id = $data['card']['id'];

            $user = Auth::user();
            $stripe_customer_id = $user->stripe_customer_id;

            $subscriptions = Subscription::where('user_id', $user->id)->first();
            if (!empty($subscriptions)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please cancel subscriptions before removing card'
                ]);
            }

            $stripe = new StripeClient(env('STRIPE_SECRET'));
            $stripe->customers->deleteSource(
                $stripe_customer_id,
                $card_id,
            []);

            return response()->json([
                'success' => true
            ]);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);

        }
    }

}
