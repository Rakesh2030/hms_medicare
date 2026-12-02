<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSectionModel extends Model
{
    protected $table = 'hero_section';
    protected $fillable = [
        'image',
        'title',
        'description'
    ];
}
