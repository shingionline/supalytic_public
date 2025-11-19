<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // belongs to TransactionType
    public function type()
    {
        return $this->belongsTo(TransactionType::class, 'transaction_type_id');
    }

    // belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
