<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image_path',
        'image_alt',
        'description',
        'category',
        'order',
        'status',
        'views'
    ];

    protected $casts = [
        'order' => 'integer',
        'views' => 'integer'
    ];

    // Public URL for gallery images stored under uplodes/gallery (not in public/)
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path) || ! is_string($this->image_path)) {
            return asset('images/rooms/room-1.jpg');
        }

        if (str_starts_with($this->image_path, 'uplodes/gallery/')) {
            $filename = basename($this->image_path);
            if ($filename !== '' && $filename !== '.' && $filename !== '..') {
                return route('uploads.gallery.show', ['filename' => $filename]);
            }
        }

        return asset($this->image_path);
    }

    // Increment views
    public function incrementViews()
    {
        $this->increment('views');
    }
}