<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\HospitalService;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\PatientAppointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('patient')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($inner) use ($search) {
                    $inner->where('invoice_no', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($p) use ($search) {
                            $p->where('mrn', 'like', "%{$search}%")
                                ->orWhere('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('from'), fn($q) => $q->whereDate('invoice_date', '>=', $request->from))
            ->when($request->filled('to'), fn($q) => $q->whereDate('invoice_date', '<=', $request->to))
            ->orderByDesc('invoice_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'todayCollection' => (float) Payment::whereDate('payment_date', now()->toDateString())->sum('amount'),
            'outstanding'     => (float) Invoice::whereIn('status', ['Issued', 'Partially Paid'])
                ->selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as due')->value('due'),
            'unpaidCount'     => Invoice::whereIn('status', ['Issued', 'Partially Paid'])->count(),
        ];

        return view('backend.invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Optional ?appointment=ID or ?admission=ID pre-fills the line items,
     * ?patient_id=ID pre-selects the patient.
     */
    public function create(Request $request)
    {
        $appointment = $request->filled('appointment')
            ? PatientAppointment::with('doctor')->find($request->appointment)
            : null;

        $admission = $request->filled('admission')
            ? Admission::with('stays.bed.room.type')->find($request->admission)
            : null;

        $selectedPatientId = $request->query('patient_id', $appointment?->patient_id ?? $admission?->patient_id);

        // Warn if this visit / admission was already billed
        $existing = collect();
        if ($appointment || $admission) {
            $existing = Invoice::where('status', '!=', 'Cancelled')
                ->where(function ($q) use ($appointment, $admission) {
                    if ($appointment) {
                        $q->orWhere('appointment_id', $appointment->id);
                    }
                    if ($admission) {
                        $q->orWhere('admission_id', $admission->id);
                    }
                })
                ->get();
        }

        return view('backend.invoices.create', array_merge($this->formData(), [
            'invoice'           => null,
            'appointment'       => $appointment,
            'admission'         => $admission,
            'selectedPatientId' => $selectedPatientId,
            'items'             => $this->prefillItems($appointment, $admission),
            'existing'          => $existing,
        ]));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(array_merge($this->rules(), [
            'patient_id' => ['required', Rule::exists('patients', 'id')
                ->whereNull('deleted_at')->where('status', 'Active')],
            'appointment_id' => ['nullable', Rule::exists('patient_appointments', 'id')
                ->where('patient_id', $request->input('patient_id'))],
            'admission_id' => ['nullable', Rule::exists('admissions', 'id')
                ->where('patient_id', $request->input('patient_id'))],
        ]));

        $invoice = $this->persist(null, $validated);

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', "Draft invoice created: {$invoice->fresh()->invoice_no}. Review it, then issue it.");
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'items', 'payments.receivedBy', 'appointment', 'admission', 'createdBy', 'cancelledBy']);

        return view('backend.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        if (! $invoice->isEditable()) {
            return redirect()
                ->route('invoices.show', $invoice)
                ->with('error', 'Only a Draft invoice can be edited.');
        }

        $invoice->load(['patient', 'items']);

        $items = $invoice->items->map(fn(InvoiceItem $item) => [
            'hospital_service_id' => $item->hospital_service_id,
            'item_type'           => $item->item_type,
            'description'         => $item->description,
            'quantity'            => $item->quantity,
            'unit_price'          => (float) $item->unit_price,
        ])->all();

        return view('backend.invoices.edit', array_merge($this->formData(), [
            'invoice'           => $invoice,
            'appointment'       => null,
            'admission'         => null,
            'selectedPatientId' => $invoice->patient_id,
            'items'             => $items,
            'existing'          => collect(),
        ]));
    }

    public function update(Request $request, Invoice $invoice)
    {
        if (! $invoice->isEditable()) {
            return redirect()
                ->route('invoices.show', $invoice)
                ->with('error', 'Only a Draft invoice can be edited.');
        }

        $this->persist($invoice, $request->validate($this->rules()));

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Invoice updated.');
    }

    /**
     * Draft -> Issued. After this the invoice is locked.
     */
    public function issue(Invoice $invoice)
    {
        if (! $invoice->isEditable()) {
            return back()->with('error', 'Only a Draft invoice can be issued.');
        }

        if ((float) $invoice->total_amount <= 0) {
            return back()->with('error', 'An invoice with a zero total cannot be issued.');
        }

        $invoice->update([
            'status'    => 'Issued',
            'issued_at' => now(),
        ]);

        return back()->with('success', 'Invoice issued. It is now locked and ready for payment.');
    }

    public function cancel(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:255',
        ]);

        if (! $invoice->canCancel()) {
            return back()->with('error', 'This invoice cannot be cancelled (payment already received, or already closed).');
        }

        $invoice->update([
            'status'              => 'Cancelled',
            'cancelled_at'        => now(),
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancelled_by'        => auth()->id(),
        ]);

        return back()->with('success', 'Invoice cancelled.');
    }

    /**
     * Record a payment against an Issued / Partially Paid invoice.
     */
    public function storePayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount'         => 'required|numeric|min:0.01|max:9999999.99',
            'payment_method' => ['required', Rule::in(Payment::METHODS)],
            'payment_date'   => 'required|date|before_or_equal:today',
            'reference_no'   => 'nullable|string|max:100',
            'notes'          => 'nullable|string|max:255',
        ]);

        $payment = DB::transaction(function () use ($invoice, $validated) {
            // Lock the invoice so two people cannot overpay it at the same time
            $locked = Invoice::whereKey($invoice->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canTakePayment()) {
                throw ValidationException::withMessages([
                    'amount' => 'This invoice cannot take payments (it must be Issued or Partially Paid).',
                ]);
            }

            $amount = round((float) $validated['amount'], 2);

            if ($amount > $locked->balance + 0.001) {
                throw ValidationException::withMessages([
                    'amount' => 'The amount cannot be more than the balance of ' . number_format($locked->balance, 2) . '.',
                ]);
            }

            $payment = Payment::create(array_merge($validated, [
                'invoice_id'  => $locked->id,
                'amount'      => $amount,
                'received_by' => auth()->id(),
            ]));

            $paid = round((float) $locked->payments()->sum('amount'), 2);

            $locked->update([
                'paid_amount' => $paid,
                'status'      => abs((float) $locked->total_amount - $paid) < 0.005 ? 'Paid' : 'Partially Paid',
            ]);

            return $payment;
        });

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Payment recorded. Receipt: ' . $payment->fresh()->receipt_no);
    }

    /**
     * Printable invoice.
     */
    public function print(Invoice $invoice)
    {
        $invoice->load(['patient', 'items', 'payments']);

        return view('backend.invoices.print', compact('invoice'));
    }

    /**
     * Printable payment receipt.
     */
    public function receipt(Payment $payment)
    {
        $payment->load(['invoice.patient', 'receivedBy']);

        return view('backend.invoices.receipt', compact('payment'));
    }
 
    // ------------------------------------------------------------------

    /**
     * Save (create or update) an invoice and its items.
     * All totals are calculated here - nothing from the browser is trusted.
     */
    private function persist(?Invoice $invoice, array $validated): Invoice
    {
        return DB::transaction(function () use ($invoice, $validated) {
            $items = collect($validated['items'])->map(fn($item) => [
                'hospital_service_id' => $item['hospital_service_id'] ?? null,
                'item_type'           => $item['item_type'],
                'description'         => $item['description'],
                'quantity'            => (int) $item['quantity'],
                'unit_price'          => round((float) $item['unit_price'], 2),
                'amount'              => round((int) $item['quantity'] * (float) $item['unit_price'], 2),
            ]);

            $subtotal   = round((float) $items->sum('amount'), 2);
            $discount   = round((float) ($validated['discount_amount'] ?? 0), 2);
            $taxPercent = round((float) ($validated['tax_percent'] ?? 0), 2);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_amount' => 'The discount cannot be more than the subtotal.',
                ]);
            }

            $taxable = $subtotal - $discount;
            $tax     = round($taxable * $taxPercent / 100, 2);
            $total   = round($taxable + $tax, 2);

            $data = [
                'appointment_id'  => $validated['appointment_id'] ?? null,
                'admission_id'    => $validated['admission_id'] ?? null,
                'invoice_date'    => $validated['invoice_date'],
                'notes'           => $validated['notes'] ?? null,
                'subtotal'        => $subtotal,
                'discount_amount' => $discount,
                'tax_percent'     => $taxPercent,
                'tax_amount'      => $tax,
                'total_amount'    => $total,
            ];

            if ($invoice) {
                // patient and links are fixed after creation
                unset($data['appointment_id'], $data['admission_id']);
                $invoice->update($data);
                $invoice->items()->delete();
            } else {
                $invoice = Invoice::create(array_merge($data, [
                    'patient_id' => $validated['patient_id'],
                    'status'     => 'Draft',
                    'created_by' => auth()->id(),
                ]));
            }

            $invoice->items()->createMany($items->all());

            return $invoice;
        });
    }

    /**
     * Starting line items when billing from an appointment or an admission.
     */
    private function prefillItems(?PatientAppointment $appointment, ?Admission $admission): array
    {
        $items = [];

        if ($appointment && $appointment->doctor) {
            $items[] = [
                'hospital_service_id' => null,
                'item_type'           => 'consultation',
                'description'         => 'Consultation - ' . $appointment->doctor->display_name,
                'quantity'            => 1,
                'unit_price'          => (float) $appointment->doctor->consultation_fee,
            ];
        }

        if ($admission) {
            foreach ($admission->stays as $stay) {
                $to = $stay->to_at ? $stay->to_at->format('d-m-Y') : now()->format('d-m-Y');

                $items[] = [
                    'hospital_service_id' => null,
                    'item_type'           => 'bed',
                    'description'         => 'Bed charges - ' . $stay->bed->room->room_number . '-' . $stay->bed->bed_number
                        . ' (' . $stay->from_at->format('d-m-Y') . ' to ' . $to . ')',
                    'quantity'            => $stay->chargeable_days,
                    'unit_price'          => (float) $stay->daily_charge,
                ];
            }
        }

        return $items;
    }

    private function formData(): array
    {
        return [
            'patients' => Patient::where('status', 'Active')->orderBy('first_name')->get(),
            'services' => HospitalService::active()->orderBy('name')->get(['id', 'name', 'price']),
        ];
    }

    private function rules(): array
    {
        return [
            'invoice_date'  => 'required|date|before_or_equal:today',
            'discount_amount' => 'nullable|numeric|min:0|max:9999999.99',
            'tax_percent'   => 'nullable|numeric|min:0|max:100',
            'notes'         => 'nullable|string|max:1000',

            'items'                       => 'required|array|min:1|max:100',
            'items.*.hospital_service_id' => 'nullable|exists:hospital_services,id',
            'items.*.item_type'           => ['required', Rule::in(InvoiceItem::TYPES)],
            'items.*.description'         => 'required|string|max:255',
            'items.*.quantity'            => 'required|integer|min:1|max:9999',
            'items.*.unit_price'          => 'required|numeric|min:0|max:9999999.99',
        ];
    }
}
