{{-- $record is null on create, a MedicalRecord on edit --}}
@php
    $r = $record ?? null;
@endphp

<h5 class="mb-3">Visit Details</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="visit_date">Visit Date <span class="text-danger">*</span></label>
        <input type="date" name="visit_date" id="visit_date" class="form-control" max="{{ date('Y-m-d') }}"
            value="{{ old('visit_date', $r?->visit_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
        @error('visit_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="visit_type">Visit Type <span class="text-danger">*</span></label>
        <select name="visit_type" id="visit_type" class="form-control" required>
            @foreach (['OPD', 'IPD', 'Emergency', 'Follow-up'] as $type)
                <option value="{{ $type }}"
                    {{ old('visit_type', $r?->visit_type ?? 'OPD') == $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('visit_type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<h5 class="mt-4 mb-3">Clinical Details</h5>

<div class="form-group">
    <label for="chief_complaint">Chief Complaint <span class="text-danger">*</span></label>
    <textarea name="chief_complaint" id="chief_complaint" class="form-control" rows="2"
        placeholder="Main reason for the visit" required>{{ old('chief_complaint', $r?->chief_complaint) }}</textarea>
    @error('chief_complaint')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="symptoms">Symptoms</label>
    <textarea name="symptoms" id="symptoms" class="form-control" rows="2"
        placeholder="Observed or reported symptoms">{{ old('symptoms', $r?->symptoms) }}</textarea>
    @error('symptoms')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="diagnosis">Diagnosis <span class="text-danger">*</span></label>
    <textarea name="diagnosis" id="diagnosis" class="form-control" rows="2" placeholder="Diagnosis" required>{{ old('diagnosis', $r?->diagnosis) }}</textarea>
    @error('diagnosis')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="treatment">Treatment</label>
        <textarea name="treatment" id="treatment" class="form-control" rows="3" placeholder="Treatment given or advised">{{ old('treatment', $r?->treatment) }}</textarea>
        @error('treatment')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="prescription">Prescription</label>
        <textarea name="prescription" id="prescription" class="form-control" rows="3"
            placeholder="Medicines, dose and duration">{{ old('prescription', $r?->prescription) }}</textarea>
        @error('prescription')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="lab_tests">Lab Tests Advised</label>
    <textarea name="lab_tests" id="lab_tests" class="form-control" rows="2"
        placeholder="e.g. CBC, Blood sugar (fasting)">{{ old('lab_tests', $r?->lab_tests) }}</textarea>
    @error('lab_tests')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<h5 class="mt-4 mb-3">Vitals</h5>

<div class="row">
    <div class="col-md-3 form-group">
        <label for="blood_pressure">Blood Pressure</label>
        <input type="text" name="blood_pressure" id="blood_pressure" class="form-control" placeholder="120/80"
            value="{{ old('blood_pressure', $r?->blood_pressure) }}">
        @error('blood_pressure')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-3 form-group">
        <label for="pulse_rate">Pulse (bpm)</label>
        <input type="number" name="pulse_rate" id="pulse_rate" class="form-control" placeholder="72"
            value="{{ old('pulse_rate', $r?->pulse_rate) }}">
        @error('pulse_rate')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-3 form-group">
        <label for="temperature">Temperature (&deg;F)</label>
        <input type="number" step="0.1" name="temperature" id="temperature" class="form-control" placeholder="98.6"
            value="{{ old('temperature', $r?->temperature) }}">
        @error('temperature')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-3 form-group">
        <label for="weight">Weight (kg)</label>
        <input type="number" step="0.01" name="weight" id="weight" class="form-control" placeholder="65"
            value="{{ old('weight', $r?->weight) }}">
        @error('weight')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<h5 class="mt-4 mb-3">Follow-up & Notes</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="follow_up_date">Follow-up Date</label>
        <input type="date" name="follow_up_date" id="follow_up_date" class="form-control"
            value="{{ old('follow_up_date', $r?->follow_up_date?->format('Y-m-d')) }}">
        @error('follow_up_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="notes">Additional Notes</label>
    <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Any other notes">{{ old('notes', $r?->notes) }}</textarea>
    @error('notes')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
