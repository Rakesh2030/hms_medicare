<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'title',
        'email',
        'mobile',
        'whatsapp',
        'address',
        'logo_image',
        'facebook',
        'instagram',
        'twitter',
        'youtube',
        'linkedin',
        'google_map',
    ];
}
