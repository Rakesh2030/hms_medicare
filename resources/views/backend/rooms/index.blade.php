@extends('backend.layouts.app')
@section('title', 'Rooms & Beds')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Rooms & Beds</h4>

                    @can('rooms.create')
                        <a href="{{ route('rooms.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> Add Room
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Bed summary --}}
                <div class="row mb-4">
                    @foreach (['Available' => 'success', 'Occupied' => 'danger', 'Cleaning' => 'warning', 'Maintenance' => 'secondary'] as $status => $color)
                        <div class="col-6 col-md-3 mb-2">
                            <div class="border rounded p-3 text-center">
                                <h3 class="mb-0 text-{{ $color }}">{{ $bedStats[$status] ?? 0 }}</h3>
                                <small class="text-muted">{{ $status }} beds</small>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Filters --}}
                <form action="{{ route('rooms.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2" placeholder="Room number"
                        value="{{ request('search') }}">

                    <select name="room_type_id" class="form-control mr-2 mb-2">
                        <option value="">All Types</option>
                        @foreach ($roomTypes as $roomType)
                            <option value="{{ $roomType->id }}"
                                {{ request('room_type_id') == $roomType->id ? 'selected' : '' }}>
                                {{ $roomType->name }}</option>
                        @endforeach
                    </select>

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">All Status</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>

                    @if (request()->hasAny(['search', 'room_type_id', 'status']))
                        <a href="{{ route('rooms.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
                    @endif
                </form>

                {{-- Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Room</th>
                                    <th>Type</th>
                                    <th>Floor</th>
                                    <th>Department</th>
                                    <th>Beds</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($rooms as $room)
                                    <tr>
                                        <td>{{ $rooms->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $room->room_number }}</strong></td>
                                        <td>
                                            {{ $room->type?->name }}<br>
                                            <small
                                                class="text-muted">&#8377;{{ number_format((float) $room->type?->daily_charge, 0) }}/day</small>
                                        </td>
                                        <td>{{ $room->floor ?: '-' }}</td>
                                        <td>{{ $room->department?->name ?? '-' }}</td>
                                        <td>
                                            @forelse ($room->beds as $bed)
                                                <span class="badge badge-{{ $bed->status_color }}"
                                                    title="{{ $bed->status }}">{{ $bed->bed_number }}</span>
                                            @empty
                                                <span class="text-muted">No beds</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $room->status === 'Active' ? 'success' : 'secondary' }}">
                                                {{ $room->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('rooms.show', $room->id) }}"
                                                    class="btn btn-outline-info btn-sm mr-2">
                                                    <i class="mdi mdi-eye"></i> View
                                                </a>

                                                @can('rooms.update')
                                                    <a href="{{ route('rooms.edit', $room->id) }}"
                                                        class="btn btn-outline-primary btn-sm mr-2">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>
                                                @endcan

                                                @can('rooms.delete')
                                                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST"
                                                        onsubmit="return confirm('Delete this room?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="mdi mdi-delete"></i> Delete
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No rooms found.
                                            @can('rooms.create')
                                                <a href="{{ route('rooms.create') }}">Add Room</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $rooms->links() }}</div>

            </div>
        </div>
    </div>

@endsection
