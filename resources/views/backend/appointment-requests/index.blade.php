@extends('backend.layouts.app')
@section('title', 'Appointment Requests')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Appointment Requests</h4>
                        <small class="text-muted">Requests sent from the public website appointment page.</small>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($restrictedDoctorId !== null)
                    <div class="alert alert-info py-2">
                        <i class="mdi mdi-information-outline"></i> Showing requests addressed to you only.
                    </div>
                @endif

                {{-- Status summary --}}
                <div class="row mb-4">
                    @foreach (['Pending' => 'warning', 'Confirmed' => 'success', 'Rejected' => 'danger'] as $status => $color)
                        <div class="col-4">
                            <a href="{{ route('appointment-requests.index', ['status' => $status]) }}"
                                class="text-decoration-none">
                                <div class="border rounded p-3 text-center">
                                    <h3 class="mb-0 text-{{ $color }}">{{ $counts[$status] ?? 0 }}</h3>
                                    <small class="text-muted">{{ $status }}</small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Filters --}}
                <form action="{{ route('appointment-requests.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2"
                        placeholder="Reference, name, phone or email" value="{{ request('search') }}"
                        style="min-width: 230px;">

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">All Status</option>
                        @foreach (['Pending', 'Confirmed', 'Rejected'] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}</option>
                        @endforeach
                    </select>

                    <select name="department_id" class="form-control mr-2 mb-2">
                        <option value="">All Departments</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}</option>
                        @endforeach
                    </select>

                    @if ($restrictedDoctorId === null)
                        <select name="doctor_id" class="form-control mr-2 mb-2">
                            <option value="">All Doctors</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}"
                                    {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->display_name }}</option>
                            @endforeach
                        </select>
                    @endif

                    <input type="date" name="date" class="form-control mr-2 mb-2" value="{{ request('date') }}"
                        title="Preferred date">

                    <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>

                    @if (request()->hasAny(['search', 'status', 'department_id', 'doctor_id', 'date']))
                        <a href="{{ route('appointment-requests.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
                    @endif
                </form>

                {{-- Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Reference</th>
                                    <th>Applicant</th>
                                    <th>Department / Doctor</th>
                                    <th>Preferred</th>
                                    <th>Received</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($requests as $item)
                                    <tr>
                                        <td>{{ $requests->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $item->reference_no }}</strong></td>
                                        <td>
                                            {{ $item->name }}<br>
                                            <small class="text-muted">{{ $item->phone }}</small>
                                        </td>
                                        <td>
                                            {{ $item->department?->name }}<br>
                                            <small class="text-muted">
                                                {{ $item->doctor ? $item->doctor->display_name : 'Any doctor' }}
                                            </small>
                                        </td>
                                        <td>
                                            {{ $item->preferred_date->format('d-m-Y') }}<br>
                                            <small
                                                class="text-muted">{{ $item->preferred_time_label ?? 'Any time' }}</small>
                                        </td>
                                        <td>
                                            {{ $item->created_at->format('d-m-Y') }}<br>
                                            <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $item->status_color }}">{{ $item->status }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('appointment-requests.show', $item->id) }}"
                                                class="btn btn-outline-info btn-sm">
                                                <i class="mdi mdi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No appointment requests found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $requests->links() }}</div>

            </div>
        </div>
    </div>

@endsection
