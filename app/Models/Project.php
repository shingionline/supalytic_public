<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // project belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // project belongs to a service provider
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id', 'id');
    }

    // project belongs to a service category
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id', 'id');
    }

    // has many status updates
    public function status_updates()
    {
        return $this->hasMany(StatusUpdate::class);
    }

    // has many project files
    public function files()
    {
        return $this->hasMany(ProjectFile::class);
    }
}
