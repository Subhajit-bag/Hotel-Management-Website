<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogDetail extends Model
{
    protected $fillable = [
        'blog_id',
        'description',
        'description2',
        'description3',
        'dialog',
        'speaker',
        'title',
        'description4',
        'description5',
        'description6',
        'pic1',
        'pic2',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}