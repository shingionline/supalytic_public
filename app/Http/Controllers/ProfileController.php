<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Project;
use App\Classes\ImageClass;
use App\Mail\BankingUpdated;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\TransactionType;
use App\Mail\PayoutConfirmation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ProfileController extends Controller
{
    const PAYOUT = 6;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function upload(Request $request)
    {

        try {

            $file = $request->file('file');

            $url = ImageClass::uploadResize('avatars', $file, 300, 300);

            // update database
            $profile = User::find(Auth::id());
            $profile->avatar = $url;
            $profile->save();

            $response = [
                'success' => true,
            ];
        } catch (Exception $e) {

            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }

        return response()->json($response);
    }

    public function payout_confirmation(Request $request)
    {
        try {

            $data = $request->all();

            $user_id = $data['user_id'];
            $reference = trim($data['reference']);

            $user = User::find($user_id);

            if (
                empty($user->bank_name) ||
                empty($user->bank_account_name) ||
                empty($user->bank_account_number) ||
                empty($user->bank_branch_code)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Check banking details'
                ]);
            }

            $user_id = $user->id;
            $amount  = $user->balance;

            // payout transaction
            $transaction_type_id = self::PAYOUT;
            $transactionType = TransactionType::find($transaction_type_id);

            $transaction = new Transaction;
            $transaction->transaction_type_id = $transaction_type_id;
            $transaction->user_id = $user_id;
            $transaction->amount = $amount;
            $transaction->balance = $transactionType->updateBalance($user_id, $amount);
            $transaction->reference = $reference;
            $transaction->save();

            // send email to seller
            Mail::to($user->email)->send(new PayoutConfirmation($user, $amount, $reference));

            // $broadcasts = [
            //     ['channel' => 'transactions_'.$user->id, 'event' => 'NewTransaction']
            // ];

            // BroadcastJob::dispatch($broadcasts);

            // $user = User::find($user_id);
            // return $user;

            return response()->json([
                'success' => true,
                'balance' => 0,
                'message' => 'Payout confirmation sent'
            ]);
        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function upload_logo(Request $request)
    {

        $file = $request->file('file');

        $url = ImageClass::uploadResize('logos', $file, 300, 300, 'logo');

        // update database
        $profile = User::findOrFail(Auth::id());
        $profile->company_logo = $url;
        $profile->save();

        return $profile;
    }

    public function displayname($project_id)
    {
        $user = Auth::user();

        $project = Project::where('id', $project_id)->first();

        if (empty($project)) return '';

        return ($user->id == $project->user_id) ? $this->getBusinessName($project->seller_id) : $this->getFullName($project->user_id);
    }

    protected function getBusinessName($user_id)
    {
        if (empty($user_id)) return '';

        $user = User::where('id', $user_id)->first();

        return $user->company_name ?? $user->name . ' ' . $user->surname;
    }

    protected function getFullName($user_id)
    {
        $user = User::where('id', $user_id)->first();

        return $user->name . ' ' . $user->surname;
    }

    public function index()
    {
        $user = User::find(Auth::user()->id);
        $timezone = $user->timezone;

        if (is_null($timezone)) {
            $redirect = request()->getRequestUri();
            return view('pages.timezone', compact('user', 'redirect'));
        }

        if ($user->account == 'Blocked') return view('pages.blocked');

        return view('pages.profile');
    }

    public function get()
    {
        $user = Auth::user();
        return $user;
    }

    public function edit()
    {
        $user = Auth::user();
        return view('pages.edit-profile', compact('user'));
    }

    public function edit_banking()
    {
        $user = Auth::user();
        return view('pages.edit-banking', compact('user'));
    }

    public function getinfo(Request $request)
    {
        $data = $request->all();

        $user_id = $data['user_id'] ?? Auth::id();

        $user = User::where('id', $user_id)->first();

        return $user;
    }

    // public function save_banking(Request $request) 
    // {  
    //     $data = $request->all();

    //     $user = User::find(Auth::id());
    //     $user->bank_account_holder = trim($data['bank_account_holder']);
    //     $user->bank_ach_number = trim($data['bank_ach_number']);
    //     $user->bank_account_number = trim($data['bank_account_number']);
    //     $user->save(); 
    // }

    public function timezone(Request $request)
    {
        sleep(3);
        try {

            $user = User::find(Auth::id());
            $user->timezone = $request->timezone;
            $user->save();

            return response()->json([
                'message' => 'Information updated'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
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
                    'success' => false,
                    'message' => 'Another person has this email'
                ]);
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
                'success' => true,
                'message' => 'Information updated'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
