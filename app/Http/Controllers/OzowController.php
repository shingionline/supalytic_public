<?php

namespace App\Http\Controllers;

use stdClass;
use Exception;
use App\Models\User;
use App\Models\Order;
use App\Mail\LogEmail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OzowController extends Controller
{
    protected $siteCode;
    protected $countryCode;
    protected $currencyCode;
    protected $privateKey;
    protected $apiKey;
    protected $cancelUrl;
    protected $errorUrl;
    protected $successUrl;
    protected $notifyUrl;
    protected $amount;
    protected $transactionReference;
    protected $bankReference;
    protected $isTest;
    protected $paymentType;

    public function __construct()
    {
        $this->siteCode = env('OZOW_SITE_CODE');
        $this->countryCode = 'ZA';
        $this->currencyCode = 'ZAR';
        $this->privateKey = env('OZOW_PRIVATE_KEY');
        $this->apiKey = env('OZOW_API_KEY');
        $this->cancelUrl = config('app.url') . '/checkout';
        $this->errorUrl = config('app.url') . '/payment-failed';
        $this->successUrl = config('app.url') . '/checkout/success';
        $this->notifyUrl = config('app.url') . '/ozow/notify';
        $this->amount = 0;
        $this->transactionReference = Str::random(8);
        $this->bankReference = 'Supalytic';
        $this->paymentType = 'Ozow';
        $this->isTest = 'true';
    }

    public function url($total_price)
    {       
        try {

            $this->amount = $total_price;

            $response = $this->getPaymentUrl($this->generate_request_hash());

            $response = json_decode($response);

            $errorMessage = $response->errorMessage;

            return ($errorMessage) ? $errorMessage : $response->url;

        } catch (Exception $e) {
            return $this->showError($e->getMessage());
        }
    }

    public function button(Request $request)
    {
        return null;
        
        try {

            $this->amount = $request->input('amount');

            $response = $this->getPaymentUrl($this->generate_request_hash());

            $response = json_decode($response);

            $errorMessage = $response->errorMessage;

            $url = $response->url;

            return ($errorMessage) ? $this->showError($errorMessage) : $this->showButton($url);

        } catch (Exception $e) {
            return $this->showError($e->getMessage());
        }
    }

    public function showError($message)
    {
        return null;
        return "<div class='text-center'>".$message."</div>";
    }

    public function showButton ($url)
    {
        return "<a class='btn btn-success col' href='$url'>Pay Now</a>";
    }

    public function notify(Request $request)
    {
        try {
            
            // Get the amount and user
            $amount = $request->input('Amount');
            $user_id = $request->input('Optional1');
            $payment_id = $request->input('TransactionId');
            $status = $request->input('Status');
            $user = User::find($user_id);

            if ($status == 'Complete') {
                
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

                return response($message, 400)->header('Content-Type', 'text/plain');
            }
        } catch (Exception $e) {

            $message = $this->paymentType . ': ' . $e->getMessage();
            Mail::mailer('cpanel')->to(env('SUPPORT_EMAIL'))->send(new LogEmail($message));

            // Send a 400 Bad Request response
            return response($message, 400)->header('Content-Type', 'text/plain');
        }
    }

    public function getPaymentUrl($generatedHash)
    {
        try {

            $curl = curl_init();

            $data = [
                'countryCode' => $this->countryCode,
                'amount' => $this->amount,
                'transactionReference' => $this->transactionReference,
                'bankReference' => $this->bankReference,
                'Optional1' => Auth::user()->id,
                'cancelUrl' => $this->cancelUrl,
                'currencyCode' => $this->currencyCode,
                'errorUrl' => $this->errorUrl,
                'isTest' => $this->isTest,
                'notifyUrl' => $this->notifyUrl,
                'siteCode' => $this->siteCode,
                'successUrl' => $this->successUrl,
                'hashCheck' => $generatedHash
            ];

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.ozow.com/postpaymentrequest',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'Accept: application/json',
                'ApiKey: ' . $this->apiKey,
                'Content-Type: application/json'
            ),
            ));

            $response = curl_exec($curl);

            curl_close($curl);

            return $response;

        } catch (Exception $e) {
            return $e->getMessage();
        }

    }

    function generate_request_hash() 
    {
        $inputString = $this->siteCode . 
                       $this->countryCode . 
                       $this->currencyCode . 
                       $this->amount . 
                       $this->transactionReference . 
                       $this->bankReference . 
                       Auth::user()->id . 
                       $this->cancelUrl . 
                       $this->errorUrl . 
                       $this->successUrl . 
                       $this->notifyUrl . 
                       $this->isTest . 
                       $this->privateKey;

        $inputString = strtolower($inputString);

        return hash('sha512', $inputString);
    }

}
