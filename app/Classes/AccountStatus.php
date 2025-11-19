<?php

namespace App\Classes;

class AccountStatus
{

    public static function check_email($user)
    {
        // return (is_null($user->email_verified_at)) ? false : true;
        return true;
    }

    public static function name_surname($user)
    {
        return (empty($user->name) || empty($user->surname)) ? false : true;
    }

    public static function seller_complete($user)
    {
        return (!empty($user->company_name) && !empty($user->website) && !empty($user->description)) ? 1 : 0;
    }

    public static function seller_banking($user)
    {
        return (!empty($user->bank_account_holder) && !empty($user->bank_ach_number) && !empty($user->bank_account_number)) ? true : false;
    }
}
