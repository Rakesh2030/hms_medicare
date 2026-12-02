<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_normalized',
        'gender',
        'date_of_birth',
        'mrn',
        'department_id',
        'doctor_id',
        'preferred_date',
        'preferred_time',
        'reason',
        'status',
        'rejection_reason',
        'patient_id',
        'appointment_id',
        'handled_by',
        'handled_at',
        'ip_address',
    ];

    // 'reference_no' is generated automatically and is not fillable.

    protected $casts = [
        'date_of_birth'  => 'date',
        'preferred_date' => 'date',
        'handled_at'     => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(function (AppointmentRequest $request) {
            $request->reference_no = 'REQ-' . str_pad((string) $request->id, 6, '0', STR_PAD_LEFT);
            $request->saveQuietly();
        });
    }

    // ---------- Relations ----------

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(PatientAppointment::class, 'appointment_id');
    }

    public function handledBy()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    // ---------- Helpers ----------

    public function isPending(): bool
    {
        return $this->status === 'Pending';
    }

    public function getFirstNameAttribute(): string
    {
        return preg_split('/\s+/', trim($this->name), 2)[0];
    }

    public function getLastNameAttribute(): ?string
    {
        return preg_split('/\s+/', trim($this->name), 2)[1] ?? null;
    }

    public function getPreferredTimeLabelAttribute(): ?string
    {
        return $this->preferred_time
            ? \Carbon\Carbon::parse($this->preferred_time)->format('h:i A')
            : null;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Pending'   => 'warning',
            'Confirmed' => 'success',
            'Rejected'  => 'danger',
            default     => 'light',
        };
    }
}
