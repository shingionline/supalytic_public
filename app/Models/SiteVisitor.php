<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteVisitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'referrer',
        'ip',
        'title',
        'url',
        'country',
        'country_code',
        'city',
        'agent',
        'isbot',
        'created_at',
        'updated_at',
    ];

    // belongs to site
    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
