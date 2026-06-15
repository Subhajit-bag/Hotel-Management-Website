<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'phone',
        'email',
        'address',
        'map_embed_code',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'whatsapp_url'
    ];
}