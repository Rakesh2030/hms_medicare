@extends('backend.layouts.app')

@section('title', 'Appointment Request')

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
                    <h3 class="mb-1">{{ $appointmentRequest->reference_no }}</h3>
                    <p class="mb-0">
                        <span
                            class="badge badge-{{ $appointmentRequest->status_color }}">{{ $appointmentRequest->status }}</span>
                        <span class="text-muted ml-2">
                            Received {{ $appointmentRequest->created_at->format('d-m-Y h:i A') }}
                            ({{ $appointmentRequest->created_at->diffForHumans() }})
                        </span>
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    <a href="{{ route('appointment-requests.index') }}" class="btn btn-light btn-sm">Back to List</a>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- Applicant --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Applicant</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 38%;">Name</th>
                                    <td>{{ $appointmentRequest->name }}</td>
                                </tr>
                                <tr>
                                    <th>Gender / Age</th>
                                    <td>{{ $appointmentRequest->gender }} / {{ $appointmentRequest->date_of_birth->age }}
                                        yrs
                                        <small
                                            class="text-muted">({{ $appointmentRequest->date_of_birth->format('d-m-Y') }})</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td><a
                                            href="tel:{{ $appointmentRequest->phone_normalized }}">{{ $appointmentRequest->phone }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td><a
                                            href="mailto:{{ $appointmentRequest->email }}">{{ $appointmentRequest->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Patient ID given</th>
                                    <td>{{ $appointmentRequest->mrn ?: 'None (new patient?)' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Request --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Request</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 38%;">Department</th>
                                    <td>{{ $appointmentRequest->department?->name }}</td>
                                </tr>
                                <tr>
                                    <th>Doctor</th>
                                    <td>{{ $appointmentRequest->doctor ? $appointmentRequest->doctor->display_name : 'Any available doctor' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Preferred</th>
                                    <td>
                                        {{ $appointmentRequest->preferred_date->format('l, d-m-Y') }}
                                        &bull; {{ $appointmentRequest->preferred_time_label ?? 'Any time' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Reason</th>
                                    <td>{{ $appointmentRequest->reason ?: 'Not provided' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= Result (already handled) ================= --}}
        @if ($appointmentRequest->status === 'Confirmed')
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title text-success"><i class="mdi mdi-check-circle"></i> Confirmed</h5>
                    <p class="mb-2">
                        Handled by {{ $appointmentRequest->handledBy?->name ?? 'N/A' }}
                        on {{ $appointmentRequest->handled_at?->format('d-m-Y h:i A') }}.
                    </p>

                    @if ($appointmentRequest->appointment)
                        <a href="{{ route('patient-appointments.show', $appointmentRequest->appointment_id) }}"
                            class="btn btn-outline-primary btn-sm mr-2">
                            <i class="mdi mdi-calendar-check"></i> Appointment
                            {{ $appointmentRequest->appointment->appointment_no }}
                        </a>
                    @endif

                    @if ($appointmentRequest->patient)
                        @can('patients.view')
                            <a href="{{ route('patients.show', $appointmentRequest->patient_id) }}"
                                class="btn btn-outline-info btn-sm">
                                <i class="mdi mdi-account"></i> Patient {{ $appointmentRequest->patient->mrn }}
                            </a>
                        @endcan
                    @endif
                </div>
            </div>
        @elseif ($appointmentRequest->status === 'Rejected')
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title text-danger"><i class="mdi mdi-close-circle"></i> Rejected</h5>
                    <p class="mb-0">
                        {{ $appointmentRequest->rejection_reason }}
                        <small class="text-muted d-block">
                            By {{ $appointmentRequest->handledBy?->name ?? 'N/A' }}
                            on {{ $appointmentRequest->handled_at?->format('d-m-Y h:i A') }}
                        </small>
                    </p>
                </div>
            </div>
        @endif

        {{-- ================= Confirm ================= --}}
        @if ($canHandle)
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Confirm and Book</h5>

                    <form action="{{ route('appointment-requests.confirm', $appointmentRequest->id) }}" method="POST"
                        id="confirmForm">
                        @csrf

                        {{-- Patient --}}
                        <h6>1. Patient</h6>
                        <div class="mb-3">
                            @foreach ($matches as $match)
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input type="radio" class="form-check-input" name="patient_choice"
                                            value="{{ $match->id }}"
                                            {{ old('patient_choice', $loop->first ? $match->id : '') == $match->id ? 'checked' : '' }}>
                                        Link to existing patient <strong>{{ $match->full_name }}</strong>
                                        &mdash; {{ $match->mrn }} ({{ $match->phone }})
                                        <i class="input-helper"></i>
                                    </label>
                                </div>
                            @endforeach

                            @can('patients.create')
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input type="radio" class="form-check-input" name="patient_choice" value="new"
                                            {{ old('patient_choice', $matches->isEmpty() ? 'new' : '') == 'new' ? 'checked' : '' }}>
                                        Register as a <strong>new patient</strong> (MRN is created automatically)
                                        <i class="input-helper"></i>
                                    </label>
                                </div>
                            @endcan

                            @if ($matches->isNotEmpty())
                                <small class="text-muted">Existing patients with the same phone number or patient ID are
                                    listed above.</small>
                            @endif
                        </div>

                        {{-- Doctor / slot --}}
                        <h6>2. Doctor and time</h6>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="doctor_id">Doctor <span class="text-danger">*</span></label>
                                <select name="doctor_id" id="doctor_id" class="form-control" required>
                                    <option value="">Select doctor</option>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            {{ old('doctor_id', $appointmentRequest->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->display_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="appointment_date">Date <span class="text-danger">*</span></label>
                                <input type="date" name="appointment_date" id="appointment_date" class="form-control"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('appointment_date', $appointmentRequest->preferred_date->lt(now()->startOfDay()) ? date('Y-m-d') : $appointmentRequest->preferred_date->format('Y-m-d')) }}"
                                    required>
                            </div>

                            <div class="col-md-4 form-group">
                                <label for="start_time">Time slot <span class="text-danger">*</span></label>
                                <select name="start_time" id="start_time" class="form-control" required>
                                    <option value="">Select doctor and date first</option>
                                </select>
                                <small id="slotHint" class="text-muted"></small>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="mdi mdi-check"></i> Confirm and Book Appointment
                        </button>
                    </form>
                </div>
            </div>

            {{-- ================= Reject ================= --}}
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title text-danger">Reject Request</h5>

                    <form action="{{ route('appointment-requests.reject', $appointmentRequest->id) }}" method="POST"
                        class="form-inline" onsubmit="return confirm('Reject this request?');">
                        @csrf
                        <input type="text" name="rejection_reason" class="form-control mr-2 mb-2"
                            placeholder="Reason (shown to the patient)" maxlength="255" required
                            style="min-width: 300px;">
                        <button type="submit" class="btn btn-outline-danger btn-sm mb-2">Reject Request</button>
                    </form>
                </div>
            </div>

            <script>
                (function() {
                    const doctorEl = document.getElementById('doctor_id');
                    const dateEl = document.getElementById('appointment_date');
                    const slotEl = document.getElementById('start_time');
                    const hintEl = document.getElementById('slotHint');
                    const slotsUrl = @json(route('patient-appointments.slots'));

                    // time the visitor asked for (or the one chosen before a validation error)
                    
                    @php
                        $wantedTime = old('start_time', $appointmentRequest->preferred_time ? substr($appointmentRequest->preferred_time, 0, 5) : '');
                    @endphp

                    let wanted = @json($wantedTime);

                    function load() {
                        slotEl.innerHTML = '';
                        hintEl.textContent = '';

                        if (!doctorEl.value || !dateEl.value) {
                            slotEl.appendChild(new Option('Select doctor and date first', ''));
                            return;
                        }

                        slotEl.appendChild(new Option('Loading...', ''));

                        const params = new URLSearchParams({
                            doctor_id: doctorEl.value,
                            date: dateEl.value
                        });

                        fetch(slotsUrl + '?' + params.toString(), {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin'
                            })
                            .then(r => r.ok ? r.json() : Promise.reject())
                            .then(function(data) {
                                slotEl.innerHTML = '';

                                if (!data.slots.length) {
                                    slotEl.appendChild(new Option('No free slots', ''));
                                    hintEl.textContent = data.message || '';
                                    return;
                                }

                                slotEl.appendChild(new Option('Select a slot', ''));
                                data.slots.forEach(s => slotEl.appendChild(new Option(s.label, s.start)));

                                if (wanted && data.slots.some(s => s.start === wanted)) {
                                    slotEl.value = wanted;
                                } else if (wanted) {
                                    hintEl.textContent = 'The requested time is no longer free. Pick another slot.';
                                }
                            })
                            .catch(function() {
                                slotEl.innerHTML = '';
                                slotEl.appendChild(new Option('Could not load slots', ''));
                            });
                    }

                    doctorEl.addEventListener('change', function() {
                        wanted = '';
                        load();
                    });
                    dateEl.addEventListener('change', function() {
                        wanted = '';
                        load();
                    });

                    load();
                })();
            </script>
        @endif

        {{-- ================= Delete ================= --}}
        @can('delete', $appointmentRequest)
            <form action="{{ route('appointment-requests.destroy', $appointmentRequest->id) }}" method="POST"
                onsubmit="return confirm('Delete this request? Use this for spam or test requests only.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <i class="mdi mdi-delete"></i> Delete Request
                </button>
            </form>
        @endcan

    </div>

@endsection
