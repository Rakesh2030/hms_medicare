@extends('backend.layouts.app')
@section('title', 'Doctor List')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Doctor List</h4>

                    @can('doctors.create')
                        <a href="{{ route('doctors.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> Add Doctor
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Filters --}}
                <form action="{{ route('doctors.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2"
                        placeholder="Search by code, name or phone" value="{{ request('search') }}"
                        style="min-width: 240px;">

                    <select name="department_id" class="form-control mr-2 mb-2">
                        <option value="">All Departments</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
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

                    @if (request()->hasAny(['search', 'department_id', 'status']))
                        <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
                    @endif
                </form>

                {{-- Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Code</th>
                                    <th>Photo</th>
                                    <th>Doctor</th>
                                    <th>Department</th>
                                    <th>Specializations</th>
                                    <th>Phone</th>
                                    <th>Fee</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($doctors as $doctor)
                                    <tr>
                                        <td>{{ $doctors->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $doctor->doctor_code }}</strong></td>
                                        <td>
                                            @if ($doctor->photo)
                                                <img src="{{ asset('storage/' . $doctor->photo) }}"
                                                    alt="{{ $doctor->full_name }}"
                                                    style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                            @else
                                                <span class="text-muted">No Photo</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $doctor->display_name }}
                                            @if ($doctor->qualification)
                                                <br><small class="text-muted">{{ $doctor->qualification }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $doctor->department?->name }}</td>
                                        <td>
                                            @foreach ($doctor->specializations as $specialization)
                                                <span class="badge badge-info">{{ $specialization->name }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $doctor->phone }}</td>
                                        <td>&#8377;{{ number_format((float) $doctor->consultation_fee, 2) }}</td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $doctor->status === 'Active' ? 'success' : 'secondary' }}">
                                                {{ $doctor->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">

                                                <a href="{{ route('doctors.show', $doctor->id) }}"
                                                    class="btn btn-outline-info btn-sm mr-2">
                                                    <i class="mdi mdi-eye"></i> View
                                                </a>

                                                @can('doctor-schedules.manage')
                                                    <a href="{{ route('doctors.schedule.index', $doctor->id) }}"
                                                        class="btn btn-outline-secondary btn-sm mr-2">
                                                        <i class="mdi mdi-calendar-clock"></i> Schedule
                                                    </a>
                                                @endcan

                                                @can('doctors.update')
                                                    <a href="{{ route('doctors.edit', $doctor->id) }}"
                                                        class="btn btn-outline-primary btn-sm mr-2">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>
                                                @endcan

                                                @can('doctors.delete')
                                                    <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to remove this doctor?');">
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
                                        <td colspan="10" class="text-center">
                                            No doctors found.
                                            @can('doctors.create')
                                                <a href="{{ route('doctors.create') }}">Add Doctor</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $doctors->links() }}</div>

            </div>
        </div>
    </div>

@endsection
