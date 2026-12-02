<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    public const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'start_time',
        'end_time',
        'slot_duration',
        'max_patients',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function getStartLabelAttribute(): string
    {
        return Carbon::parse($this->start_time)->format('h:i A');
    }

    public function getEndLabelAttribute(): string
    {
        return Carbon::parse($this->end_time)->format('h:i A');
    }

    /**
     * How many appointment slots fit in this window.
     */
    public function getSlotCountAttribute(): int
    {
        $minutes = Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time));

        return (int) floor($minutes / max($this->slot_duration, 1));
    }
}
