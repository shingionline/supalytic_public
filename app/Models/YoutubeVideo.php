<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YoutubeVideo extends Model
{
    use HasFactory;

    // belongs to a YoutubeChannel
    public function channel()
    {
        return $this->belongsTo(YoutubeChannel::class);
    }
}
