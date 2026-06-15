<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUsSection2 extends Model
{
    protected $table = 'about_us_section2';
    
    protected $fillable = [
        'title',
        'title2',
        'description',
        'image1_path',
        'bg_image_path'
    ];
    
    public function keypoints()
    {
        return $this->hasMany(ExperienceKeypoint::class, 'section2_id')->orderBy('order');
    }
}