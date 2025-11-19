<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LandingPage extends Model
{
    use HasFactory, SoftDeletes;

    // has many download requests
    public function download_requests()
    {
        return $this->hasMany(DownloadRequest::class);
    }

}
