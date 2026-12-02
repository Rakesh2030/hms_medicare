@extends('backend.layouts.app')

@section('title', 'Edit Room')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Edit Room {{ $room->room_number }}</h4>
                            <a href="{{ route('rooms.show', $room->id) }}" class="btn btn-light btn-sm">Back to Room</a>
                        </div>

                        <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            @include('backend.rooms._form', ['room' => $room])

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Update Room</button>
                                <a href="{{ route('rooms.show', $room->id) }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
