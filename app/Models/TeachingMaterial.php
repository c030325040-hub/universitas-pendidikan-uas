<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeachingMaterial extends Model
{
    use SoftDeletes;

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
        'semester' => 'integer',
    ];
}
