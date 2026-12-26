<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingMaterial extends Model
{
    protected $fillable = [
        'course_code',
        'course_name',
        'level',
        'semester',
        'lecturer',
        'file_path',
        'status',
        'description',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];
}
