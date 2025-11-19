<?php

use App\Helpers\Helpers;

$api_host  = config('app.url');

$api_url = $api_host . '/visitors/save';

$agent  = Helpers::getAgent();
$ip     = Helpers::getIpAddress();
$url    = Helpers::getCurrentUrl();
$human  = (empty(request()->cookie('human'))) ? 0 : 1;
$user_id = (auth()->check()) ? auth()->user()->id : 0;

$visitor = [
    'agent'  => $agent,
    'ip'     => $ip,
    'url'    => $url,
    'human'  => $human,
];

if (!empty($agent) and !empty($ip) and !empty($url) and $user_id !== 1) {

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($visitor));
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 6.1; en-US; rv:1.9.1.2) Gecko/20090729 Firefox/3.5.2 GTB5');
    $result = curl_exec($ch);
    
    // print error
    if (curl_errno($ch)) {
        $message = curl_error($ch);
        $visitor['message'] = $message;
        $visitor['user_id'] = $user_id;
        $visitor['api_url'] = $api_url;
        // echo '<pre>';
        // print_r($visitor);
        // echo '</pre>';
    } 

    // print $result
    // echo '<pre>';
    // print_r($result);
    // echo '</pre>';

    curl_close($ch);
}

?>