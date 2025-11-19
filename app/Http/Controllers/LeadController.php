<?php

namespace App\Http\Controllers;

use stdClass;
use Exception;
use App\Models\Lead;
use App\Helpers\Helpers;
use Illuminate\Http\Request;
use App\Mail\LeadConfirmation;
use App\Mail\LeadConfirmationAdmin;
use Illuminate\Support\Facades\Mail;

class LeadController extends Controller
{
    public function submit(Request $request)
    {
        try {
            $data = $request->all();

            $name  = $data['name'] ? trim($data['name']) : null;
            $phone = $data['phone'] ? trim($data['phone']) : null;
            $email = $data['email'] ? trim($data['email']) : null;
            $amount = $data['amount'] ? trim($data['amount']) : null;
            $page  = $data['page'] ? trim($data['page']) : null;

            // check if email is valid
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                return response()->json(['success' => false, 'message' => 'Please enter a valid email address']);

            // check if phone starts with 0 and is 10 digits
            if ($phone && !preg_match('/^0\d{9}$/', $phone))
                return response()->json(['success' => false, 'message' => 'Please enter a valid mobile phone number eg: 0824565235']);

            $agent   = Helpers::getAgent();
            $ip      = Helpers::getIpAddress();
            $ipinfo  = Helpers::getIpInfo($ip);
            $code    = $ipinfo->code ?? null;
            $country = Helpers::getCountryByCode($code);
            $city    = (isset($ipinfo->city)) ? $ipinfo->city : 'Unknown';

            // create the lead
            Lead::firstOrCreate([
                'page'  => $page,
                'name'  => $name,
                'phone' => $phone,
                'email' => $email,
                'amount' => $amount,
                'ip'    => $ip,
                'country' => $country,
                'city' => $city,
                'agent' => $agent,
            ]);

            // create a blank lead object
            $user = new stdClass();
            $user->page = $page;
            $user->name = $name;
            $user->phone = $phone;
            $user->email = $email;
            $user->amount = $amount;
            $user->ip = $ip;
            $user->country = $country;
            $user->city = $city;
            $user->agent = $agent;

            // send welcome email
            Mail::mailer('cpanel')->to($email)->send(new LeadConfirmation($user));

            // send admin welcome
            Mail::mailer('cpanel')->to(config('app.support_email'))->send(new LeadConfirmationAdmin($user));

            return response()->json([
                'success' => true,
                'url' => '/' . $page . '/success',
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
