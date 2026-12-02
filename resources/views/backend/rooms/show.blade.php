@extends('backend.layouts.app')

@section('title', 'Room Details')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ================= Header ================= --}}
        <div class="card mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">Room {{ $room->room_number }}</h3>
                    <p class="mb-0">
                        <span class="badge badge-primary">{{ $room->type?->name }}</span>
                        <span class="badge badge-{{ $room->status === 'Active' ? 'success' : 'secondary' }}">
                            {{ $room->status }}
                        </span>
                        <span class="text-muted ml-2">
                            &#8377;{{ number_format((float) $room->type?->daily_charge, 2) }} per bed per day
                            @if ($room->floor)
                                &bull; Floor: {{ $room->floor }}
                            @endif
                            @if ($room->department)
                                &bull; {{ $room->department->name }}
                            @endif
                        </span>
                    </p>
                    @if ($room->notes)
                        <p class="mb-0 mt-2 text-muted">{{ $room->notes }}</p>
                    @endif
                </div>

                <div class="mt-3 mt-md-0">
                    @can('rooms.update')
                        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-outline-primary btn-sm mr-2">
                            <i class="mdi mdi-pencil"></i> Edit
                        </a>
                    @endcan
                    <a href="{{ route('rooms.index') }}" class="btn btn-light btn-sm">Back to List</a>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- ================= Beds ================= --}}
            <div class="@can('beds.manage') col-lg-8 @else col-lg-12 @endcan grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Beds ({{ $room->beds->count() }})</h4>

                        @if ($room->status === 'Inactive')
                            <div class="alert alert-warning py-2">
                                This room is Inactive, so its beds should not be used for new admissions.
                            </div>
                        @endif

                        <div class="row">
                            @forelse ($room->beds as $bed)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0">Bed {{ $bed->bed_number }}</h5>
                                            <span class="badge badge-{{ $bed->status_color }}">{{ $bed->status }}</span>
                                        </div>

                                        @can('beds.manage')
                                            @if ($bed->status === 'Occupied')
                                                <small class="text-muted">
                                                    @if ($bed->currentStay)
                                                        @can('admissions.view')
                                                            <a
                                                                href="{{ route('admissions.show', $bed->currentStay->admission_id) }}">
                                                                {{ $bed->currentStay->admission->patient->full_name }}
                                                                ({{ $bed->currentStay->admission->admission_no }})
                                                            </a>.
                                                        @else
                                                            {{ $bed->currentStay->admission->patient->full_name }}.
                                                        @endcan
                                                    @endif
                                                    The bed goes to Cleaning when the patient is discharged or moved.
                                                </small>
                                            @else
                                                <div class="d-flex align-items-center">
                                                    <form action="{{ route('rooms.beds.status', [$room->id, $bed->id]) }}"
                                                        method="POST" class="form-inline mr-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="status" class="form-control form-control-sm mr-1">
                                                            @foreach (\App\Models\Bed::MANUAL_STATUSES as $status)
                                                                <option value="{{ $status }}"
                                                                    {{ $bed->status === $status ? 'selected' : '' }}>
                                                                    {{ $status }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button type="submit"
                                                            class="btn btn-outline-primary btn-sm">Set</button>
                                                    </form>

                                                    <form action="{{ route('rooms.beds.destroy', [$room->id, $bed->id]) }}"
                                                        method="POST" onsubmit="return confirm('Remove this bed?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="mdi mdi-delete"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @endcan
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center text-muted">No beds in this room yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= Add bed ================= --}}
            @can('beds.manage')
                <div class="col-lg-4 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add Bed</h4>

                            <form action="{{ route('rooms.beds.store', $room->id) }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="bed_number">Bed Number <span class="text-danger">*</span></label>
                                    <input type="text" name="bed_number" id="bed_number" class="form-control"
                                        placeholder="e.g. 5 or A" value="{{ old('bed_number') }}" required>
                                    <small class="text-muted">Must be unique inside this room.</small>
                                </div>

                                <button type="submit" class="btn btn-success">Add Bed</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    </div>

@endsection
