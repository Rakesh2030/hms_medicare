@extends('backend.layouts.app')

@section('title', 'Edit Doctor')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Edit Doctor</h4>
                            <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-light btn-sm">Back to
                                Profile</a>
                        </div>

                        <div class="alert alert-info">
                            <i class="mdi mdi-card-account-details-outline"></i>
                            Doctor Code: <strong>{{ $doctor->doctor_code }}</strong>
                        </div>

                        <form action="{{ route('doctors.update', $doctor->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            @include('backend.doctors._form', ['doctor' => $doctor])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Update Doctor</button>
                                <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
