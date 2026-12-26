<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    protected $fillable = [
        'name',
        'level',
        'total_semesters',
        'total_courses',
        'description',
    ];
}
