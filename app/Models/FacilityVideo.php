<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilityVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'video_url',
        'background_image_path',
        'description',
        'status'
    ];

    // Get YouTube embed URL
    public function getEmbedUrlAttribute(): string
    {
        $url = (string) ($this->video_url ?? '');
        if ($url === '') {
            return '';
        }
        if (strpos($url, 'youtube.com/watch?v=') !== false) {
            $videoId = substr($url, strpos($url, 'v=') + 2);
            if (strpos($videoId, '&') !== false) {
                $videoId = substr($videoId, 0, strpos($videoId, '&'));
            }
            return 'https://www.youtube.com/embed/' . $videoId;
        } elseif (strpos($url, 'youtu.be/') !== false) {
            $videoId = substr($url, strpos($url, 'youtu.be/') + 9);
            return 'https://www.youtube.com/embed/' . $videoId;
        }
        return $url;
    }

    // Public URL when background is stored under uplodes/facilities/youtube_bg
    public function getBackgroundImageUrlAttribute(): string
    {
        if (empty($this->background_image_path) || ! is_string($this->background_image_path)) {
            return asset('images/slider/slide-2.jpg');
        }

        if (str_starts_with($this->background_image_path, 'uplodes/facilities/youtube_bg/')) {
            $filename = basename($this->background_image_path);
            if ($filename !== '' && $filename !== '.' && $filename !== '..') {
                return route('uploads.facilities.youtube-bg.show', ['filename' => $filename]);
            }
        }

        return asset($this->background_image_path);
    }
}