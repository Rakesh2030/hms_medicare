@extends('backend.layouts.app')
@section('title', 'Patient Appointments')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Patient Appointments</h4>

                    @can('patient-appointments.create')
                        <a href="{{ route('patient-appointments.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> Book Appointment
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($restrictedDoctorId !== null)
                    <div class="alert alert-info py-2">
                        <i class="mdi mdi-information-outline"></i> Showing your own appointments only.
                    </div>
                @endif

                {{-- Filters --}}
                <form action="{{ route('patient-appointments.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2"
                        placeholder="Appt no, MRN, name or phone" value="{{ request('search') }}" style="min-width: 230px;">

                    <input type="date" name="date" class="form-control mr-2 mb-2" value="{{ request('date') }}">

                    @if ($restrictedDoctorId === null)
                        <select name="doctor_id" class="form-control mr-2 mb-2">
                            <option value="">All Doctors</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}"
                                    {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->display_name }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">All Status</option>
                        @foreach (\App\Models\PatientAppointment::STATUSES as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>

                    <a href="{{ route('patient-appointments.index', ['date' => now()->toDateString()]) }}"
                        class="btn btn-outline-info btn-sm mr-2 mb-2">Today</a>

                    @if (request()->hasAny(['search', 'date', 'doctor_id', 'status']))
                        <a href="{{ route('patient-appointments.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
                    @endif
                </form>

                {{-- Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Appt No.</th>
                                    <th>Date & Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($appointments as $appointment)
                                    <tr>
                                        <td>{{ $appointments->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $appointment->appointment_no }}</strong></td>
                                        <td>
                                            {{ $appointment->appointment_date->format('d-m-Y') }}<br>
                                            <small class="text-muted">
                                                {{ $appointment->start_label }} &ndash; {{ $appointment->end_label }}
                                            </small>
                                        </td>
                                        <td>
                                            {{ $appointment->patient?->full_name }}<br>
                                            <small class="text-muted">{{ $appointment->patient?->mrn }}</small>
                                        </td>
                                        <td>
                                            {{ $appointment->doctor?->display_name }}<br>
                                            <small
                                                class="text-muted">{{ $appointment->doctor?->department?->name }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $appointment->status_color }}">
                                                {{ $appointment->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('patient-appointments.show', $appointment->id) }}"
                                                    class="btn btn-outline-info btn-sm mr-2">
                                                    <i class="mdi mdi-eye"></i> View
                                                </a>

                                                @can('update', $appointment)
                                                    @if ($appointment->isReschedulable())
                                                        <a href="{{ route('patient-appointments.edit', $appointment->id) }}"
                                                            class="btn btn-outline-primary btn-sm">
                                                            <i class="mdi mdi-calendar-edit"></i> Reschedule
                                                        </a>
                                                    @endif
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            No appointments found.
                                            @can('patient-appointments.create')
                                                <a href="{{ route('patient-appointments.create') }}">Book Appointment</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $appointments->links() }}</div>

            </div>
        </div>
    </div>

@endsection
