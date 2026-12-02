@extends('backend.layouts.app')

@section('title', 'Edit Patient')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Edit Patient</h4>

                            <a href="{{ route('patients.index') }}" class="btn btn-light btn-sm">
                                Back to List
                            </a>
                        </div>

                        {{-- MRN is read-only and can never be changed --}}
                        <div class="alert alert-info">
                            <i class="mdi mdi-card-account-details-outline"></i>
                            Medical Record Number (MRN): <strong>{{ $patient->mrn }}</strong>
                        </div>

                        <form action="{{ route('patients.update', $patient->id) }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            @include('backend.patients.form', ['patient' => $patient])

                            {{-- Buttons --}}
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">
                                    Update Patient
                                </button>

                                <a href="{{ route('patients.index') }}" class="btn btn-light">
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
