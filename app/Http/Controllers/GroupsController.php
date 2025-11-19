<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class GroupsController extends Controller
{
    public function view()
    {
        $user = Auth::user();
        $account = $user->account;
        return ($account == 'Admin') ? view('pages.groups') : redirect('/');
    }
}
