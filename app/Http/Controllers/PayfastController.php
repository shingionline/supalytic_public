<?php

namespace App\Http\Controllers;

use stdClass;
use Exception;
use App\Models\User;
use App\Models\Order;
use App\Mail\LogEmail;
use PayFast\PayFastPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PayfastController extends Controller
{
    protected $merchantId;
    protected $merchantKey;
    protected $passPhrase;
    protected $testMode;
    protected $payfast;
    protected $paymentType;

    public function __construct()
    {
        $this->passPhrase = env('PAYFAST_PASSPHRASE');
        $this->paymentType = 'Payfast';

        $testMode = env('PAYFAST_TEST_MODE');

        if ($testMode == 'true') {
            $this->merchantId = env('PAYFAST_TEST_MERCHANT_ID');
            $this->merchantKey = env('PAYFAST_TEST_MERCHANT_KEY');
        } else {
            $this->merchantId = env('PAYFAST_MERCHANT_ID');
            $this->merchantKey = env('PAYFAST_MERCHANT_KEY');
        }

        $this->payfast = new PayFastPayment([
            'merchantId'  => $this->merchantId,
            'merchantKey' => $this->merchantKey,
            'passPhrase'  => $this->passPhrase,
            'testMode'    => $testMode,
        ]);
    }

    public function button(Request $request)
    {
        $user = Auth::user();

        $amount = $request->input('amount');
    
        $data = [
            'return_url'    => config('app.url') . '/checkout/success',
            'cancel_url'    => config('app.url') . '/checkout',
            'notify_url'    => config('app.url') . '/payfast/notify',
            'name_first'    => $user->name,
            'name_last'     => $user->surname,
            'email_address' => $user->email,
            'm_payment_id'  => $user->id,
            'amount'        => $amount,
            'item_name'     => 'Order'
        ];
    
        return $this->payfast->custom->createFormFields($data, ['value' => 'Pay Now', 'class' => 'btn btn-success col']);
    }

    public function notify(Request $request)
    {
        $data = $request->all();

        try {
            // Get the amount and user
            $amount = $request->input('amount_gross');
            $user_id = $request->input('m_payment_id');
            $payment_id = $request->input('pf_payment_id');
            $user = User::find($user_id);

            // Validate the notification using the amount from the request
            $isValid = $this->payfast->notification->isValidNotification($data, ['amount_gross' => $amount]);

            if ($isValid) {
                
                // check if there is an order with the same payment id
                $check = Order::where('payment_id', $payment_id)
                              ->where('payment_type', $this->paymentType)
                              ->first();

                if (!$check) {
                    $payment = new stdClass();
                    $payment->type = $this->paymentType;
                    $payment->id = $payment_id;
                    $payment->amount = $amount;
                    $user->createOrder($payment);
                }

                // send confirmation email
                $message = $this->paymentType . ': Payment verified and processed';
                Mail::mailer('cpanel')->to(env('SUPPORT_EMAIL'))->send(new LogEmail($message));

                // Send the 200 OK response
                return response($message, 200)->header('Content-Type', 'text/plain');
            } else {

                // Log the invalid notification
                $message = $this->paymentType . ': IPN Error: Invalid notification';
                Mail::mailer('cpanel')->to(env('SUPPORT_EMAIL'))->send(new LogEmail($message));

                return response('Invalid notification.', 400)->header('Content-Type', 'text/plain');
            }
        } catch (Exception $e) {

            $message = $this->paymentType . ': ' . $e->getMessage();
            Mail::mailer('cpanel')->to(env('SUPPORT_EMAIL'))->send(new LogEmail($message));

            return response('Error verifying payment.', 400)->header('Content-Type', 'text/plain');
        }
    }

}
