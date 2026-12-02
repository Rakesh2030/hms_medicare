@extends('backend.layouts.app')

@section('title', 'Add Room')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Add Room</h4>
                            <a href="{{ route('rooms.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        @if ($roomTypes->isEmpty())
                            <div class="alert alert-warning">
                                <i class="mdi mdi-alert-outline"></i>
                                Create at least one active <a href="{{ route('room-types.index') }}">room type</a> first.
                            </div>
                        @endif

                        <form action="{{ route('rooms.store') }}" method="POST">
                            @csrf

                            @include('backend.rooms._form', ['room' => null])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Room</button>
                                <a href="{{ route('rooms.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
