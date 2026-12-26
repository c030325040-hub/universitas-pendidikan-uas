<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class LeaderGreeting extends Model
{
    use HasMediaUrl;

    protected $fillable = [
        'name',
        'position',
        'photo_path',
        'greeting_text',
    ];
}
