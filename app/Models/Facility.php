<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasMediaUrl;

    protected $fillable = [
        'name',
        'location',
        'description',
        'image_path',
    ];
}
