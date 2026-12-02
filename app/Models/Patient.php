<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'blood_group',
        'photo',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'allergies',
        'chronic_conditions',
        'status',
        'created_by',
    ];

    // 'mrn' is intentionally NOT fillable: it is generated automatically
    // and must never be changed from a form.

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Auto-generate MRN when a patient is created.
     */
    protected static function booted(): void
    {
        static::creating(function (Patient $patient) {
            if (empty($patient->mrn)) {
                $patient->mrn = self::generateMrn();
            }
        });
    }

    /**
     * Format: MRN-2026-000001 (resets sequence every year).
     * Call Patient::create() inside DB::transaction() so lockForUpdate works.
     * The unique index on `mrn` is the final safety net.
     */
    public static function generateMrn(): string
    {
        $year = now()->format('Y');
        $prefix = "MRN-{$year}-";

        $lastMrn = self::withTrashed()
            ->where('mrn', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('mrn')
            ->value('mrn');

        $next = $lastMrn ? ((int) substr($lastMrn, -6)) + 1 : 1;

        return $prefix . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }

    // ---------- Accessors ----------

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth->age;
    }

    // ---------- Relations ----------

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }

    // The admission the patient is in right now (null if not admitted)
    public function currentAdmission()
    {
        return $this->hasOne(Admission::class)->where('status', 'Admitted');
    }
}
