@extends('backend.layouts.app')

@section('title', 'Book Appointment')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Book Appointment</h4>
                            <a href="{{ route('patient-appointments.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        @if ($doctors->isEmpty())
                            <div class="alert alert-warning">
                                <i class="mdi mdi-alert-outline"></i>
                                No active doctors found. <a href="{{ route('doctors.index') }}">Add a doctor</a> and set
                                their weekly schedule first.
                            </div>
                        @endif

                        <form action="{{ route('patient-appointments.store') }}" method="POST">
                            @csrf

                            @include('backend.patient-appointments.form', ['appointment' => null])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Book Appointment</button>
                                <a href="{{ route('patient-appointments.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
