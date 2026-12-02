@extends('backend.layouts.app')

@section('title', 'Doctor Profile')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- ================= Header ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center">

                    <div class="d-flex align-items-center">
                        @if ($doctor->photo)
                            <img src="{{ asset('storage/' . $doctor->photo) }}" alt="{{ $doctor->full_name }}"
                                style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                                style="width: 90px; height: 90px; border-radius: 50%; font-size: 32px;">
                                <i class="mdi mdi-doctor"></i>
                            </div>
                        @endif

                        <div class="ml-4">
                            <h3 class="mb-1">{{ $doctor->display_name }}</h3>
                            <p class="mb-1 text-muted">
                                {{ $doctor->qualification ?: 'Qualification not added' }}
                                @if ($doctor->experience_years)
                                    &bull; {{ $doctor->experience_years }} yrs experience
                                @endif
                            </p>
                            <p class="mb-0">
                                <span class="badge badge-primary">{{ $doctor->doctor_code }}</span>
                                <span class="badge badge-{{ $doctor->status === 'Active' ? 'success' : 'secondary' }}">
                                    {{ $doctor->status }}
                                </span>
                                @if ($onLeaveToday)
                                    <span class="badge badge-warning">On leave today</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 mt-md-0">
                        @can('doctor-schedules.manage')
                            <a href="{{ route('doctors.schedule.index', $doctor->id) }}"
                                class="btn btn-outline-secondary btn-sm mr-2">
                                <i class="mdi mdi-calendar-clock"></i> Manage Schedule
                            </a>
                        @endcan

                        @can('doctors.update')
                            <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-outline-primary btn-sm mr-2">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                        @endcan

                        <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm">Back to List</a>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================= Appointments (doctor-wise) ================= --}}
        @can('patient-appointments.view')
            <div class="card mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-2">Appointments</h5>
                        <span class="badge badge-info mr-2">Today: {{ $appointmentStats['today'] }}</span>
                        <span class="badge badge-primary">Upcoming: {{ $appointmentStats['upcoming'] }}</span>
                    </div>

                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('patient-appointments.index', ['doctor_id' => $doctor->id, 'date' => now()->toDateString()]) }}"
                            class="btn btn-outline-info btn-sm mr-2">
                            <i class="mdi mdi-calendar-today"></i> Today's Appointments
                        </a>
                        <a href="{{ route('patient-appointments.index', ['doctor_id' => $doctor->id]) }}"
                            class="btn btn-outline-primary btn-sm">
                            <i class="mdi mdi-calendar-multiple"></i> All Appointments
                        </a>
                    </div>
                </div>
            </div>
        @endcan

        <div class="row">

            {{-- Professional --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Professional Details</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Department</th>
                                    <td>{{ $doctor->department?->name ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Specializations</th>
                                    <td>
                                        @forelse ($doctor->specializations as $specialization)
                                            <span class="badge badge-info">{{ $specialization->name }}</span>
                                        @empty
                                            N/A
                                        @endforelse
                                    </td>
                                </tr>
                                <tr>
                                    <th>Registration No.</th>
                                    <td>{{ $doctor->medical_registration_number ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Consultation Fee</th>
                                    <td>&#8377;{{ number_format((float) $doctor->consultation_fee, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Joining Date</th>
                                    <td>{{ $doctor->joining_date?->format('d-m-Y') ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Personal & contact --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Personal & Contact</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Gender</th>
                                    <td>{{ $doctor->gender }}</td>
                                </tr>
                                <tr>
                                    <th>Date of Birth</th>
                                    <td>{{ $doctor->date_of_birth?->format('d-m-Y') ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $doctor->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $doctor->email ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Login Account</th>
                                    <td>{{ $doctor->user ? $doctor->user->email : 'No login account' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        @if ($doctor->bio)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">About</h5>
                    <p class="mb-0">{!! nl2br(e($doctor->bio)) !!}</p>
                </div>
            </div>
        @endif

        {{-- ================= Weekly Schedule (read-only summary) ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Weekly Availability</h5>

                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Day</th>
                                <th>Timings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (\App\Models\DoctorSchedule::DAYS as $day)
                                <tr>
                                    <td><strong>{{ $day }}</strong></td>
                                    <td>
                                        @forelse ($schedules->get($day, collect()) as $schedule)
                                            <span class="badge badge-success mr-1">
                                                {{ $schedule->start_label }} &ndash; {{ $schedule->end_label }}
                                                ({{ $schedule->slot_duration }} min slots)
                                            </span>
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

        {{-- ================= Upcoming leaves ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Upcoming Leaves</h5>

                @forelse ($upcomingLeaves as $leave)
                    <p class="mb-1">
                        <i class="mdi mdi-calendar-remove text-warning"></i>
                        {{ $leave->date_from->format('d-m-Y') }}
                        @if (!$leave->date_from->equalTo($leave->date_to))
                            &ndash; {{ $leave->date_to->format('d-m-Y') }}
                        @endif
                        @if ($leave->reason)
                            <span class="text-muted">({{ $leave->reason }})</span>
                        @endif
                    </p>
                @empty
                    <p class="text-muted mb-0">No upcoming leaves.</p>
                @endforelse
            </div>
        </div>

    </div>

@endsection
