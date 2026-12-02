{{--
    Hospital dashboard widgets.
    Used by the Hospital Dashboard page, and can also be dropped into any other page with:
        @include('backend.hospital-dashboard._widgets')
    (the data is loaded automatically when $hospitalData is not passed in)
--}}
@php
    $d = $hospitalData ?? app(\App\Services\HospitalDashboardService::class)->data();
@endphp

{{-- ================= Quick actions ================= --}}
<div class="mb-4">
    @can('patients.create')
        <a href="{{ route('patients.create') }}" class="btn btn-outline-primary btn-sm mr-2 mb-2">
            <i class="mdi mdi-account-plus"></i> Register Patient
        </a>
    @endcan
    @can('patient-appointments.create')
        <a href="{{ route('patient-appointments.create') }}" class="btn btn-outline-primary btn-sm mr-2 mb-2">
            <i class="mdi mdi-calendar-plus"></i> Book Appointment
        </a>
    @endcan
    @can('admissions.create')
        <a href="{{ route('admissions.create') }}" class="btn btn-outline-danger btn-sm mr-2 mb-2">
            <i class="mdi mdi-hospital-building"></i> Admit Patient
        </a>
    @endcan
    @can('invoices.create')
        <a href="{{ route('invoices.create') }}" class="btn btn-outline-success btn-sm mr-2 mb-2">
            <i class="mdi mdi-receipt"></i> New Invoice
        </a>
    @endcan
</div>

