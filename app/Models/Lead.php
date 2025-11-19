<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'page',
        'name',
        'phone',
        'email',
        'amount',
        'ip',
        'country',
        'city',
        'agent',
    ];
}
