<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{
    public const STATUSES = ['Available', 'Occupied', 'Cleaning', 'Maintenance'];

    // Statuses staff may set by hand. "Occupied" belongs to the admission process.
    public const MANUAL_STATUSES = ['Available', 'Cleaning', 'Maintenance'];

    protected $fillable = ['room_id', 'bed_number', 'status'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Every admission stay in this bed (history)
    public function stays()
    {
        return $this->hasMany(AdmissionBed::class);
    }

    // The stay that is open right now (patient currently in this bed)
    public function currentStay()
    {
        return $this->hasOne(AdmissionBed::class)->whereNull('to_at');
    }

    // e.g. "101-A"
    public function getCodeAttribute(): string
    {
        return ($this->room?->room_number ?? '') . '-' . $this->bed_number;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Available'   => 'success',
            'Occupied'    => 'danger',
            'Cleaning'    => 'warning',
            'Maintenance' => 'secondary',
            default       => 'light',
        };
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'Available');
    }
}
