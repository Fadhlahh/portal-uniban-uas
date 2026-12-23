<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalSetting extends Model
{
    protected $fillable = [
        'university_name',
        'university_abbr',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'rector_name',
        'rector_position',
        'rector_greeting',
        'rector_photo',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'footer_description',
    ];
}
