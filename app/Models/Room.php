<?php
// app/Models/Room.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'discount_percentage',
        'price',
        'price_unit',
        'featured_image',
        'key_points',
        'key_points_icons',  // NEW
        'gallery_images',
        'big_points',
        'big_points_icons',   // NEW
        'description_1',
        'description_2',
        'key_value_points',
        'description_3',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'key_points' => 'array',
        'key_points_icons' => 'array',  // NEW
        'gallery_images' => 'array',
        'big_points' => 'array',
        'big_points_icons' => 'array',   // NEW
        'key_value_points' => 'array',
        'discount_percentage' => 'integer',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($room) {
            $room->slug = Str::slug($room->title);
        });
        
        static::updating(function ($room) {
            $room->slug = Str::slug($room->title);
        });
    }

    public function getDiscountedPriceAttribute()
    {
        if ($this->discount_percentage > 0) {
            return $this->price - ($this->price * $this->discount_percentage / 100);
        }
        return $this->price;
    }

    // Accessor to get formatted key value points
    public function getFormattedKeyValuePointsAttribute()
    {
        if (empty($this->key_value_points)) {
            return collect([]);
        }
        return collect($this->key_value_points);
    }

    // Accessor to get formatted big points
    public function getFormattedBigPointsAttribute()
    {
        if (empty($this->big_points)) {
            return collect([]);
        }
        return collect($this->big_points);
    }
}