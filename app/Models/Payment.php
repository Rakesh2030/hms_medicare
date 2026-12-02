<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const METHODS = ['Cash', 'Card', 'UPI', 'Bank Transfer', 'Cheque', 'Insurance'];

    protected $fillable = [
        'invoice_id',
        'amount',
        'payment_method',
        'payment_date',
        'reference_no',
        'notes',
        'received_by',
    ];

    // 'receipt_no' is generated automatically and is not fillable.

    protected $casts = [
        'payment_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function (Payment $payment) {
            $payment->receipt_no = 'RCT-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
            $payment->saveQuietly();
        });
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
