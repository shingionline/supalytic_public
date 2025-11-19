<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Mail\BankingUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AppUserController extends Controller
{
    public function user(Request $request) 
    { 
        return $request->user(); 
    }

    public function save(Request $request) 
    {  
        try {
            $data = $request->all();

            $user = User::find(Auth::id());

            $name = isset($data['name']) ? trim($data['name']) : null;
            $surname = isset($data['surname']) ? trim($data['surname']) : null;
            $email = isset($data['email']) ? trim($data['email']) : null;
            $bank_name = isset($data['bank_name']) ? trim($data['bank_name']) : null;
            $bank_account_name = isset($data['bank_account_name']) ? trim($data['bank_account_name']) : null;
            $bank_account_number = isset($data['bank_account_number']) ? trim($data['bank_account_number']) : null;
            $bank_branch_code = isset($data['bank_branch_code']) ? trim($data['bank_branch_code']) : null;

            // check if another user has the same email
            $check = User::where('email', $email)->where('id', '!=', $user->id)->first();

            if (!empty($check)) {
                return response()->json([
                    'message' => 'Another person has this email'
                ], 400);
            }

            if ($name) $user->name = $name;
            if ($surname) $user->surname = $surname;
            if ($email) $user->email = $email;
            if ($bank_name) $user->bank_name = $bank_name;
            if ($bank_account_name) $user->bank_account_name = $bank_account_name;
            if ($bank_account_number) $user->bank_account_number = $bank_account_number;
            if ($bank_branch_code) $user->bank_branch_code = $bank_branch_code;

            $user->save();

            // banking confirmation email
            if ($bank_name) {
                Mail::to($user->email)->send(new BankingUpdated($user));
            }
        
            return response()->json([
                'message' => 'Information updated'
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }

    }
}
