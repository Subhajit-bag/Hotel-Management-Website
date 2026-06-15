<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image_path',
        'tags',
        'published_date',
        'status',
        'views'
    ];

    protected $casts = [
        'published_date' => 'date',
    ];

    // Mutator to handle tags as array
    public function setTagsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['tags'] = json_encode($value);
        } else {
            $this->attributes['tags'] = $value;
        }
    }

    // Accessor to get tags as array
    public function getTagsAttribute($value)
    {
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return $value ?? [];
    }

    // Generate slug from title
    public static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = \Str::slug($blog->title);
        });
    }

    public function getImageUrlAttribute(): string
    {
        if (empty($this->image_path) || ! is_string($this->image_path)) {
            return asset('images/blog/post-1.jpg');
        }

        $filename = basename($this->image_path);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return asset('images/blog/post-1.jpg');
        }

        return route('uploads.blog-cards.show', ['filename' => $filename]);
    }

    public function blogDetail()
    {
        return $this->hasOne(BlogDetail::class);
    }
}