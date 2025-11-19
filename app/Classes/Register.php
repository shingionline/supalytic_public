<?php

namespace App\Classes;

use App\Models\User;
use App\Helpers\Helpers;
use App\Mail\UserWelcome;
use App\Mail\AdminWelcome;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class Register
{
    public function createUserAndSendEmail($name, $surname, $email, $google)
    {
        $new_password = bin2hex(openssl_random_pseudo_bytes(4));

        $agent   = Helpers::getAgent();
        $ip      = Helpers::getIpAddress();
        $ipinfo  = Helpers::getIpInfo($ip);
        $code    = $ipinfo->code ?? null;
        $country = Helpers::getCountryByCode($code);
        $city    = (isset($ipinfo->city)) ? $ipinfo->city : 'Unknown';

        $user = new User;
        $user->name = $name;
        $user->surname = $surname;
        $user->email = $email;
        $user->ip = $ip;
        $user->country = $country;
        $user->city = $city;
        $user->agent = $agent;
        $user->password = Hash::make($new_password);
        $user->email_verified_at = ($google) ? date('Y-m-d H:i:s') : null;
        $user->save();

        // broadcast
        // $broadcasts = [
        //     ['channel' => 'contacts', 'data' => $user, 'event' => 'UpdateRegistered'],
        // ];

        // BroadcastJob::dispatch($broadcasts);

        // send welcome email
        Mail::to($user->email)->send(new UserWelcome($user));

        // send admin welcome
        Mail::to(config('app.support_email'))->send(new AdminWelcome($user));

        return $user;
    }

}

