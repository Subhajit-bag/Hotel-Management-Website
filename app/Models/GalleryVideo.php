<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'video_path',
        'video_url',
        'order',
        'status',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function isFile(): bool
    {
        return filled($this->video_path);
    }

    public function getFilePlaybackUrlAttribute(): ?string
    {
        if (! $this->video_path || ! is_string($this->video_path)) {
            return null;
        }

        $filename = basename($this->video_path);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return null;
        }

        return route('uploads.gallery.video.show', ['filename' => $filename]);
    }
}
