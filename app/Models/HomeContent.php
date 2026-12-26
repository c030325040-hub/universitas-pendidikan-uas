<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class HomeContent extends Model
{
    use HasMediaUrl;

    protected $fillable = [
        'key',
        'title',
        'content',
        'image_path',
    ];
}