{{-- ================= Stat cards ================= --}}
<div class="row">

    @isset($d['appointments'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('patient-appointments.index', ['date' => now()->toDateString()]) }}"
                class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small
                        class="text-muted">{{ $d['appointments']['ownOnly'] ? 'My appointments today' : 'Appointments today' }}</small>
                    <h2 class="mb-0 text-primary">{{ $d['appointments']['total'] }}</h2>
                    <small class="text-muted">
                        {{ $d['appointments']['byStatus']['Completed'] ?? 0 }} completed,
                        {{ ($d['appointments']['byStatus']['Scheduled'] ?? 0) + ($d['appointments']['byStatus']['Confirmed'] ?? 0) }}
                        waiting
                    </small>
                </div>
            </a>
        </div>
    @endisset

    @isset($d['requests'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('appointment-requests.index', ['status' => 'Pending']) }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Online requests</small>
                    <h2 class="mb-0 {{ $d['requests']['pending'] > 0 ? 'text-warning' : 'text-success' }}">
                        {{ $d['requests']['pending'] }}
                    </h2>
                    <small class="text-muted">waiting for confirmation</small>
                </div>
            </a>
        </div>
    @endisset

    @isset($d['admissions'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('admissions.index', ['status' => 'Admitted']) }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Currently admitted</small>
                    <h2 class="mb-0 text-danger">{{ $d['admissions']['current'] }}</h2>
                    <small class="text-muted">
                        +{{ $d['admissions']['admittedToday'] }} today,
                        {{ $d['admissions']['dischargedToday'] }} discharged
                    </small>
                </div>
            </a>
        </div>
    @endisset

    @isset($d['beds'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('rooms.index') }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Beds available</small>
                    <h2 class="mb-0 text-success">
                        {{ $d['beds']['available'] }}<small class="text-muted"> / {{ $d['beds']['total'] }}</small>
                    </h2>
                    <small class="text-muted">{{ $d['beds']['occupancy'] }}% occupied</small>
                </div>
            </a>
        </div>
    @endisset

    @isset($d['billing'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('invoices.index') }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Collected today</small>
                    <h2 class="mb-0 text-success">&#8377;{{ number_format($d['billing']['today'], 0) }}</h2>
                    <small class="text-muted">This month: &#8377;{{ number_format($d['billing']['month'], 0) }}</small>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('invoices.index', ['status' => 'Issued']) }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Outstanding</small>
                    <h2 class="mb-0 text-danger">&#8377;{{ number_format($d['billing']['outstanding'], 0) }}</h2>
                    <small class="text-muted">{{ $d['billing']['unpaidCount'] }} unpaid invoice(s)</small>
                </div>
            </a>
        </div>
    @endisset

    @isset($d['patients'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('patients.index') }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Registered patients</small>
                    <h2 class="mb-0 text-info">{{ number_format($d['patients']['total']) }}</h2>
                    <small class="text-muted">+{{ $d['patients']['thisMonth'] }} this month</small>
                </div>
            </a>
        </div>
    @endisset

    @isset($d['doctors'])
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('doctors.index') }}" class="text-decoration-none">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Active doctors</small>
                    <h2 class="mb-0 text-primary">{{ $d['doctors']['active'] }}</h2>
                    <small class="text-muted">{{ $d['doctors']['onLeave'] }} on leave today</small>
                </div>
            </a>
        </div>
    @endisset

</div>

{{-- ================= Appointments + bed occupancy ================= --}}
<div class="row">

    @isset($d['appointments'])
        <div class="@isset($d['beds']) col-lg-7 @else col-lg-12 @endisset grid-margin">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Today's Appointments</h5>
                        <a href="{{ route('patient-appointments.index', ['date' => now()->toDateString()]) }}"
                            class="btn btn-light btn-sm">View all</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($d['appointments']['list'] as $appointment)
                                    <tr>
                                        <td>{{ $appointment->start_label }}</td>
                                        <td>
                                            <a href="{{ route('patient-appointments.show', $appointment->id) }}">
                                                {{ $appointment->patient?->full_name }}</a>
                                            <small class="text-muted d-block">{{ $appointment->patient?->mrn }}</small>
                                        </td>
                                        <td>{{ $appointment->doctor?->display_name }}</td>
                                        <td>
                                            <span class="badge badge-{{ $appointment->status_color }}">
                                                {{ $appointment->status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No appointments today.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($d['appointments']['total'] > $d['appointments']['list']->count())
                        <small class="text-muted d-block mt-2">
                            Showing the first {{ $d['appointments']['list']->count() }} of
                            {{ $d['appointments']['total'] }}.
                        </small>
                    @endif
                </div>
            </div>
        </div>
    @endisset

    @isset($d['beds'])
        <div class="@isset($d['appointments']) col-lg-5 @else col-lg-12 @endisset grid-margin">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Bed Occupancy</h5>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Overall</span>
                            <strong>{{ $d['beds']['occupied'] }} / {{ $d['beds']['total'] }}
                                ({{ $d['beds']['occupancy'] }}%)</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-danger" role="progressbar"
                                style="width: {{ $d['beds']['occupancy'] }}%"></div>
                        </div>
                        <small class="text-muted">
                            {{ $d['beds']['available'] }} available &bull;
                            {{ $d['beds']['cleaning'] }} cleaning &bull;
                            {{ $d['beds']['maintenance'] }} maintenance
                        </small>
                    </div>

                    @forelse ($d['beds']['byType'] as $type)
                        @php $percent = $type->total > 0 ? round($type->occupied / $type->total * 100) : 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>{{ $type->name }}</span>
                                <span class="text-muted">{{ (int) $type->occupied }} / {{ (int) $type->total }}</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar"
                                    style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No beds added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endisset

</div>

{{-- ================= Admitted patients + revenue ================= --}}
<div class="row">

    @isset($d['admissions'])
        <div class="@isset($d['billing']) col-lg-6 @else col-lg-12 @endisset grid-margin">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Currently Admitted</h5>
                        <a href="{{ route('admissions.index', ['status' => 'Admitted']) }}"
                            class="btn btn-light btn-sm">View all</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Bed</th>
                                    <th>Doctor</th>
                                    <th>Since</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($d['admissions']['recent'] as $admission)
                                    @php $bed = $admission->currentStay?->bed; @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('admissions.show', $admission->id) }}">
                                                {{ $admission->patient?->full_name }}</a>
                                            <small class="text-muted d-block">{{ $admission->admission_no }}</small>
                                        </td>
                                        <td>{{ $bed ? $bed->room->room_number . '-' . $bed->bed_number : '-' }}</td>
                                        <td>{{ $admission->doctor?->display_name }}</td>
                                        <td>{{ $admission->admitted_at->format('d-m h:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No patients admitted.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endisset

    @isset($d['billing'])
        <div class="@isset($d['admissions']) col-lg-6 @else col-lg-12 @endisset grid-margin">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Collections &mdash; Last 7 Days</h5>

                    @php $max = max(array_column($d['billing']['last7'], 'total')); @endphp

                    <div class="d-flex align-items-end mb-4" style="height: 130px;">
                        @foreach ($d['billing']['last7'] as $day)
                            <div class="flex-fill text-center px-1" title="&#8377;{{ number_format($day['total'], 2) }}">
                                <small class="text-muted d-block" style="font-size: 10px;">
                                    {{ $day['total'] > 0 ? number_format($day['total'], 0) : '' }}
                                </small>
                                <div class="bg-primary rounded-top mx-auto"
                                    style="width: 70%; height: {{ $max > 0 ? max(3, round(($day['total'] / $max) * 90)) : 3 }}px;">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex">
                        @foreach ($d['billing']['last7'] as $day)
                            <div class="flex-fill text-center">
                                <small class="text-muted" style="font-size: 11px;">{{ $day['label'] }}</small>
                            </div>
                        @endforeach
                    </div>

                    <hr>

                    <h6>Oldest Unpaid Invoices</h6>
                    @forelse ($d['billing']['oldestUnpaid'] as $invoice)
                        <div class="d-flex justify-content-between mb-1">
                            <span>
                                <a href="{{ route('invoices.show', $invoice->id) }}">{{ $invoice->invoice_no }}</a>
                                <small class="text-muted">
                                    {{ $invoice->patient?->full_name }} &bull;
                                    {{ $invoice->invoice_date->format('d-m-Y') }}
                                </small>
                            </span>
                            <strong class="text-danger">&#8377;{{ number_format($invoice->balance, 2) }}</strong>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No unpaid invoices. All clear.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endisset

</div>

@if (empty($d))
    <div class="alert alert-info">
        There is nothing to show here yet for your role.
    </div>
@endif
