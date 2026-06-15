<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogoSetting extends Model
{
    use HasFactory;

    protected $table = 'logo_and_footer_settings';

    protected $fillable = [
        'logo_path',
        'favicon_path',
        'footer_text',
        'footer_copyright_text',
        'footer_address',
        'footer_phone',
        'footer_email'
    ];
}