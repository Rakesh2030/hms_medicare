<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorLeave extends Model
{
    protected $fillable = ['doctor_id', 'date_from', 'date_to', 'reason'];

    protected $casts = [
        'date_from' => 'date',
        'date_to'   => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
