<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;



class CheckoutController extends Controller
{
    public function index()
    {
        return view('pages.checkout');
    }

    public function success()
    {
        return view('pages.order-confirmation');
    }

}
