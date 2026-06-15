<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BanquetSetting extends Model
{
    use HasFactory;

    protected $table = 'banquet_settings';

    protected $fillable = [
        'banner_image',
        'section_label',
        'title',
        'about_image',
        'about_title',
        'about_description',
        'about_points',
        'inquiry_phone',
        'spaces_label',
        'spaces_title',
        'spaces',
        'amenities_label',
        'amenities_title',
        'amenities',
        'cta_title',
    ];

    protected $casts = [
        'about_points' => 'array',
        'spaces' => 'array',
        'amenities' => 'array',
    ];
}
