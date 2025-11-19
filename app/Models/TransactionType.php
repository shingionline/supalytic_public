<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionType extends Model
{
    use HasFactory;

    public function updateBalance($user_id, $amount)
    {
        $user = User::find($user_id);

        switch ($this->action) {
            case 'credit': $new_balance = $user->balance + $amount; break;
            case 'debit': $new_balance = $user->balance - $amount; break;
            default: $new_balance = $user->balance; break;
        }
        
        $user->balance = $new_balance;
        $user->save();

        return $new_balance;
        
    }
}
