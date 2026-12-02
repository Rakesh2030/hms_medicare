@extends('backend.layouts.app')

@section('title', 'Edit Room Type')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Edit Room Type</h4>
                            <a href="{{ route('room-types.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        <form action="{{ route('room-types.update', $roomType->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="name">Type Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        value="{{ old('name', $roomType->name) }}" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="daily_charge">Charge / Bed / Day (&#8377;) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" name="daily_charge"
                                        id="daily_charge" class="form-control"
                                        value="{{ old('daily_charge', $roomType->daily_charge) }}" required>
                                    @error('daily_charge')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach (['Active', 'Inactive'] as $status)
                                            <option value="{{ $status }}"
                                                {{ old('status', $roomType->status) == $status ? 'selected' : '' }}>
                                                {{ $status }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $roomType->description) }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success mr-2">Update Room Type</button>
                            <a href="{{ route('room-types.index') }}" class="btn btn-light">Cancel</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
