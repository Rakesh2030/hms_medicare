<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialization extends Model
{
    protected $fillable = ['name', 'description', 'status'];

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'doctor_specialization');
    }
}
