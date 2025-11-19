<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'link_check',
        'email_check',
        'link_error',
        'email_error'
    ];

}
