<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExperienceKeypoint extends Model
{
    protected $fillable = [
        'section2_id',
        'label',
        'value',
        'order'
    ];
    
    public function section2()
    {
        return $this->belongsTo(AboutUsSection2::class, 'section2_id');
    }
}