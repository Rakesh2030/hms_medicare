<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'visit_date',
        'visit_type',
        'chief_complaint',
        'symptoms',
        'diagnosis',
        'treatment',
        'prescription',
        'lab_tests',
        'blood_pressure',
        'pulse_rate',
        'temperature',
        'weight',
        'follow_up_date',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'visit_date'     => 'date',
        'follow_up_date' => 'date',
    ];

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

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
