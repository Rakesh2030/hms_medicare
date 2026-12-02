@extends('backend.layouts.app')

@section('title', 'Admission Details')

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

        @php $currentBed = $admission->currentStay?->bed; @endphp

        {{-- ================= Header ================= --}}
        <div class="card mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="mb-1">{{ $admission->admission_no }}</h3>
                    <p class="mb-0">
                        @if ($admission->isActive())
                            <span class="badge badge-danger">Admitted</span>
                        @else
                            <span class="badge badge-success">Discharged</span>
                        @endif
                        <span class="text-muted ml-2">
                            Admitted {{ $admission->admitted_at->format('d-m-Y h:i A') }}
                            &bull; {{ $admission->stay_days }} day(s)
                            @if ($currentBed)
                                &bull; Bed:
                                <strong>{{ $currentBed->room->room_number }}-{{ $currentBed->bed_number }}</strong>
                            @endif
                        </span>
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    @if (!$admission->isActive())
                        <a href="{{ route('admissions.summary', $admission->id) }}" target="_blank"
                            class="btn btn-outline-primary btn-sm mr-2">
                            <i class="mdi mdi-printer"></i> Discharge Summary
                        </a>
                    @endif
                    @can('invoices.create')
                        <a href="{{ route('invoices.create', ['admission' => $admission->id]) }}"
                            class="btn btn-outline-success btn-sm mr-2">
                            <i class="mdi mdi-receipt"></i> Create Invoice
                        </a>
                    @endcan

                    <a href="{{ route('admissions.index') }}" class="btn btn-light btn-sm">Back to List</a>
                </div>
            </div>
        </div>

        <div class="row">

            {{-- Patient --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Patient</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Name</th>
                                    <td>
                                        @can('patients.view')
                                            <a href="{{ route('patients.show', $admission->patient_id) }}">
                                                {{ $admission->patient->full_name }}</a>
                                        @else
                                            {{ $admission->patient->full_name }}
                                        @endcan
                                    </td>
                                </tr>
                                <tr>
                                    <th>MRN</th>
                                    <td><strong>{{ $admission->patient->mrn }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Gender / Age</th>
                                    <td>{{ $admission->patient->gender }} / {{ $admission->patient->age }} yrs</td>
                                </tr>
                                <tr>
                                    <th>Blood Group</th>
                                    <td>{{ $admission->patient->blood_group ?: 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Allergies</th>
                                    <td class="{{ $admission->patient->allergies ? 'text-danger' : '' }}">
                                        {{ $admission->patient->allergies ?: 'None recorded' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Admission --}}
            <div class="col-md-6 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Admission</h5>
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Attending Doctor</th>
                                    <td>
                                        {{ $admission->doctor->display_name }}
                                        <small
                                            class="text-muted d-block">{{ $admission->doctor->department?->name }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Reason</th>
                                    <td>{{ $admission->admission_reason }}</td>
                                </tr>
                                <tr>
                                    <th>Provisional Diagnosis</th>
                                    <td>{{ $admission->diagnosis_on_admission ?: 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <th>Appointment</th>
                                    <td>
                                        @if ($admission->appointment)
                                            <a href="{{ route('patient-appointments.show', $admission->appointment_id) }}">
                                                {{ $admission->appointment->appointment_no }}</a>
                                        @else
                                            None
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Admitted By</th>
                                    <td>{{ $admission->admittedBy?->name ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= Bed history ================= --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Bed History & Estimated Charges</h5>

                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Bed</th>
                                <th>Room Type</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Days</th>
                                <th>Rate / Day</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($admission->stays as $stay)
                                <tr>
                                    <td>
                                        <strong>{{ $stay->bed->room->room_number }}-{{ $stay->bed->bed_number }}</strong>
                                        @if ($stay->note)
                                            <small class="text-muted d-block">{{ $stay->note }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $stay->bed->room->type?->name }}</td>
                                    <td>{{ $stay->from_at->format('d-m-Y h:i A') }}</td>
                                    <td>
                                        @if ($stay->to_at)
                                            {{ $stay->to_at->format('d-m-Y h:i A') }}
                                        @else
                                            <span class="badge badge-danger">Current</span>
                                        @endif
                                    </td>
                                    <td>{{ $stay->chargeable_days }}</td>
                                    <td>&#8377;{{ number_format((float) $stay->daily_charge, 2) }}</td>
                                    <td>&#8377;{{ number_format($stay->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-right">Estimated bed charge</th>
                                <th>&#8377;{{ number_format($admission->estimated_bed_charge, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <small class="text-muted">
                    Charged per 24-hour block (minimum one per bed). The final amount is decided at billing.
                </small>
            </div>
        </div>

        @if ($admission->isActive())

            <div class="row">

                {{-- ================= Transfer ================= --}}
                @can('admissions.update')
                    <div class="col-lg-6 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Transfer to Another Bed</h5>

                                @if ($transferBeds->isEmpty())
                                    <p class="text-muted mb-0">No other beds are available right now.</p>
                                @else
                                    <form action="{{ route('admissions.transfer', $admission->id) }}" method="POST"
                                        onsubmit="return confirm('Transfer the patient to the selected bed?');">
                                        @csrf

                                        <div class="form-group">
                                            <label for="transfer_bed_id">New Bed <span class="text-danger">*</span></label>
                                            <select name="bed_id" id="transfer_bed_id" class="form-control" required>
                                                <option value="">Select an available bed</option>
                                                @foreach ($transferBeds as $roomBeds)
                                                    @php $room = $roomBeds->first()->room; @endphp
                                                    <optgroup
                                                        label="Room {{ $room->room_number }} - {{ $room->type?->name }} (&#8377;{{ number_format((float) $room->type?->daily_charge, 0) }}/day)">
                                                        @foreach ($roomBeds as $bed)
                                                            <option value="{{ $bed->id }}">Bed {{ $bed->bed_number }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="note">Reason / Note</label>
                                            <input type="text" name="note" id="note" class="form-control"
                                                placeholder="e.g. Shifted to ICU">
                                        </div>

                                        <button type="submit" class="btn btn-outline-primary btn-sm">Transfer Patient</button>
                                        <small class="text-muted d-block mt-2">
                                            The old bed will be marked for cleaning.
                                        </small>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- ================= Update details ================= --}}
                    <div class="col-lg-6 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Update Admission Details</h5>

                                <form action="{{ route('admissions.update', $admission->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label for="doctor_id">Attending Doctor</label>
                                        <select name="doctor_id" id="doctor_id" class="form-control" required>
                                            @foreach ($doctors as $doctor)
                                                <option value="{{ $doctor->id }}"
                                                    {{ $admission->doctor_id == $doctor->id ? 'selected' : '' }}>
                                                    {{ $doctor->display_name }}</option>
                                            @endforeach
                                            @if (!$doctors->contains('id', $admission->doctor_id))
                                                <option value="{{ $admission->doctor_id }}" selected>
                                                    {{ $admission->doctor->display_name }} (Inactive)</option>
                                            @endif
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="admission_reason">Reason for Admission</label>
                                        <textarea name="admission_reason" id="admission_reason" class="form-control" rows="2" required>{{ $admission->admission_reason }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="diagnosis_on_admission">Provisional Diagnosis</label>
                                        <textarea name="diagnosis_on_admission" id="diagnosis_on_admission" class="form-control" rows="2">{{ $admission->diagnosis_on_admission }}</textarea>
                                    </div>

                                    <button type="submit" class="btn btn-outline-primary btn-sm">Save Changes</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endcan

            </div>

            {{-- ================= Discharge ================= --}}
            @can('admissions.discharge')
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Discharge Patient</h5>

                        <form action="{{ route('admissions.discharge', $admission->id) }}" method="POST"
                            onsubmit="return confirm('Discharge this patient? The bed will be marked for cleaning.');">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="discharged_at">Discharge Date & Time <span
                                            class="text-danger">*</span></label>
                                    <input type="datetime-local" name="discharged_at" id="discharged_at"
                                        class="form-control" max="{{ now()->format('Y-m-d\TH:i') }}"
                                        value="{{ old('discharged_at', now()->format('Y-m-d\TH:i')) }}" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="discharge_type">Condition at Discharge <span
                                            class="text-danger">*</span></label>
                                    <select name="discharge_type" id="discharge_type" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach (\App\Models\Admission::DISCHARGE_TYPES as $type)
                                            <option value="{{ $type }}"
                                                {{ old('discharge_type') == $type ? 'selected' : '' }}>{{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="discharge_diagnosis">Final Diagnosis <span class="text-danger">*</span></label>
                                <textarea name="discharge_diagnosis" id="discharge_diagnosis" class="form-control" rows="2" required>{{ old('discharge_diagnosis', $admission->diagnosis_on_admission) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="discharge_summary">Discharge Summary <span class="text-danger">*</span></label>
                                <textarea name="discharge_summary" id="discharge_summary" class="form-control" rows="4"
                                    placeholder="Treatment given, procedures, hospital course, medicines on discharge" required>{{ old('discharge_summary') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="follow_up_advice">Follow-up Advice</label>
                                <textarea name="follow_up_advice" id="follow_up_advice" class="form-control" rows="2"
                                    placeholder="Diet, rest, review date, warning signs">{{ old('follow_up_advice') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success">Discharge Patient</button>
                        </form>
                    </div>
                </div>
            @endcan
        @else
            {{-- ================= Discharge details ================= --}}
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Discharge Details</h5>

                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 20%;">Discharged At</th>
                                <td>{{ $admission->discharged_at->format('d-m-Y h:i A') }}
                                    <small class="text-muted">by {{ $admission->dischargedBy?->name ?? 'N/A' }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Condition</th>
                                <td><span class="badge badge-info">{{ $admission->discharge_type }}</span></td>
                            </tr>
                            <tr>
                                <th>Final Diagnosis</th>
                                <td>{{ $admission->discharge_diagnosis }}</td>
                            </tr>
                            <tr>
                                <th>Summary</th>
                                <td>{!! nl2br(e($admission->discharge_summary)) !!}</td>
                            </tr>
                            <tr>
                                <th>Follow-up Advice</th>
                                <td>{!! nl2br(e($admission->follow_up_advice ?: 'None')) !!}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        @endif

    </div>

@endsection
