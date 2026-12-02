<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    public const TYPES = ['service', 'consultation', 'bed', 'custom'];

    protected $fillable = [
        'invoice_id',
        'hospital_service_id',
        'item_type',
        'description',
        'quantity',
        'unit_price',
        'amount',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function service()
    {
        return $this->belongsTo(HospitalService::class, 'hospital_service_id');
    }
}
