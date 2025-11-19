<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        $total_balance = User::sum('balance');

        return ($user->account == 'Admin') ? view('pages.accounts', compact('total_balance')) : view('pages.not-authorised');
    }

    public function list()
    {
        $user = Auth::user();

        $users = ($user->account == 'Admin') ? User::orderby('updated_at','DESC')->get() : [];
        
        return $users;
        
    }

    public function affiliate(Request $request)
    {
        $data = $request->all();
        $user_id = $data['user_id'];

        $users = User::where('referral',$user_id)->orderby('id','DESC')->get();
        
        return $users;
    }

    public function view($id)
    {
        $logged = Auth::user();

        $user = ($logged->account == 'Admin') ? User::find($id) : [];
        
        return view('pages.view-account', compact('user'));
    }

}
