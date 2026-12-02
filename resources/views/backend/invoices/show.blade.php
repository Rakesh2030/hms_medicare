@extends('backend.layouts.app')

@section('title', 'Invoice Details')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ================= Header ================= --}}
        <div class="card mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">{{ $invoice->invoice_no }}</h3>
                    <p class="mb-0">
                        <span class="badge badge-{{ $invoice->status_color }}">{{ $invoice->status }}</span>
                        <span class="text-muted ml-2">
                            Dated {{ $invoice->invoice_date->format('d-m-Y') }}
                            @if ($invoice->issued_at)
                                &bull; Issued {{ $invoice->issued_at->format('d-m-Y h:i A') }}
                            @endif
                        </span>
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    @if ($invoice->status !== 'Cancelled')
                        <a href="{{ route('invoices.print', $invoice->id) }}" target="_blank"
                            class="btn btn-outline-secondary btn-sm mr-2">
                            <i class="mdi mdi-printer"></i> Print
                        </a>
                    @endif

                    @can('invoices.update')
                        @if ($invoice->isEditable())
                            <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-outline-primary btn-sm mr-2">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                        @endif
                    @endcan

                    <a href="{{ route('invoices.index') }}" class="btn btn-light btn-sm">Back to List</a>
                </div>
            </div>
        </div>

        @if ($invoice->status === 'Cancelled')
            <div class="alert alert-danger">
                <i class="mdi mdi-cancel"></i>
                Cancelled on {{ $invoice->cancelled_at->format('d-m-Y h:i A') }}
                by {{ $invoice->cancelledBy?->name ?? 'N/A' }}.
                Reason: {{ $invoice->cancellation_reason }}
            </div>
        @endif

        <div class="row">

            {{-- Patient --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Patient</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Name</th>
                                    <td>
                                        @can('patients.view')
                                            <a href="{{ route('patients.show', $invoice->patient_id) }}">
                                                {{ $invoice->patient->full_name }}</a>
                                        @else
                                            {{ $invoice->patient->full_name }}
                                        @endcan
                                    </td>
                                </tr>
                                <tr>
                                    <th>MRN</th>
                                    <td><strong>{{ $invoice->patient->mrn }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $invoice->patient->phone }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Links --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Billing For</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Appointment</th>
                                    <td>
                                        @if ($invoice->appointment)
                                            <a href="{{ route('patient-appointments.show', $invoice->appointment_id) }}">
                                                {{ $invoice->appointment->appointment_no }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Admission</th>
                                    <td>
                                        @if ($invoice->admission)
                                            <a href="{{ route('admissions.show', $invoice->admission_id) }}">
                                                {{ $invoice->admission->admission_no }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created By</th>
                                    <td>{{ $invoice->createdBy?->name ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= Items ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Items</h5>

                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Description</th>
                                <th class="text-right">Qty</th>
                                <th class="text-right">Unit Price</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-right">{{ $item->quantity }}</td>
                                    <td class="text-right">&#8377;{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="text-right">&#8377;{{ number_format((float) $item->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right">Subtotal</td>
                                <td class="text-right">&#8377;{{ number_format((float) $invoice->subtotal, 2) }}</td>
                            </tr>
                            @if ((float) $invoice->discount_amount > 0)
                                <tr>
                                    <td colspan="4" class="text-right">Discount</td>
                                    <td class="text-right">-
                                        &#8377;{{ number_format((float) $invoice->discount_amount, 2) }}</td>
                                </tr>
                            @endif
                            @if ((float) $invoice->tax_amount > 0)
                                <tr>
                                    <td colspan="4" class="text-right">Tax
                                        ({{ rtrim(rtrim(number_format((float) $invoice->tax_percent, 2), '0'), '.') }}%)
                                    </td>
                                    <td class="text-right">&#8377;{{ number_format((float) $invoice->tax_amount, 2) }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th colspan="4" class="text-right">Total</th>
                                <th class="text-right">&#8377;{{ number_format((float) $invoice->total_amount, 2) }}</th>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-right">Paid</td>
                                <td class="text-right text-success">
                                    &#8377;{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                            </tr>
                            @if ($invoice->status !== 'Cancelled')
                                <tr>
                                    <th colspan="4" class="text-right">Balance</th>
                                    <th class="text-right {{ $invoice->balance > 0 ? 'text-danger' : 'text-success' }}">
                                        &#8377;{{ number_format($invoice->balance, 2) }}
                                    </th>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>

                @if ($invoice->notes)
                    <p class="mt-3 mb-0 text-muted"><strong>Notes:</strong> {{ $invoice->notes }}</p>
                @endif
            </div>
        </div>

        {{-- ================= Issue ================= --}}
        @can('invoices.update')
            @if ($invoice->isEditable())
                <div class="card mb-4">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Issue Invoice</h5>
                            <p class="mb-0 text-muted">
                                Issuing locks the items and amounts and lets you collect payments.
                            </p>
                        </div>

                        <form action="{{ route('invoices.issue', $invoice->id) }}" method="POST"
                            onsubmit="return confirm('Issue this invoice? It cannot be edited afterwards.');"
                            class="mt-3 mt-md-0">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="mdi mdi-check"></i> Issue Invoice
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @endcan

        {{-- ================= Payments ================= --}}
        <div class="row">

            <div class="@if ($invoice->canTakePayment()) col-lg-7 @else col-lg-12 @endif grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Payments</h5>

                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Receipt</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th class="text-right">Amount</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($invoice->payments as $payment)
                                        <tr>
                                            <td><strong>{{ $payment->receipt_no }}</strong></td>
                                            <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                                            <td>{{ $payment->payment_method }}</td>
                                            <td>{{ $payment->reference_no ?: '-' }}</td>
                                            <td class="text-right">&#8377;{{ number_format((float) $payment->amount, 2) }}
                                            </td>
                                            <td>
                                                <a href="{{ route('payments.receipt', $payment->id) }}" target="_blank"
                                                    class="btn btn-outline-secondary btn-sm">
                                                    <i class="mdi mdi-printer"></i> Receipt
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No payments yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            @can('payments.create')
                @if ($invoice->canTakePayment())
                    <div class="col-lg-5 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Record Payment</h5>

                                <form action="{{ route('invoices.payments.store', $invoice->id) }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <label for="amount">Amount (&#8377;) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="0.01" max="{{ $invoice->balance }}"
                                            name="amount" id="amount" class="form-control"
                                            value="{{ old('amount', $invoice->balance) }}" required>
                                        <small class="text-muted">Balance due:
                                            &#8377;{{ number_format($invoice->balance, 2) }}</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <label for="payment_method">Method <span class="text-danger">*</span></label>
                                            <select name="payment_method" id="payment_method" class="form-control" required>
                                                @foreach (\App\Models\Payment::METHODS as $method)
                                                    <option value="{{ $method }}"
                                                        {{ old('payment_method', 'Cash') == $method ? 'selected' : '' }}>
                                                        {{ $method }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-6 form-group">
                                            <label for="payment_date">Date <span class="text-danger">*</span></label>
                                            <input type="date" name="payment_date" id="payment_date" class="form-control"
                                                max="{{ date('Y-m-d') }}" value="{{ old('payment_date', date('Y-m-d')) }}"
                                                required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="reference_no">Reference / Txn No.</label>
                                        <input type="text" name="reference_no" id="reference_no" class="form-control"
                                            maxlength="100" value="{{ old('reference_no') }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="notes">Notes</label>
                                        <input type="text" name="notes" id="notes" class="form-control"
                                            maxlength="255" value="{{ old('notes') }}">
                                    </div>

                                    <button type="submit" class="btn btn-success">Record Payment</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endcan

        </div>

        {{-- ================= Cancel ================= --}}
        @can('invoices.cancel')
            @if ($invoice->canCancel())
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title text-danger">Cancel Invoice</h5>

                        <form action="{{ route('invoices.cancel', $invoice->id) }}" method="POST" class="form-inline"
                            onsubmit="return confirm('Cancel this invoice? This cannot be undone.');">
                            @csrf
                            <input type="text" name="cancellation_reason" class="form-control mr-2 mb-2"
                                placeholder="Reason for cancellation" required maxlength="255" style="min-width: 280px;">
                            <button type="submit" class="btn btn-outline-danger btn-sm mb-2">Cancel Invoice</button>
                        </form>
                        <small class="text-muted">Only possible while no payment has been received.</small>
                    </div>
                </div>
            @endif
        @endcan

    </div>

@endsection
