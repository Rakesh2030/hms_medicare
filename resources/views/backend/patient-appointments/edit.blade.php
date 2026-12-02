@extends('backend.layouts.app')

@section('title', 'Reschedule Appointment')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">
                                Reschedule Appointment
                                <small class="text-muted">&mdash; {{ $appointment->appointment_no }}</small>
                            </h4>
                            <a href="{{ route('patient-appointments.show', $appointment->id) }}"
                                class="btn btn-light btn-sm">Back</a>
                        </div>

                        <form action="{{ route('patient-appointments.update', $appointment->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            @include('backend.patient-appointments.form', ['appointment' => $appointment])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Changes</button>
                                <a href="{{ route('patient-appointments.show', $appointment->id) }}"
                                    class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
