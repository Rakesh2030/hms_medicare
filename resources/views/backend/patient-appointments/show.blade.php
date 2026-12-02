@extends('backend.layouts.app')

@section('title', 'Appointment Details')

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
                    <h3 class="mb-1">{{ $appointment->appointment_no }}</h3>
                    <p class="mb-0">
                        <span class="badge badge-{{ $appointment->status_color }}">{{ $appointment->status }}</span>
                        <span class="text-muted ml-2">
                            {{ $appointment->appointment_date->format('l, d-m-Y') }}
                            &bull; {{ $appointment->start_label }} &ndash; {{ $appointment->end_label }}
                        </span>
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    @can('update', $appointment)
                        @if ($appointment->isReschedulable())
                            <a href="{{ route('patient-appointments.edit', $appointment->id) }}"
                                class="btn btn-outline-primary btn-sm mr-2">
                                <i class="mdi mdi-calendar-edit"></i> Reschedule
                            </a>
                        @endif
                    @endcan

                    <a href="{{ route('patient-appointments.index') }}" class="btn btn-light btn-sm">Back to List</a>
                </div>
            </div>
        </div>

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
                                            <a href="{{ route('patients.show', $appointment->patient_id) }}">
                                                {{ $appointment->patient->full_name }}
                                            </a>
                                        @else
                                            {{ $appointment->patient->full_name }}
                                        @endcan
                                    </td>
                                </tr>
                                <tr>
                                    <th>MRN</th>
                                    <td><strong>{{ $appointment->patient->mrn }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Gender / Age</th>
                                    <td>{{ $appointment->patient->gender }} / {{ $appointment->patient->age }} yrs</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $appointment->patient->phone }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Doctor --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Doctor</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Name</th>
                                    <td>
                                        @can('doctors.view')
                                            <a href="{{ route('doctors.show', $appointment->doctor_id) }}">
                                                {{ $appointment->doctor->display_name }}
                                            </a>
                                        @else
                                            {{ $appointment->doctor->display_name }}
                                        @endcan
                                    </td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td>{{ $appointment->doctor->department?->name ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Fee</th>
                                    <td>&#8377;{{ number_format((float) $appointment->doctor->consultation_fee, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Booked By</th>
                                    <td>
                                        {{ $appointment->bookedBy?->name ?? 'N/A' }}
                                        <small class="text-muted d-block">
                                            {{ $appointment->created_at->format('d-m-Y h:i A') }}
                                        </small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Reason / notes --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Visit Details</h5>
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 20%;">Reason</th>
                            <td>{{ $appointment->reason ?: 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th>Notes</th>
                            <td>{{ $appointment->notes ?: 'None' }}</td>
                        </tr>
                        @if ($appointment->status === 'Cancelled')
                            <tr>
                                <th>Cancellation Reason</th>
                                <td class="text-danger">{{ $appointment->cancellation_reason }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ================= Status actions ================= --}}
        @can('update', $appointment)
            @if (count($appointment->allowedTransitions()))
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Update Status</h5>

                        <div class="d-flex flex-wrap align-items-start">
                            @foreach ($appointment->allowedTransitions() as $next)
                                @if ($next === 'Cancelled')
                                    <form action="{{ route('patient-appointments.status', $appointment->id) }}" method="POST"
                                        class="form-inline mr-3 mb-2" onsubmit="return confirm('Cancel this appointment?');">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Cancelled">
                                        <input type="text" name="cancellation_reason"
                                            class="form-control form-control-sm mr-2" placeholder="Reason for cancellation"
                                            required style="min-width: 220px;">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel Appointment</button>
                                    </form>
                                @else
                                    <form action="{{ route('patient-appointments.status', $appointment->id) }}" method="POST"
                                        class="mr-2 mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $next }}">
                                        <button type="submit" class="btn btn-outline-primary btn-sm">
                                            Mark as {{ $next }}
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endcan

        {{-- ================= Billing ================= --}}
        @if (in_array($appointment->status, ['Checked-in', 'Completed']))
            @can('invoices.create')
                <div class="card mb-4">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Billing</h5>
                            <p class="mb-0 text-muted">Create an invoice with the consultation fee filled in.</p>
                        </div>

                        <a href="{{ route('invoices.create', ['appointment' => $appointment->id]) }}"
                            class="btn btn-outline-success btn-sm mt-3 mt-md-0">
                            <i class="mdi mdi-receipt"></i> Create Invoice
                        </a>
                    </div>
                </div>
            @endcan
        @endif

        {{-- ================= Admission ================= --}}
        @if (in_array($appointment->status, ['Checked-in', 'Completed']))
            @can('admissions.create')
                <div class="card mb-4">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">Admission</h5>
                            <p class="mb-0 text-muted">Does this patient need to be admitted?</p>
                        </div>

                        <a href="{{ route('admissions.create', ['appointment' => $appointment->id]) }}"
                            class="btn btn-outline-danger btn-sm mt-3 mt-md-0">
                            <i class="mdi mdi-hospital-building"></i> Admit Patient
                        </a>
                    </div>
                </div>
            @endcan
        @endif

        {{-- ================= Medical record link ================= --}}
        @if (in_array($appointment->status, ['Checked-in', 'Completed']))
            @canany(['create', 'viewAny'], App\Models\MedicalRecord::class)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Medical Record</h5>

                        @can('viewAny', App\Models\MedicalRecord::class)
                            @if ($appointment->medicalRecords->isNotEmpty())
                                <p class="text-success mb-2">
                                    <i class="mdi mdi-check-circle"></i>
                                    {{ $appointment->medicalRecords->count() }} medical record(s) linked to this visit.
                                </p>
                                <a href="{{ route('patients.history.index', $appointment->patient_id) }}"
                                    class="btn btn-outline-info btn-sm mr-2">View History</a>
                            @endif
                        @endcan

                        @can('create', App\Models\MedicalRecord::class)
                            <a href="{{ route('patients.history.create', ['patient' => $appointment->patient_id, 'appointment' => $appointment->id]) }}"
                                class="btn btn-outline-primary btn-sm">
                                <i class="mdi mdi-plus"></i> Add Medical Record for this Visit
                            </a>
                        @endcan
                    </div>
                </div>
            @endcanany
        @endif

    </div>

@endsection
