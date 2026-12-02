{{-- $appointment is null on create, a PatientAppointment on edit --}}
@php
    $a = $appointment ?? null;
    $selectedStart = old('start_time', $a ? substr($a->start_time, 0, 5) : '');
@endphp

{{-- ================= Patient ================= --}}
<h5 class="mb-3">Patient</h5>

@if ($a)
    <div class="alert alert-secondary">
        <i class="mdi mdi-account"></i>
        <strong>{{ $a->patient->full_name }}</strong> &bull; MRN: {{ $a->patient->mrn }}
        <small class="d-block text-muted">The patient cannot be changed. Cancel and book a new appointment
            instead.</small>
    </div>
@else
    <div class="form-group">
        <label for="patient_id">Select Patient <span class="text-danger">*</span></label>
        <select name="patient_id" id="patient_id" class="form-control" required>
            <option value="">Select patient</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}"
                    {{ old('patient_id', $selectedPatientId ?? null) == $patient->id ? 'selected' : '' }}>
                    {{ $patient->full_name }} &mdash; {{ $patient->mrn }} ({{ $patient->phone }})
                </option>
            @endforeach
        </select>
        @error('patient_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <small class="text-muted">
            Patient not listed? <a href="{{ route('patients.create') }}">Register a new patient</a> first.
        </small>
    </div>
@endif

{{-- ================= Doctor & slot ================= --}}
<h5 class="mt-4 mb-3">Doctor & Time Slot</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="doctor_id">Doctor <span class="text-danger">*</span></label>
        <select name="doctor_id" id="doctor_id" class="form-control" required>
            <option value="">Select doctor</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}"
                    {{ old('doctor_id', $a?->doctor_id) == $doctor->id ? 'selected' : '' }}>
                    {{ $doctor->display_name }} &mdash; {{ $doctor->department?->name }}
                    (&#8377;{{ number_format((float) $doctor->consultation_fee, 0) }})
                </option>
            @endforeach
        </select>
        @error('doctor_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="appointment_date">Appointment Date <span class="text-danger">*</span></label>
        <input type="date" name="appointment_date" id="appointment_date" class="form-control"
            min="{{ date('Y-m-d') }}" value="{{ old('appointment_date', $a?->appointment_date?->format('Y-m-d')) }}"
            required>
        @error('appointment_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-group">
    <label>Available Slots <span class="text-danger">*</span></label>

    <div id="slotMessage" class="text-muted">Select a doctor and a date to see available slots.</div>
    <div id="slotList" class="d-flex flex-wrap"></div>

    @error('start_time')
        <small class="text-danger d-block">{{ $message }}</small>
    @enderror
</div>

{{-- ================= Details ================= --}}
<h5 class="mt-4 mb-3">Details</h5>

<div class="form-group">
    <label for="reason">Reason for Visit</label>
    <textarea name="reason" id="reason" class="form-control" rows="2"
        placeholder="Symptoms or reason for the visit">{{ old('reason', $a?->reason) }}</textarea>
    @error('reason')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="notes">Notes</label>
    <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Any other notes (optional)">{{ old('notes', $a?->notes) }}</textarea>
    @error('notes')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<script>
    (function() {
        const doctorEl = document.getElementById('doctor_id');
        const dateEl = document.getElementById('appointment_date');
        const listEl = document.getElementById('slotList');
        const msgEl = document.getElementById('slotMessage');

        const slotsUrl = @json(route('patient-appointments.slots'));
        const ignoreId = @json($a?->id);
        let selectedStart = @json($selectedStart);

        function render(slots) {
            listEl.innerHTML = '';

            slots.forEach(function(slot) {
                const wrap = document.createElement('label');
                wrap.className = 'btn btn-outline-primary btn-sm mr-2 mb-2';

                const input = document.createElement('input');
                input.type = 'radio';
                input.name = 'start_time';
                input.value = slot.start;
                input.required = true;
                input.style.display = 'none';
                input.checked = (slot.start === selectedStart);

                const refresh = function() {
                    listEl.querySelectorAll('label').forEach(function(l) {
                        l.classList.remove('active', 'btn-primary');
                        l.classList.add('btn-outline-primary');
                    });
                    const checked = listEl.querySelector('input:checked');
                    if (checked) {
                        checked.parentElement.classList.remove('btn-outline-primary');
                        checked.parentElement.classList.add('btn-primary');
                    }
                };

                input.addEventListener('change', function() {
                    selectedStart = input.value;
                    refresh();
                });

                wrap.appendChild(input);
                wrap.appendChild(document.createTextNode(slot.label));
                listEl.appendChild(wrap);
            });

            const checked = listEl.querySelector('input:checked');
            if (checked) {
                checked.parentElement.classList.remove('btn-outline-primary');
                checked.parentElement.classList.add('btn-primary');
            }
        }

        function loadSlots() {
            if (!doctorEl.value || !dateEl.value) {
                listEl.innerHTML = '';
                msgEl.textContent = 'Select a doctor and a date to see available slots.';
                return;
            }

            msgEl.textContent = 'Loading slots...';
            listEl.innerHTML = '';

            const params = new URLSearchParams({
                doctor_id: doctorEl.value,
                date: dateEl.value
            });
            if (ignoreId) params.append('ignore', ignoreId);

            fetch(slotsUrl + '?' + params.toString(), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                })
                .then(function(response) {
                    if (!response.ok) throw new Error('Request failed');
                    return response.json();
                })
                .then(function(data) {
                    if (data.slots.length === 0) {
                        msgEl.textContent = data.message || 'No free slots available.';
                        return;
                    }
                    msgEl.textContent = data.slots.length + ' slot(s) available. Click to select:';
                    render(data.slots);
                })
                .catch(function() {
                    msgEl.textContent = 'Could not load slots. Please try again.';
                });
        }

        doctorEl.addEventListener('change', function() {
            selectedStart = '';
            loadSlots();
        });
        dateEl.addEventListener('change', function() {
            selectedStart = '';
            loadSlots();
        });

        // Initial load (edit page, or after a validation error)
        loadSlots();
    })();
</script>
