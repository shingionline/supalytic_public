<?php

namespace App\Http\Controllers;

use App\Mail\SupportEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class HelpController extends Controller
{
    public $channel_prefix;

    public function __construct()
    {
    }

    public function index() {
        $user = Auth::user();
        if ($user->account == 'Blocked') return view('pages.blocked');
        return view('pages.help');
    }
   
    public function send(Request $request) {  

        $data = $request->all();

        $message['message'] = $data['message'];

        $user = Auth::user();

        // send to user
        $message['to'] = $user->email;
        Mail::to($message['to'])->send(new SupportEmail($user, $message));

        // send to admin
        $message['to'] = config('app.support_email');
        Mail::to($message['to'])->send(new SupportEmail($user, $message));
        
    }

}
