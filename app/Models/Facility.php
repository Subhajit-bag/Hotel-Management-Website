<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon_path',
        'order',
        'status'
    ];

    protected $casts = [
        'order' => 'integer'
    ];

    // Public URL when icon is stored under uplodes/facilities/icons (not in public/)
    public function getIconUrlAttribute(): string
    {
        if (empty($this->icon_path) || ! is_string($this->icon_path)) {
            return asset('images/favicon.png');
        }

        if (str_starts_with($this->icon_path, 'uplodes/facilities/icons/')) {
            $filename = basename($this->icon_path);
            if ($filename !== '' && $filename !== '.' && $filename !== '..') {
                return route('uploads.facilities.icons.show', ['filename' => $filename]);
            }
        }

        return asset($this->icon_path);
    }
}