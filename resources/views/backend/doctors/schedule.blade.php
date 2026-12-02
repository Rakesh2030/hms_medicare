@extends('backend.layouts.app')

@section('title', 'Doctor Schedule')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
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

        {{-- Header --}}
        <div class="card mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">{{ $doctor->display_name }}</h4>
                    <p class="mb-0 text-muted">
                        <span class="badge badge-primary">{{ $doctor->doctor_code }}</span>
                        {{ $doctor->department?->name }}
                    </p>
                </div>

                <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-light btn-sm mt-3 mt-md-0">
                    Back to Profile
                </a>
            </div>
        </div>

        <div class="row">

            {{-- ================= Weekly schedule ================= --}}
            <div class="col-lg-7 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Weekly Schedule</h4>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 18%;">Day</th>
                                        <th>Timings</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach (\App\Models\DoctorSchedule::DAYS as $day)
                                        <tr>
                                            <td><strong>{{ $day }}</strong></td>
                                            <td>
                                                @forelse ($schedules->get($day, collect()) as $schedule)
                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                        <span>
                                                            <span class="badge badge-success">
                                                                {{ $schedule->start_label }} &ndash;
                                                                {{ $schedule->end_label }}
                                                            </span>
                                                            <small class="text-muted ml-1">
                                                                {{ $schedule->slot_duration }} min &bull;
                                                                {{ $schedule->slot_count }} slots
                                                                @if ($schedule->max_patients)
                                                                    &bull; max {{ $schedule->max_patients }}
                                                                @endif
                                                            </small>
                                                        </span>

                                                        <form
                                                            action="{{ route('doctors.schedule.destroy', [$doctor->id, $schedule->id]) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Remove this time slot?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-outline-danger btn-sm py-0">
                                                                <i class="mdi mdi-delete"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @empty
                                                    <span class="text-muted">Not available</span>
                                                @endforelse
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= Add schedule ================= --}}
            <div class="col-lg-5 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Time Slot</h4>

                        <form action="{{ route('doctors.schedule.store', $doctor->id) }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="day_of_week">Day <span class="text-danger">*</span></label>
                                <select name="day_of_week" id="day_of_week" class="form-control" required>
                                    <option value="">Select day</option>
                                    @foreach (\App\Models\DoctorSchedule::DAYS as $day)
                                        <option value="{{ $day }}"
                                            {{ old('day_of_week') == $day ? 'selected' : '' }}>
                                            {{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6 form-group">
                                    <label for="start_time">Start Time <span class="text-danger">*</span></label>
                                    <input type="time" name="start_time" id="start_time" class="form-control"
                                        value="{{ old('start_time') }}" required>
                                </div>

                                <div class="col-6 form-group">
                                    <label for="end_time">End Time <span class="text-danger">*</span></label>
                                    <input type="time" name="end_time" id="end_time" class="form-control"
                                        value="{{ old('end_time') }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 form-group">
                                    <label for="slot_duration">Slot Duration</label>
                                    <select name="slot_duration" id="slot_duration" class="form-control" required>
                                        @foreach ([10, 15, 20, 30, 45, 60] as $minutes)
                                            <option value="{{ $minutes }}"
                                                {{ old('slot_duration', 15) == $minutes ? 'selected' : '' }}>
                                                {{ $minutes }} min</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6 form-group">
                                    <label for="max_patients">Max Patients</label>
                                    <input type="number" name="max_patients" id="max_patients" class="form-control"
                                        min="1" placeholder="Optional" value="{{ old('max_patients') }}">
                                </div>
                            </div>

                            <small class="text-muted d-block mb-3">
                                You can add more than one window per day (e.g. morning and evening).
                            </small>

                            <button type="submit" class="btn btn-success">Add Time Slot</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= Leaves ================= --}}
        <div class="row">

            <div class="col-lg-7 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Leaves / Unavailable Dates</h4>

                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Reason</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($leaves as $leave)
                                        <tr>
                                            <td>{{ $leave->date_from->format('d-m-Y') }}</td>
                                            <td>{{ $leave->date_to->format('d-m-Y') }}</td>
                                            <td>{{ $leave->reason ?: '-' }}</td>
                                            <td>
                                                <form
                                                    action="{{ route('doctors.schedule.leaves.destroy', [$doctor->id, $leave->id]) }}"
                                                    method="POST" onsubmit="return confirm('Remove this leave?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="mdi mdi-delete"></i> Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No leaves added.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Leave</h4>

                        <form action="{{ route('doctors.schedule.leaves.store', $doctor->id) }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-6 form-group">
                                    <label for="date_from">From <span class="text-danger">*</span></label>
                                    <input type="date" name="date_from" id="date_from" class="form-control"
                                        value="{{ old('date_from') }}" required>
                                </div>

                                <div class="col-6 form-group">
                                    <label for="date_to">To <span class="text-danger">*</span></label>
                                    <input type="date" name="date_to" id="date_to" class="form-control"
                                        value="{{ old('date_to') }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="reason">Reason</label>
                                <input type="text" name="reason" id="reason" class="form-control"
                                    placeholder="e.g. Conference, Vacation" value="{{ old('reason') }}">
                            </div>

                            <button type="submit" class="btn btn-success">Add Leave</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
