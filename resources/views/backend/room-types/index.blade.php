@extends('backend.layouts.app')
@section('title', 'Room Types')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">

            {{-- Add Room Type --}}
            <div class="col-md-4 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Room Type</h4>

                        <form action="{{ route('room-types.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="name">Type Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control"
                                    placeholder="e.g. General Ward, ICU" value="{{ old('name') }}" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="daily_charge">Charge per Bed per Day (&#8377;) <span
                                        class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" name="daily_charge" id="daily_charge"
                                    class="form-control" value="{{ old('daily_charge') }}" required>
                                @error('daily_charge')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    @foreach (['Active', 'Inactive'] as $status)
                                        <option value="{{ $status }}"
                                            {{ old('status', 'Active') == $status ? 'selected' : '' }}>{{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success">Save Room Type</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- List --}}
            <div class="col-md-8 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Room Type List</h4>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Type</th>
                                        <th>Charge / Day</th>
                                        <th>Rooms</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($roomTypes as $roomType)
                                        <tr>
                                            <td>{{ $roomTypes->firstItem() + $loop->index }}</td>
                                            <td>
                                                <strong>{{ $roomType->name }}</strong>
                                                @if ($roomType->description)
                                                    <br><small
                                                        class="text-muted">{{ \Illuminate\Support\Str::limit($roomType->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>&#8377;{{ number_format((float) $roomType->daily_charge, 2) }}</td>
                                            <td>{{ $roomType->rooms_count }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $roomType->status === 'Active' ? 'success' : 'secondary' }}">
                                                    {{ $roomType->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('room-types.edit', $roomType->id) }}"
                                                        class="btn btn-outline-primary btn-sm mr-2">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>

                                                    <form action="{{ route('room-types.destroy', $roomType->id) }}"
                                                        method="POST" onsubmit="return confirm('Delete this room type?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="mdi mdi-delete"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No room types found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">{{ $roomTypes->links() }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
