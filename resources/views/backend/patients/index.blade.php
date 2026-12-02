@extends('backend.layouts.app')
@section('title', 'Patient List')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Patient List</h4>

                    <a href="{{ route('patients.create') }}" class="btn btn-outline-primary">
                        <i class="mdi mdi-plus"></i> Register Patient
                    </a>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Message --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Search --}}
                <form action="{{ route('patients.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2"
                        placeholder="Search by MRN, name or phone" value="{{ request('search') }}"
                        style="min-width: 280px;">

                    <button type="submit" class="btn btn-primary btn-sm mr-2">
                        <i class="mdi mdi-magnify"></i> Search
                    </button>

                    @if (request('search'))
                        <a href="{{ route('patients.index') }}" class="btn btn-light btn-sm">Reset</a>
                    @endif
                </form>

                {{-- Patient Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>MRN</th>
                                    <th>Photo</th>
                                    <th>Patient Name</th>
                                    <th>Gender / Age</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($patients as $patient)
                                    <tr>
                                        <td>{{ $patients->firstItem() + $loop->index }}</td>

                                        <td><strong>{{ $patient->mrn }}</strong></td>

                                        <td>
                                            @if ($patient->photo)
                                                <img src="{{ asset('storage/' . $patient->photo) }}"
                                                    alt="{{ $patient->full_name }}"
                                                    style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;">
                                            @else
                                                <span class="text-muted">No Photo</span>
                                            @endif
                                        </td>

                                        <td>{{ $patient->full_name }}</td>

                                        <td>{{ $patient->gender }} / {{ $patient->age }} yrs</td>

                                        <td>{{ $patient->phone }}</td>

                                        <td>
                                            @if ($patient->status === 'Active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">

                                                {{-- View Profile --}}
                                                <a href="{{ route('patients.show', $patient->id) }}"
                                                    class="btn btn-outline-info btn-sm mr-2">
                                                    <i class="mdi mdi-eye"></i> View
                                                </a>

                                                {{-- Edit --}}
                                                <a href="{{ route('patients.edit', $patient->id) }}"
                                                    class="btn btn-outline-primary btn-sm mr-2">
                                                    <i class="mdi mdi-pencil"></i> Edit
                                                </a>

                                                {{-- Delete --}}
                                                <form action="{{ route('patients.destroy', $patient->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to remove this patient?');">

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
                                        <td colspan="8" class="text-center">
                                            No patients found.
                                            <a href="{{ route('patients.create') }}">Register Patient</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $patients->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
