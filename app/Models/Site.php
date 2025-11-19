<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'code'
    ];

    public function visitors()
    {
        return $this->hasMany(SiteVisitor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTimezoneAttribute()
    {
        return $this->user?->timezone ?? 'UTC';
    }

}
