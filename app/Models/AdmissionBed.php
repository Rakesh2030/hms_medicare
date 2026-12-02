<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionBed extends Model
{
    protected $fillable = [
        'admission_id',
        'bed_id',
        'from_at',
        'to_at',
        'daily_charge',
        'note',
    ];

    protected $casts = [
        'from_at' => 'datetime',
        'to_at'   => 'datetime',
    ];

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function bed()
    {
        return $this->belongsTo(Bed::class);
    }

    /**
     * 24-hour blocks for this bed (minimum 1).
     */
    public function getChargeableDaysAttribute(): int
    {
        $end = $this->to_at ?? now();
        $hours = ($end->getTimestamp() - $this->from_at->getTimestamp()) / 3600;

        return max(1, (int) ceil($hours / 24));
    }

    public function getAmountAttribute(): float
    {
        return $this->chargeable_days * (float) $this->daily_charge;
    }
}
