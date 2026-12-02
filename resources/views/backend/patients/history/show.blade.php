@extends('backend.layouts.app')

@section('title', 'Patient Profile')

@section('content')

    <div class="content-wrapper">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ================= Profile Header ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center">

                    <div class="d-flex align-items-center">
                        @if ($patient->photo)
                            <img src="{{ asset('storage/' . $patient->photo) }}" alt="{{ $patient->full_name }}"
                                style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                                style="width: 90px; height: 90px; border-radius: 50%; font-size: 32px;">
                                <i class="mdi mdi-account"></i>
                            </div>
                        @endif

                        <div class="ml-4">
                            <h3 class="mb-1">{{ $patient->full_name }}</h3>

                            <p class="mb-1 text-muted">
                                {{ $patient->gender }} &bull; {{ $patient->age }} yrs
                                @if ($patient->blood_group)
                                    &bull; Blood Group: <strong>{{ $patient->blood_group }}</strong>
                                @endif
                            </p>

                            <p class="mb-0">
                                <span class="badge badge-primary">MRN: {{ $patient->mrn }}</span>

                                @if ($patient->status === 'Active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 mt-md-0">
                        @if ($patient->currentAdmission)
                            @can('admissions.view')
                                <a href="{{ route('admissions.show', $patient->currentAdmission->id) }}"
                                    class="btn btn-danger btn-sm mr-2">
                                    <i class="mdi mdi-hospital-building"></i> Admitted
                                    ({{ $patient->currentAdmission->admission_no }})
                                </a>
                            @endcan
                        @else
                            @can('admissions.create')
                                <a href="{{ route('admissions.create', ['patient_id' => $patient->id]) }}"
                                    class="btn btn-outline-danger btn-sm mr-2">
                                    <i class="mdi mdi-hospital-building"></i> Admit Patient
                                </a>
                            @endcan
                        @endif

                        @can('invoices.create')
                            <a href="{{ route('invoices.create', ['patient_id' => $patient->id]) }}"
                                class="btn btn-outline-success btn-sm mr-2">
                                <i class="mdi mdi-receipt"></i> New Invoice
                            </a>
                        @endcan

                        @can('patient-appointments.create')
                            <a href="{{ route('patient-appointments.create', ['patient_id' => $patient->id]) }}"
                                class="btn btn-outline-success btn-sm mr-2">
                                <i class="mdi mdi-calendar-plus"></i> Book Appointment
                            </a>
                        @endcan

                        <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-outline-primary btn-sm mr-2">
                            <i class="mdi mdi-pencil"></i> Edit
                        </a>

                        <a href="{{ route('patients.index') }}" class="btn btn-light btn-sm">
                            Back to List
                        </a>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================= Allergy / Condition Alert ================= --}}
        @if ($patient->allergies)
            <div class="alert alert-danger">
                <i class="mdi mdi-alert-circle-outline"></i>
                <strong>Allergies:</strong> {{ $patient->allergies }}
            </div>
        @endif

        <div class="row">

            {{-- ================= Personal & Contact ================= --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Personal & Contact Details</h5>

                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Date of Birth</th>
                                    <td>{{ $patient->date_of_birth->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $patient->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $patient->email ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $patient->address ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>City / State</th>
                                    <td>
                                        {{ collect([$patient->city, $patient->state])->filter()->implode(', ') ?:'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Pincode</th>
                                    <td>{{ $patient->pincode ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ================= Emergency Contact ================= --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Emergency Contact</h5>

                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Name</th>
                                    <td>{{ $patient->emergency_contact_name ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $patient->emergency_contact_phone ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Relation</th>
                                    <td>{{ $patient->emergency_contact_relation ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            {{-- ================= Basic Medical Info ================= --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Basic Medical Info</h5>

                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Blood Group</th>
                                    <td>{{ $patient->blood_group ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Allergies</th>
                                    <td>{{ $patient->allergies ?: 'None recorded' }}</td>
                                </tr>
                                <tr>
                                    <th>Chronic Conditions</th>
                                    <td>{{ $patient->chronic_conditions ?: 'None recorded' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ================= Registration Info ================= --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Registration Info</h5>

                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">MRN</th>
                                    <td><strong>{{ $patient->mrn }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Registered On</th>
                                    <td>{{ $patient->created_at->format('d-m-Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Registered By</th>
                                    <td>{{ $patient->creator?->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $patient->updated_at->format('d-m-Y h:i A') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= Patient History (authorized users only) ================= --}}
        @can('viewAny', App\Models\MedicalRecord::class)
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1">Patient History</h5>
                        <p class="mb-0 text-muted">
                            {{ $patient->medicalRecords()->count() }} medical record(s) on file.
                        </p>
                    </div>

                    <a href="{{ route('patients.history.index', $patient) }}" class="btn btn-outline-primary btn-sm">
                        <i class="mdi mdi-history"></i> View History
                    </a>
                </div>
            </div>
        @endcan

    </div>

@endsection
