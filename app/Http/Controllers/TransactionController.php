<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $timezone = $user->timezone;

        if (is_null($timezone)) {
            $redirect = request()->getRequestUri();
            return view('pages.timezone', compact('user', 'redirect'));
        }
        
        if ($user->account == 'Blocked') return view('pages.blocked');

        return view('pages.transactions', compact('user'));
    }

    public function get()
    {
        $user = Auth::user();

        $transactions = ($user->account == 'Admin') ? Transaction::where('user_id', '!=', 0) : Transaction::where('user_id', $user->id);

        return $transactions->with('type')
        ->orderBy('id', 'desc')
        ->get();
    }
}
