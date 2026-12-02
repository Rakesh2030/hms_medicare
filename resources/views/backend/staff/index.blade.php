@extends('backend.layouts.app')
@section('title', 'Staff List')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Staff List</h4>

                    @can('staff.create')
                        <a href="{{ route('staff.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> Add Staff
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Role summary --}}
                <div class="mb-4">
                    @foreach (\App\Models\StaffMember::ROLES as $role)
                        <a href="{{ route('staff.index', ['staff_role' => $role]) }}"
                            class="btn btn-outline-secondary btn-sm mr-2 mb-2">
                            {{ $role }}
                            <span class="badge badge-dark">{{ $roleCounts[$role] ?? 0 }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- Filters --}}
                <form action="{{ route('staff.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2"
                        placeholder="Search by code, name or phone" value="{{ request('search') }}"
                        style="min-width: 240px;">

                    <select name="staff_role" class="form-control mr-2 mb-2">
                        <option value="">All Roles</option>
                        @foreach (\App\Models\StaffMember::ROLES as $role)
                            <option value="{{ $role }}" {{ request('staff_role') == $role ? 'selected' : '' }}>
                                {{ $role }}</option>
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

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">All Status</option>
                        <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>

                    @if (request()->hasAny(['search', 'staff_role', 'department_id', 'status']))
                        <a href="{{ route('staff.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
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
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Shift</th>
                                    <th>Phone</th>
                                    <th>Login</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($staffMembers as $staff)
                                    <tr>
                                        <td>{{ $staffMembers->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $staff->employee_code }}</strong></td>
                                        <td>
                                            @if ($staff->photo)
                                                <img src="{{ asset('storage/' . $staff->photo) }}"
                                                    alt="{{ $staff->full_name }}"
                                                    style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                            @else
                                                <span class="text-muted">No Photo</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $staff->full_name }}
                                            @if ($staff->designation)
                                                <br><small class="text-muted">{{ $staff->designation }}</small>
                                            @endif
                                        </td>
                                        <td><span
                                                class="badge badge-{{ $staff->role_color }}">{{ $staff->staff_role }}</span>
                                        </td>
                                        <td>{{ $staff->department?->name ?? '-' }}</td>
                                        <td>{{ $staff->shift }}</td>
                                        <td>{{ $staff->phone }}</td>
                                        <td>
                                            @if ($staff->user)
                                                <i class="mdi mdi-check-circle text-success"
                                                    title="{{ $staff->user->email }}"></i>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-{{ $staff->status === 'Active' ? 'success' : 'secondary' }}">
                                                {{ $staff->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('staff.show', $staff->id) }}"
                                                    class="btn btn-outline-info btn-sm mr-2">
                                                    <i class="mdi mdi-eye"></i> View
                                                </a>

                                                @can('staff.update')
                                                    <a href="{{ route('staff.edit', $staff->id) }}"
                                                        class="btn btn-outline-primary btn-sm mr-2">
                                                        <i class="mdi mdi-pencil"></i> Edit
                                                    </a>
                                                @endcan

                                                @can('staff.delete')
                                                    <form action="{{ route('staff.destroy', $staff->id) }}" method="POST"
                                                        onsubmit="return confirm('Remove this staff member? Their login will lose its staff role.');">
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
                                        <td colspan="11" class="text-center">
                                            No staff found.
                                            @can('staff.create')
                                                <a href="{{ route('staff.create') }}">Add Staff</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $staffMembers->links() }}</div>

            </div>
        </div>
    </div>

@endsection
