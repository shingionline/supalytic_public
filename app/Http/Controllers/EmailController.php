<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Mail\VerificationCode;
use App\Models\EmailSent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->account == 'Admin' ? true : false;

        if ($isAdmin) {
            return view('pages.emails');
        } else {
            return view('pages.error', ['message' => 'You are not authorized to view this page']);
        }
    }

    public function list(Request $request)
    {
        $limit = 100;

        $search_term = $request->input('search_term');

        $contactsQuery = EmailSent::orderBy('id', 'desc');

        if (!empty($search_term)) {
            $contactsQuery->where(function ($query) use ($search_term) {
                $query->where('name', 'like', '%' . $search_term . '%')
                    ->orWhere('email', 'like', '%' . $search_term . '%')
                    ->orWhere('subject', 'like', '%' . $search_term . '%');
            });
        }

        return $contactsQuery->take($limit)->get();
    }
}
