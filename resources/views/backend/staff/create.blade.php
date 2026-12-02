@extends('backend.layouts.app')

@section('title', 'Add Staff')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Add Staff</h4>
                            <a href="{{ route('staff.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        <div class="alert alert-info">
                            <i class="mdi mdi-information-outline"></i>
                            The employee code (EMP-00001) is generated automatically when you save.
                        </div>

                        <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            @include('backend.staff._form', ['staff' => null])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Staff</button>
                                <a href="{{ route('staff.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
