<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HomeSetting extends Model
{
    use HasFactory;

    protected $table = 'home_settings';

    protected $fillable = [
        'heading',
        'title',
        'hero_image',
        'background_image',
        'background_image_2',
        'video_url',
        'subtitle',
        'btn_text',
        'btn_link',
        'is_active'
    ];
}
