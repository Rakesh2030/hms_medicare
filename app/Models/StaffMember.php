<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffMember extends Model
{
    use SoftDeletes;

    // Must match the role names created in RolesAndPermissionsSeeder.
    // Admin / Super Admin / Doctor / Patient are intentionally NOT assignable here.
    public const ROLES = ['Receptionist', 'Nurse', 'Lab Technician', 'Pharmacist', 'Accountant'];

    public const SHIFTS = ['General', 'Morning', 'Evening', 'Night'];

    protected $fillable = [
        'user_id',
        'staff_role',
        'department_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone',
        'email',
        'photo',
        'address',
        'designation',
        'qualification',
        'shift',
        'joining_date',
        'emergency_contact_name',
        'emergency_contact_phone',
        'status',
    ];

    // 'employee_code' is generated automatically and is not fillable.

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date'  => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function (StaffMember $staff) {
            $staff->employee_code = 'EMP-' . str_pad((string) $staff->id, 5, '0', STR_PAD_LEFT);
            $staff->saveQuietly();
        });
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

    // ---------- Accessors ----------

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getRoleColorAttribute(): string
    {
        return match ($this->staff_role) {
            'Receptionist'   => 'info',
            'Nurse'          => 'success',
            'Lab Technician' => 'warning',
            'Pharmacist'     => 'primary',
            'Accountant'     => 'secondary',
            default          => 'light',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}
