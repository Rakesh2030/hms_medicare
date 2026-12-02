<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'preferred_date', 'department', 'doctor', 'message', 'status'];

    protected $casts = ['preferred_date' => 'date'];
}
