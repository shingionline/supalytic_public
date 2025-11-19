<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusUpdate extends Model
{
    use HasFactory;

    // belongs to user

    // belongs to project

    // belonge to seller

    protected $fillable = [
        'user_id',
        'seller_id',
        'project_id',
        'status',
        'note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id', 'id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
