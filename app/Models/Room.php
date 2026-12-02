<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_number',
        'room_type_id',
        'floor',
        'department_id',
        'notes',
        'status',
    ];

    public function type()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function beds()
    {
        // 1, 2, ... 10 sort correctly (not 1, 10, 2)
        return $this->hasMany(Bed::class)->orderByRaw('LENGTH(bed_number), bed_number');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}