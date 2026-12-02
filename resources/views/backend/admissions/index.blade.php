@extends('backend.layouts.app')
@section('title', 'Admissions')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Admissions</h4>

                    @can('admissions.create')
                        <a href="{{ route('admissions.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> Admit Patient
                        </a>
                    @endcan
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                {{-- Summary --}}
                <div class="row mb-4">
                    <div class="col-6 col-md-4 mb-2">
                        <div class="border rounded p-3 text-center">
                            <h3 class="mb-0 text-danger">{{ $stats['admitted'] }}</h3>
                            <small class="text-muted">Currently admitted</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <div class="border rounded p-3 text-center">
                            <h3 class="mb-0 text-success">{{ $stats['availableBeds'] }}</h3>
                            <small class="text-muted">Beds available</small>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <div class="border rounded p-3 text-center">
                            <h3 class="mb-0 text-info">{{ $stats['dischargedToday'] }}</h3>
                            <small class="text-muted">Discharged today</small>
                        </div>
                    </div>
                </div>

                {{-- Filters --}}
                <form action="{{ route('admissions.index') }}" method="GET" class="form-inline mb-4">
                    <input type="text" name="search" class="form-control mr-2 mb-2"
                        placeholder="Admission no, MRN, name or phone" value="{{ request('search') }}"
                        style="min-width: 240px;">

                    <select name="status" class="form-control mr-2 mb-2">
                        <option value="">All Status</option>
                        <option value="Admitted" {{ request('status') == 'Admitted' ? 'selected' : '' }}>Admitted</option>
                        <option value="Discharged" {{ request('status') == 'Discharged' ? 'selected' : '' }}>Discharged
                        </option>
                    </select>

                    <select name="doctor_id" class="form-control mr-2 mb-2">
                        <option value="">All Doctors</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}"
                                {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->display_name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-primary btn-sm mr-2 mb-2">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>

                    @if (request()->hasAny(['search', 'status', 'doctor_id']))
                        <a href="{{ route('admissions.index') }}" class="btn btn-light btn-sm mb-2">Reset</a>
                    @endif
                </form>

                {{-- Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Adm. No.</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Bed</th>
                                    <th>Admitted</th>
                                    <th>Stay</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($admissions as $admission)
                                    @php $lastStay = $admission->stays->last(); @endphp
                                    <tr>
                                        <td>{{ $admissions->firstItem() + $loop->index }}</td>
                                        <td><strong>{{ $admission->admission_no }}</strong></td>
                                        <td>
                                            {{ $admission->patient?->full_name }}<br>
                                            <small class="text-muted">{{ $admission->patient?->mrn }}</small>
                                        </td>
                                        <td>{{ $admission->doctor?->display_name }}</td>
                                        <td>
                                            @if ($lastStay)
                                                {{ $lastStay->bed?->room?->room_number }}-{{ $lastStay->bed?->bed_number }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $admission->admitted_at->format('d-m-Y h:i A') }}</td>
                                        <td>{{ $admission->stay_days }} day(s)</td>
                                        <td>
                                            @if ($admission->isActive())
                                                <span class="badge badge-danger">Admitted</span>
                                            @else
                                                <span class="badge badge-success">Discharged</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admissions.show', $admission->id) }}"
                                                class="btn btn-outline-info btn-sm">
                                                <i class="mdi mdi-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No admissions found.
                                            @can('admissions.create')
                                                <a href="{{ route('admissions.create') }}">Admit Patient</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $admissions->links() }}</div>

            </div>
        </div>
    </div>

@endsection
