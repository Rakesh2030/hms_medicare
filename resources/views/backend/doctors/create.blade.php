@extends('backend.layouts.app')

@section('title', 'Add Doctor')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Add Doctor</h4>
                            <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        @if ($departments->isEmpty() || $specializations->isEmpty())
                            <div class="alert alert-warning">
                                <i class="mdi mdi-alert-outline"></i>
                                Create at least one active
                                <a href="{{ route('departments.index') }}">department</a> and
                                <a href="{{ route('specializations.index') }}">specialization</a> first.
                            </div>
                        @endif

                        <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            @include('backend.doctors._form', ['doctor' => null])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Doctor</button>
                                <a href="{{ route('doctors.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
