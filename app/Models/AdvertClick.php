<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvertClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'advert_id',
        'ip',
        'country',
        'city',
        'agent',
    ];
}
