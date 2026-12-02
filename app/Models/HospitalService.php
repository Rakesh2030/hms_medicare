<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HospitalService extends Model
{
    use SoftDeletes;
 
    public const CATEGORIES = [
        'Consultation',
        'Procedure',
        'Diagnostic',
        'Laboratory',
        'Radiology',
        'Room Charges',
        'Pharmacy',
        'Other',
    ];
 
    protected $fillable = [
        'name',
        'category',
        'department_id',
        'price',
        'description',
        'status',
    ];
 
    // 'service_code' is generated automatically and is not fillable.
 
    protected static function booted(): void
    {
        static::created(function (HospitalService $service) {
            $service->service_code = 'SRV-' . str_pad((string) $service->id, 5, '0', STR_PAD_LEFT);
            $service->saveQuietly();
        });
    }
 
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
 
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }
}
