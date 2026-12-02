@extends('backend.layouts.app')

@section('title', 'Staff Profile')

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

        {{-- ================= Header ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center">

                    <div class="d-flex align-items-center">
                        @if ($staff->photo)
                            <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->full_name }}"
                                style="width: 90px; height: 90px; object-fit: cover; border-radius: 50%;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light text-muted"
                                style="width: 90px; height: 90px; border-radius: 50%; font-size: 32px;">
                                <i class="mdi mdi-account"></i>
                            </div>
                        @endif

                        <div class="ml-4">
                            <h3 class="mb-1">{{ $staff->full_name }}</h3>
                            <p class="mb-1 text-muted">{{ $staff->designation ?: 'Designation not added' }}</p>
                            <p class="mb-0">
                                <span class="badge badge-primary">{{ $staff->employee_code }}</span>
                                <span class="badge badge-{{ $staff->role_color }}">{{ $staff->staff_role }}</span>
                                <span class="badge badge-{{ $staff->status === 'Active' ? 'success' : 'secondary' }}">
                                    {{ $staff->status }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 mt-md-0">
                        @can('staff.update')
                            <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-outline-primary btn-sm mr-2">
                                <i class="mdi mdi-pencil"></i> Edit
                            </a>
                        @endcan
                        <a href="{{ route('staff.index') }}" class="btn btn-light btn-sm">Back to List</a>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">

            {{-- Job details --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Job Details</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Role</th>
                                    <td>{{ $staff->staff_role }}</td>
                                </tr>
                                <tr>
                                    <th>Department</th>
                                    <td>{{ $staff->department?->name ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Shift</th>
                                    <td>{{ $staff->shift }}</td>
                                </tr>
                                <tr>
                                    <th>Qualification</th>
                                    <td>{{ $staff->qualification ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Joining Date</th>
                                    <td>{{ $staff->joining_date?->format('d-m-Y') ?: 'N/A' }}</td>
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
                                    <td>{{ $staff->gender }}</td>
                                </tr>
                                <tr>
                                    <th>Date of Birth</th>
                                    <td>{{ $staff->date_of_birth?->format('d-m-Y') ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $staff->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $staff->email ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td>{{ $staff->address ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            {{-- Emergency contact --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Emergency Contact</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 40%;">Name</th>
                                    <td>{{ $staff->emergency_contact_name ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td>{{ $staff->emergency_contact_phone ?: 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Login account --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Login Account</h5>

                        @if ($staff->user)
                            <table class="table table-borderless mb-3">
                                <tbody>
                                    <tr>
                                        <th style="width: 40%;">Login Email</th>
                                        <td>{{ $staff->user->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Roles</th>
                                        <td>
                                            @forelse ($staff->user->roles as $role)
                                                <span class="badge badge-info">{{ $role->name }}</span>
                                            @empty
                                                <span class="text-warning">No role (no panel access)</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            @can('staff.reset-password')
                                <h6>Reset Password</h6>
                                <form action="{{ route('staff.password', $staff->id) }}" method="POST"
                                    onsubmit="return confirm('Set a new password for this login?');">
                                    @csrf
                                    @method('PATCH')

                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control"
                                            placeholder="New password (min 8 characters)" autocomplete="new-password" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Confirm new password" autocomplete="new-password" required>
                                    </div>

                                    <button type="submit" class="btn btn-outline-primary btn-sm">Update Password</button>
                                </form>
                            @endcan
                        @else
                            <p class="text-muted mb-2">This staff member has no login account.</p>
                            @can('staff.update')
                                <a href="{{ route('staff.edit', $staff->id) }}" class="btn btn-outline-primary btn-sm">
                                    Create Login
                                </a>
                            @endcan
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
