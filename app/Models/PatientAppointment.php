<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PatientAppointment extends Model
{
    use SoftDeletes;

    public const STATUSES = ['Scheduled', 'Confirmed', 'Checked-in', 'Completed', 'Cancelled', 'No-show'];

    // Statuses that occupy a slot. Cancelled / No-show free it again.
    public const BLOCKING = ['Scheduled', 'Confirmed', 'Checked-in', 'Completed'];

    // Allowed status flow
    public const TRANSITIONS = [
        'Scheduled'  => ['Confirmed', 'Checked-in', 'Cancelled', 'No-show'],
        'Confirmed'  => ['Checked-in', 'Cancelled', 'No-show'],
        'Checked-in' => ['Completed'],
        'Completed'  => [],
        'Cancelled'  => [],
        'No-show'    => [],
    ];

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'reason',
        'notes',
        'cancellation_reason',
        'booked_by',
    ];

    // 'appointment_no' is generated automatically and is not fillable.

    protected $casts = [
        'appointment_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function (PatientAppointment $appointment) {
            $appointment->appointment_no = 'APT-' . str_pad((string) $appointment->id, 6, '0', STR_PAD_LEFT);
            $appointment->saveQuietly();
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

    public function bookedBy()
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'appointment_id');
    }

    // ---------- Helpers ----------

    public function allowedTransitions(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    /**
     * Only open appointments can be moved to another date / slot.
     */
    public function isReschedulable(): bool
    {
        return in_array($this->status, ['Scheduled', 'Confirmed'], true);
    }

    public function getStartLabelAttribute(): string
    {
        return \Carbon\Carbon::parse($this->start_time)->format('h:i A');
    }

    public function getEndLabelAttribute(): string
    {
        return \Carbon\Carbon::parse($this->end_time)->format('h:i A');
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Scheduled'  => 'info',
            'Confirmed'  => 'primary',
            'Checked-in' => 'warning',
            'Completed'  => 'success',
            'Cancelled'  => 'danger',
            'No-show'    => 'secondary',
            default      => 'light',
        };
    }
}
