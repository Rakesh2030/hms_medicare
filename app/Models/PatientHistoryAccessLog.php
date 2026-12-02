<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientHistoryAccessLog extends Model
{
    // Append-only table: only created_at exists
    public const UPDATED_AT = null;

    protected $fillable = [
        'patient_id',
        'user_id',
        'action',
        'ip_address',
        'user_agent',
    ];

    /**
     * Record who accessed a patient's history.
     * $action: viewed | created | updated
     */
    public static function record(Patient $patient, string $action): self
    {
        return self::create([
            'patient_id' => $patient->id,
            'user_id'    => auth()->id(),
            'action'     => $action,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
        ]);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
