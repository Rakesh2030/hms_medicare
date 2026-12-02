@extends('backend.layouts.app')

@section('title', 'Register Patient')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Register Patient</h4>

                            <a href="{{ route('patients.index') }}" class="btn btn-light btn-sm">
                                Back to List
                            </a>
                        </div>

                        <div class="alert alert-info">
                            <i class="mdi mdi-information-outline"></i>
                            The Medical Record Number (MRN) is generated automatically when you save.
                        </div>

                        <form action="{{ route('patients.store') }}" method="POST" enctype="multipart/form-data">

                            @csrf

                            @include('backend.patients.form', ['patient' => null])

                            {{-- Buttons --}}
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">
                                    Register Patient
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
