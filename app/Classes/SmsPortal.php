<?php

namespace App\Classes;

class SmsPortal
{
    public $apikey;
    public $apiSecret;
    public $accountApiCredentials;
    public $base64Credentials;
    public $authHeader;
    public $authEndpoint;
    public $sendUrl;

    public function __construct()
    {
        $this->apikey = config('app.sms_portal_key');
        $this->apiSecret = config('app.sms_portal_secret');
        $this->accountApiCredentials = $this->apikey . ':' .$this->apiSecret;
        $this->base64Credentials = base64_encode($this->accountApiCredentials);
        $this->authHeader = 'Authorization: Basic ' . $this->base64Credentials;
        $this->authEndpoint = 'https://rest.smsportal.com/Authentication';
        $this->sendUrl = 'https://rest.smsportal.com/bulkmessages';
    }

    public function generateAuthToken() {
        
        $authOptions = array(
            'http' => array(
                'header'  => $this->authHeader,
                'method'  => 'GET',
                'ignore_errors' => true
            )
        );
        $authContext  = stream_context_create($authOptions);
        
        $result = file_get_contents($this->authEndpoint, false, $authContext);
        
        $authResult = json_decode($result);

        $status_line = $http_response_header[0];
        preg_match('{HTTP\/\S*\s(\d{3})}', $status_line, $match);
        $status = $match[1];

        if ($status === '200') { 
            
            $authToken = $authResult->{'token'};

            return $authToken;
        }

        else return 'Authentication failed';
    }

    public function send($mobile_number, $message) {

        if (config('app.env') != 'production') {
            $mobile_number = '0742520272';
        }

        $authToken = $this->generateAuthToken();

        $authHeader = 'Authorization: Bearer ' . $authToken;

        $sendData = '{ "messages" : [ { "content" : "'.$message.'", "destination" : "'.$mobile_number.'" } ] }';

        $options = array(
            'http' => array(
                'header'  => array("Content-Type: application/json", $authHeader),
                'method'  => 'POST',
                'content' => $sendData,
                'ignore_errors' => true
            )
        );

        $context  = stream_context_create($options);

        $sendResult = file_get_contents($this->sendUrl, false, $context);

        return $sendResult;

    }   

}

