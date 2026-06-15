<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_name',
        'from_location',
        'image_path',
        'description',
        'status',
        'order'
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path) || !is_string($this->image_path)) {
            return asset('images/testimonial/client-sm-1.jpg');
        }

        // Check if file exists in the custom uploads directory
        $fullPath = base_path($this->image_path);
        if (file_exists($fullPath)) {
            return asset($this->image_path);
        }

        return asset('images/testimonial/client-sm-1.jpg');
    }
}