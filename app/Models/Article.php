<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // fillable fields
    protected $fillable = [
        'title',
        'status',
        'content',
        'category_id',
        'url',
        'banner',
        'author',
        'published',
        'created_at',
        'updated_at',
    ];

    // belongs to category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
}
