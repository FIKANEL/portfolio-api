<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'tagline',
        'university',
        'program_studi',
        'description',
        'location',
        'focus',
        'hero_greeting',
        'hero_subtitle',
        'email',
        'profile_image',
    ];
}
