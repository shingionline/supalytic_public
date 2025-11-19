<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'business',
        'category',
        'location',
        'email',
        'status',
        'emails_sent',
        'notes',
        'click_email',
        'view_demo',
    ];

    public function emails()
    {
        return $this->hasMany(ContactEmail::class);
    }

    public function lastSendDays()
    {
        $last = ContactEmail::where('email', $this->email)->orderBy('id', 'desc')->first();
        return $last ? $last->created_at->diffInDays() : 100;
    }

}
