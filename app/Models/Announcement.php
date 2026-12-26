<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasMediaUrl, HasUniqueSlug;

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
