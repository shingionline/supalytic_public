<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Mail\LoginLink;
use App\Classes\Register;
use App\Models\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AppAuthController extends Controller
{

    public function register(Request $request)
    {
        try {

            $name = $request->name ? trim($request->name) : null;
            $surname = $request->surname ? trim($request->surname) : null;
            $email = $request->email ? trim($request->email) : null;
            $google = false;

            if (!$name) {
                return response()->json([
                    'message' => 'Please enter your name'
                ], 422);
            }

            if (!$surname) {
                return response()->json([
                    'message' => 'Please enter your surname'
                ], 422);
            }

            if (!$email) {
                return response()->json([
                    'message' => 'Please enter your email address'
                ], 422);
            }

            // check if email is valid
            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                return response()->json(['message' => 'Please enter a valid email address'], 422);

            // check if email is registered
            $check = User::where('email', $email)->first();
            if (!empty($check))
                return response()->json(['message' => 'Account already exists with this email'], 422);

            $register = new Register();
            $register->createUserAndSendEmail($name, $surname, $email, $google);

            return response()->json([
                'message' => 'Registration successful. Please check your email.'], 200);

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function checkToken(Request $request)
    {
        $token = $request->token ?? null;

        if (empty($token)) {
            return response()->json([
                'message' => 'Missing token please try again'
            ], 422);
        }

        $login = LoginRequest::where('token', $token)->first();

        if (!$login) {
            return response()->json([
                'message' => 'Invalid token please try again'
            ], 422);
        }

        $user = User::find($login->user_id);

        if (!$user) {
            return response()->json([
                'message' => 'User not found please try again'
            ], 422);
        }

        LoginRequest::where('user_id', $user->id)->delete();

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Login successful'
        ], 200);
    }

    public function login(Request $request)
    {
        try {

            $email = $request->email ?? null;

            if (!$email) {
                return response()->json([
                    'message' => 'Please enter email address'
                ], 422);
            }

            $email = trim($email);

            $user = User::where('email', $email)->first();

            if (!$user) {
                return response()->json([
                    'message' => 'Email not registered'
                ], 422);
            }

            // send login link
            $token = md5(uniqid(random_int(1,1000000), true));
            Mail::mailer('cpanel')->to($email)->send(new LoginLink($user, $token));

            return response()->json([
                'message' => 'Please check your email to complete login',
                'token' => $token
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}
