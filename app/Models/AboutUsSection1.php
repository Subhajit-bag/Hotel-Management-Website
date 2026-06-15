<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsSection1 extends Model
{
    protected $table = 'about_us_section1';
    
    protected $fillable = [
        'heading',
        'title',
        'description',
        'description2',
        'description3',
        'image_path'
    ];
}