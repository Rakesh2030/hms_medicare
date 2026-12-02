@extends('backend.layouts.app')
@section('title', 'Invoices')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Invoices</h4>

                    @can('invoices.create')
                        <a href="{{ route('invoices.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> New Invoice
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Summary --}}
                <div class="row mb-4">
                    <div class="col-12 col-md-4 mb-2">
                        <div class="border rounded p-3 text-center">
                            <h3 class="mb-0 text-success">&#8377;{{ number_format($stats['todayCollection'], 2) }}</h3>
                            <small class="text-muted">Collected today</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <div class="border rounded p-3 text-center">
                            <h3 class="mb-0 text-danger">&#8377;{{ number_format($stats['outstanding'], 2) }}</h3>
                            <small class="text-muted">Outstanding</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <div class="border rounded p-3 text-center">
                            <h3 class="mb-0 text-warning">{{ $stats['unpaidCount'] }}</h3>
                            <small class="text-muted">Unpaid invoices</small>
                        </div>
                    </div>
                </div>

                {{-- Filters --}}
                <form action="{{ route('invoices.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2"
                        placeholder="Invoice no, MRN, name or phone" value="{{ request('search') }}"
                        style="min-width: 230px;">

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">All Status</option>
                        @foreach (\App\Models\Invoice::STATUSES as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}</option>
                        @endforeach
                    </select>

                    <label class="mr-1 mb-2 text-muted">From</label>
                    <input type="date" name="from" class="form-control mr-2 mb-2" value="{{ request('from') }}">
                    <label class="mr-1 mb-2 text-muted">To</label>
                    <input type="date" name="to" class="form-control mr-2 mb-2" value="{{ request('to') }}">

                    <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>

                    @if (request()->hasAny(['search', 'status', 'from', 'to']))
                        <a href="{{ route('invoices.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
                    @endif
                </form>

                {{-- Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Invoice No.</th>
                                    <th>Date</th>
                                    <th>Patient</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($invoices as $invoice)
                                    <tr>
                                        <td>{{ $invoices->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $invoice->invoice_no }}</strong></td>
                                        <td>{{ $invoice->invoice_date->format('d-m-Y') }}</td>
                                        <td>
                                            {{ $invoice->patient?->full_name }}<br>
                                            <small class="text-muted">{{ $invoice->patient?->mrn }}</small>
                                        </td>
                                        <td>&#8377;{{ number_format((float) $invoice->total_amount, 2) }}</td>
                                        <td>&#8377;{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                                        <td>
                                            @if ($invoice->status === 'Cancelled')
                                                -
                                            @else
                                                &#8377;{{ number_format($invoice->balance, 2) }}
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $invoice->status_color }}">{{ $invoice->status }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('invoices.show', $invoice->id) }}"
                                                class="btn btn-outline-info btn-sm">
                                                <i class="mdi mdi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No invoices found.
                                            @can('invoices.create')
                                                <a href="{{ route('invoices.create') }}">Create Invoice</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $invoices->links() }}</div>

            </div>
        </div>
    </div>

@endsection
