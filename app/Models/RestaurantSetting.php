<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantSetting extends Model
{
    use HasFactory;

    protected $table = 'restaurant_settings';

    protected $fillable = [
        'hero_title',
        'hero_image',
        'about_label',
        'about_title',
        'about_description',
        'about_description_2',
        'about_timings',
        'reservation_phone',
        'about_image',
        'about_image_2',
        'circle_text',
        'circle_icon',
        'menu_label',
        'menu_title',
        'menu_categories',
        'full_menu_url',
        'video_title',
        'video_description',
        'video_url',
        'video_bg_image',
        'values_label',
        'values_title',
        'values',
        'testimonials_label',
        'testimonials_title',
        'testimonials',
        'tripadvisor_url',
        'cta_title',
    ];

    protected $casts = [
        'about_timings' => 'array',
        'menu_categories' => 'array',
        'values' => 'array',
        'testimonials' => 'array',
    ];
}
