<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image_path',
        'category',
        'published_date',
        'status',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];
}
