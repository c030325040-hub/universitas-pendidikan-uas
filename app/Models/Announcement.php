<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image_path',
        'published_date',
        'status',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];
}
