<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Setting extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'site_name',
        'phone',
        'email',
        'address_1',
        'address_2',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'map_embed',
    ];
}
