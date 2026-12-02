@extends('backend.layouts.app')

@section('title', 'Admit Patient')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Admit Patient</h4>
                            <a href="{{ route('admissions.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($beds->isEmpty())
                            <div class="alert alert-warning">
                                <i class="mdi mdi-alert-outline"></i>
                                No beds are available right now. Check the
                                <a href="{{ route('rooms.index') }}">Rooms & Beds</a> page (beds in Cleaning can be set to
                                Available).
                            </div>
                        @endif

                        @if ($appointment)
                            <input type="hidden" form="admitForm" name="appointment_id" value="{{ $appointment->id }}">
                            <div class="alert alert-info py-2">
                                <i class="mdi mdi-calendar-check"></i>
                                Linked to appointment <strong>{{ $appointment->appointment_no }}</strong>
                                ({{ $appointment->appointment_date->format('d-m-Y') }})
                            </div>
                        @endif

                        <form id="admitForm" action="{{ route('admissions.store') }}" method="POST">
                            @csrf

                            <h5 class="mb-3">Patient & Doctor</h5>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="patient_id">Patient <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient_id" class="form-control" required>
                                        <option value="">Select patient</option>
                                        @foreach ($patients as $patient)
                                            <option value="{{ $patient->id }}"
                                                {{ old('patient_id', $selectedPatientId) == $patient->id ? 'selected' : '' }}>
                                                {{ $patient->full_name }} &mdash; {{ $patient->mrn }}
                                                ({{ $patient->phone }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">
                                        Already-admitted patients are not listed.
                                        <a href="{{ route('patients.create') }}">Register a new patient</a>
                                    </small>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="doctor_id">Attending Doctor <span class="text-danger">*</span></label>
                                    <select name="doctor_id" id="doctor_id" class="form-control" required>
                                        <option value="">Select doctor</option>
                                        @foreach ($doctors as $doctor)
                                            <option value="{{ $doctor->id }}"
                                                {{ old('doctor_id', $appointment?->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                                {{ $doctor->display_name }} &mdash; {{ $doctor->department?->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <h5 class="mt-4 mb-3">Bed & Time</h5>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="bed_id">Bed <span class="text-danger">*</span></label>
                                    <select name="bed_id" id="bed_id" class="form-control" required>
                                        <option value="">Select an available bed</option>
                                        @foreach ($beds as $roomBeds)
                                            @php $room = $roomBeds->first()->room; @endphp
                                            <optgroup
                                                label="Room {{ $room->room_number }} - {{ $room->type?->name }} (&#8377;{{ number_format((float) $room->type?->daily_charge, 0) }}/day)">
                                                @foreach ($roomBeds as $bed)
                                                    <option value="{{ $bed->id }}"
                                                        {{ old('bed_id') == $bed->id ? 'selected' : '' }}>
                                                        Bed {{ $bed->bed_number }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="admitted_at">Admission Date & Time <span
                                            class="text-danger">*</span></label>
                                    <input type="datetime-local" name="admitted_at" id="admitted_at" class="form-control"
                                        max="{{ now()->format('Y-m-d\TH:i') }}"
                                        value="{{ old('admitted_at', now()->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>

                            <h5 class="mt-4 mb-3">Clinical</h5>

                            <div class="form-group">
                                <label for="admission_reason">Reason for Admission <span
                                        class="text-danger">*</span></label>
                                <textarea name="admission_reason" id="admission_reason" class="form-control" rows="3" required>{{ old('admission_reason', $appointment?->reason) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="diagnosis_on_admission">Provisional Diagnosis</label>
                                <textarea name="diagnosis_on_admission" id="diagnosis_on_admission" class="form-control" rows="2">{{ old('diagnosis_on_admission') }}</textarea>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Admit Patient</button>
                                <a href="{{ route('admissions.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
