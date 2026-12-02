<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    public const DISCHARGE_TYPES = [
        'Recovered',
        'Improved',
        'Referred',
        'Left Against Medical Advice',
        'Deceased',
    ];

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'admitted_at',
        'admission_reason',
        'diagnosis_on_admission',
        'status',
        'discharged_at',
        'discharge_type',
        'discharge_diagnosis',
        'discharge_summary',
        'follow_up_advice',
        'admitted_by',
        'discharged_by',
    ];

    // 'admission_no' is generated automatically and is not fillable.

    protected $casts = [
        'admitted_at'   => 'datetime',
        'discharged_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(function (Admission $admission) {
            $admission->admission_no = 'ADM-' . str_pad((string) $admission->id, 6, '0', STR_PAD_LEFT);
            $admission->saveQuietly();
        });
    }

    // ---------- Relations ----------

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointment()
    {
        return $this->belongsTo(PatientAppointment::class, 'appointment_id');
    }

    public function stays()
    {
        return $this->hasMany(AdmissionBed::class)->orderBy('from_at')->orderBy('id');
    }

    public function currentStay()
    {
        return $this->hasOne(AdmissionBed::class)->whereNull('to_at');
    }

    public function admittedBy()
    {
        return $this->belongsTo(User::class, 'admitted_by');
    }

    public function dischargedBy()
    {
        return $this->belongsTo(User::class, 'discharged_by');
    }

    // ---------- Helpers ----------

    public function isActive(): bool
    {
        return $this->status === 'Admitted';
    }

    /**
     * Whole 24-hour blocks stayed (minimum 1).
     */
    public function getStayDaysAttribute(): int
    {
        $end = $this->discharged_at ?? now();
        $hours = ($end->getTimestamp() - $this->admitted_at->getTimestamp()) / 3600;

        return max(1, (int) ceil($hours / 24));
    }

    /**
     * Estimated bed charge (final amounts are decided at billing).
     */
    public function getEstimatedBedChargeAttribute(): float
    {
        return (float) $this->stays->sum(fn(AdmissionBed $stay) => $stay->amount);
    }
}
