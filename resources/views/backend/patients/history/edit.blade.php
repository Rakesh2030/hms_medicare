@extends('backend.layouts.app')

@section('title', 'Edit Medical Record')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">
                                Edit Medical Record
                                <small class="text-muted">&mdash; {{ $patient->full_name }} ({{ $patient->mrn }})</small>
                            </h4>

                            <a href="{{ route('patients.history.index', $patient) }}" class="btn btn-light btn-sm">
                                Back to History
                            </a>
                        </div>

                        <form action="{{ route('patients.history.update', [$patient, $record]) }}" method="POST">

                            @csrf
                            @method('PUT')

                            @include('backend.patients.history._form', ['record' => $record])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Update Record</button>
                                <a href="{{ route('patients.history.index', $patient) }}" class="btn btn-light">
                                    Cancel
                                </a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection