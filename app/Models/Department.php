<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'description', 'status', 'icon', 'show_on_website'];

    protected $casts = [
        'show_on_website' => 'boolean',
    ];

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    // Billable hospital services that belong to this department
    public function services()
    {
        return $this->hasMany(HospitalService::class);
    }
}
