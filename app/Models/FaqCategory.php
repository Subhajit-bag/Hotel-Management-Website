<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqCategory extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'order', 'status'
    ];

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    public function getActiveFaqsAttribute()
    {
        return $this->faqs()->where('status', true)->orderBy('order')->get();
    }
}