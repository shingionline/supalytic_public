<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip',
        'city',
        'country',
        'agent',
        'email'
    ];
}
