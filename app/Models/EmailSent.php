<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailSent extends Model
{
    use HasFactory;

    protected $table = 'emails_sent';

    protected $fillable = [
        'sender_name',
        'sender_email',
        'name',
        'email',
        'subject',
        'content',
    ];
}
