<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'department_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone',
        'email',
        'photo',
        'qualification',
        'medical_registration_number',
        'experience_years',
        'consultation_fee',
        'joining_date',
        'bio',
        'status',
        'show_on_website',
        'is_featured',
    ];

    // 'doctor_code' is generated automatically and is not fillable.

    protected $casts = [
        'date_of_birth'   => 'date',
        'joining_date'    => 'date',
        'show_on_website' => 'boolean',
        'is_featured'     => 'boolean',
    ];

    protected static function booted(): void
    {
        // DOC-00001 style code, derived from the id (no race conditions)
        static::created(function (Doctor $doctor) {
            $doctor->doctor_code = 'DOC-' . str_pad((string) $doctor->id, 5, '0', STR_PAD_LEFT);
            $doctor->saveQuietly();
        });
    }

    // ---------- Accessors ----------

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getDisplayNameAttribute(): string
    {
        return 'Dr. ' . $this->full_name;
    }

    // ---------- Relations ----------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function specializations()
    {
        return $this->belongsToMany(Specialization::class, 'doctor_specialization');
    }

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function leaves()
    {
        return $this->hasMany(DoctorLeave::class);
    }

    // ---------- Helpers ----------

    /**
     * Works on that weekday and is not on leave.
     * Uses the already loaded 'schedules' and 'leaves' relations (no extra queries).
     */
    public function isAvailableOn(\Carbon\Carbon $date): bool
    {
        $date = $date->copy()->startOfDay();

        if (! $this->schedules->contains('day_of_week', $date->format('l'))) {
            return false;
        }

        return ! $this->leaves->contains(
            fn($leave) => $leave->date_from->lte($date) && $leave->date_to->gte($date)
        );
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Is the doctor on leave on the given date (default: today)?
     */
    public function isOnLeave($date = null): bool
    {
        $date = $date ? \Carbon\Carbon::parse($date)->toDateString() : now()->toDateString();

        return $this->leaves()
            ->whereDate('date_from', '<=', $date)
            ->whereDate('date_to', '>=', $date)
            ->exists();
    }
}
