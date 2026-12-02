<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    public const STATUSES = ['Draft', 'Issued', 'Partially Paid', 'Paid', 'Cancelled'];

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'admission_id',
        'invoice_date',
        'status',
        'issued_at',
        'subtotal',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'notes',
        'cancelled_at',
        'cancellation_reason',
        'cancelled_by',
        'created_by',
    ];

    // 'invoice_no' is generated automatically and is not fillable.

    protected $casts = [
        'invoice_date' => 'date',
        'issued_at'    => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::created(function (Invoice $invoice) {
            $invoice->invoice_no = 'INV-' . str_pad((string) $invoice->id, 6, '0', STR_PAD_LEFT);
            $invoice->saveQuietly();
        });
    }

    // ---------- Relations ----------

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(PatientAppointment::class, 'appointment_id');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->orderBy('payment_date')->orderBy('id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    // ---------- Helpers ----------

    public function getBalanceAttribute(): float
    {
        return round((float) $this->total_amount - (float) $this->paid_amount, 2);
    }

    // Only a Draft can be edited
    public function isEditable(): bool
    {
        return $this->status === 'Draft';
    }

    public function canTakePayment(): bool
    {
        return in_array($this->status, ['Issued', 'Partially Paid'], true);
    }

    // Once money is received the invoice cannot be cancelled (needs a refund process)
    public function canCancel(): bool
    {
        return in_array($this->status, ['Draft', 'Issued'], true)
            && (float) $this->paid_amount <= 0;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Draft'          => 'secondary',
            'Issued'         => 'info',
            'Partially Paid' => 'warning',
            'Paid'           => 'success',
            'Cancelled'      => 'danger',
            default          => 'light',
        };
    }
}
