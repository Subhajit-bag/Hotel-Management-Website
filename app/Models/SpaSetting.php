<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpaSetting extends Model
{
    use HasFactory;

    protected $table = 'spa_settings';

    protected $fillable = [
        'hero_title',
        'hero_description',
        'hero_description_2',
        'hero_timings',
        'hero_image',
        'cards',
        'video_title',
        'video_description',
        'video_url',
        'video_bg_image',
        'features'
    ];

    protected $casts = [
        'hero_timings' => 'array',
        'cards' => 'array',
        'features' => 'array',
    ];
}