@extends('backend.layouts.app')

@section('title', 'Patient History')

@section('content')

    <div class="content-wrapper">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Patient header --}}
        <div class="card mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">{{ $patient->full_name }}</h4>
                    <p class="mb-0 text-muted">
                        <span class="badge badge-primary">MRN: {{ $patient->mrn }}</span>
                        &bull; {{ $patient->gender }} &bull; {{ $patient->age }} yrs
                        @if ($patient->blood_group)
                            &bull; {{ $patient->blood_group }}
                        @endif
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    @can('create', App\Models\MedicalRecord::class)
                        <a href="{{ route('patients.history.create', $patient) }}" class="btn btn-outline-primary btn-sm mr-2">
                            <i class="mdi mdi-plus"></i> Add Record
                        </a>
                    @endcan

                    <a href="{{ route('patients.show', $patient) }}" class="btn btn-light btn-sm">
                        Back to Profile
                    </a>
                </div>
            </div>
        </div>

        @if ($patient->allergies)
            <div class="alert alert-danger">
                <i class="mdi mdi-alert-circle-outline"></i>
                <strong>Allergies:</strong> {{ $patient->allergies }}
            </div>
        @endif

        <div class="alert alert-warning">
            <i class="mdi mdi-shield-lock-outline"></i>
            This is confidential medical information. Your access to this page is recorded.
        </div>

        {{-- Records --}}
        @forelse ($records as $record)
            <div class="card mb-3">
                <div class="card-body">

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-1">{{ $record->visit_date->format('d-m-Y') }}</h5>
                            <span class="badge badge-info">{{ $record->visit_type }}</span>
                            <small class="text-muted ml-2">
                                Recorded by {{ $record->recorder?->name ?? 'Unknown' }}
                                on {{ $record->created_at->format('d-m-Y h:i A') }}
                            </small>
                        </div>

                        @can('update', $record)
                            <a href="{{ route('patients.history.edit', [$patient, $record]) }}"
                                class="btn btn-outline-primary btn-sm">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                        @endcan
                    </div>

                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 20%;">Doctor</th>
                                <td>{{ $record->doctor?->display_name ?? 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <th style="width: 20%;">Chief Complaint</th>
                                <td>{{ $record->chief_complaint }}</td>
                            </tr>
                            @if ($record->symptoms)
                                <tr>
                                    <th>Symptoms</th>
                                    <td>{{ $record->symptoms }}</td>
                                </tr>
                            @endif
                            <tr>
                                <th>Diagnosis</th>
                                <td><strong>{{ $record->diagnosis }}</strong></td>
                            </tr>
                            @if ($record->treatment)
                                <tr>
                                    <th>Treatment</th>
                                    <td>{{ $record->treatment }}</td>
                                </tr>
                            @endif
                            @if ($record->prescription)
                                <tr>
                                    <th>Prescription</th>
                                    <td>{!! nl2br(e($record->prescription)) !!}</td>
                                </tr>
                            @endif
                            @if ($record->lab_tests)
                                <tr>
                                    <th>Lab Tests</th>
                                    <td>{{ $record->lab_tests }}</td>
                                </tr>
                            @endif
                            @if ($record->blood_pressure || $record->pulse_rate || $record->temperature || $record->weight)
                                <tr>
                                    <th>Vitals</th>
                                    <td>
                                        @if ($record->blood_pressure)
                                            BP: {{ $record->blood_pressure }} &nbsp;
                                        @endif
                                        @if ($record->pulse_rate)
                                            Pulse: {{ $record->pulse_rate }} bpm &nbsp;
                                        @endif
                                        @if ($record->temperature)
                                            Temp: {{ $record->temperature }} &deg;F &nbsp;
                                        @endif
                                        @if ($record->weight)
                                            Weight: {{ $record->weight }} kg
                                        @endif
                                    </td>
                                </tr>
                            @endif
                            @if ($record->follow_up_date)
                                <tr>
                                    <th>Follow-up Date</th>
                                    <td>{{ $record->follow_up_date->format('d-m-Y') }}</td>
                                </tr>
                            @endif
                            @if ($record->notes)
                                <tr>
                                    <th>Notes</th>
                                    <td>{{ $record->notes }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center text-muted">
                    No medical records found for this patient.
                </div>
            </div>
        @endforelse

        <div class="mt-3">
            {{ $records->links() }}
        </div>

    </div>

@endsection
