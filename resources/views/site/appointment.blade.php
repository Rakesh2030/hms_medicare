@extends('site.layout.main')
@section('title', 'Book an Appointment')

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="breadcrumbs">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="bi bi-house"></i> Home</a></li>
                        <li class="breadcrumb-item active current">Appointment</li>
                    </ol>
                </nav>
            </div>

            <div class="title-wrapper">
                <h1>Appointment</h1>
                <p>Choose your doctor, pick a free time slot and send your request. Our team will confirm it with you
                    shortly.</p>
            </div>
        </div><!-- End Page Title -->

        <!-- Appointmnet Section -->
        <section id="appointmnet" class="appointmnet section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Process Stepper -->
                <div class="process-stepper mb-5" data-aos="fade-up" data-aos-delay="100">
                    <div class="row g-0">

                        <div class="col-lg-3 col-md-6">
                            <div class="step-card">
                                <div class="step-head">
                                    <span class="step-badge">Step 01</span>
                                    <span class="step-icon"><i class="bi bi-person"></i></span>
                                </div>
                                <h5>Provide Details</h5>
                                <p>Share your personal info and pick the medical department that suits your needs.</p>
                            </div>
                        </div><!-- End Step -->

                        <div class="col-lg-3 col-md-6">
                            <div class="step-card">
                                <div class="step-head">
                                    <span class="step-badge">Step 02</span>
                                    <span class="step-icon"><i class="bi bi-calendar2-week"></i></span>
                                </div>
                                <h5>Pick Schedule</h5>
                                <p>Browse available time slots and choose the appointment date that works best.</p>
                            </div>
                        </div><!-- End Step -->

                        <div class="col-lg-3 col-md-6">
                            <div class="step-card">
                                <div class="step-head">
                                    <span class="step-badge">Step 03</span>
                                    <span class="step-icon"><i class="bi bi-envelope-check"></i></span>
                                </div>
                                <h5>Receive Confirmation</h5>
                                <p>Get your reference number now and a confirmation from our team after review.</p>
                            </div>
                        </div><!-- End Step -->

                        <div class="col-lg-3 col-md-6">
                            <div class="step-card">
                                <div class="step-head">
                                    <span class="step-badge">Step 04</span>
                                    <span class="step-icon"><i class="bi bi-activity"></i></span>
                                </div>
                                <h5>Visit Clinic</h5>
                                <p>Arrive at the scheduled time and receive personalized medical attention from experts.</p>
                            </div>
                        </div><!-- End Step -->

                    </div>
                </div><!-- End Process Stepper -->

                <div class="row gy-4">

                    <!-- Appointment Form -->
                    <div class="col-lg-7">
                        <div class="form-card" data-aos="fade-up" data-aos-delay="150">

                            <div class="form-card-header">
                                <span class="badge-label">Booking Form</span>
                                <h3>Schedule Your Visit</h3>
                                <p class="form-card-desc">Fill out the details below. Our team will review your request and
                                    confirm your appointment.</p>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success">
                                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Please check the form:</strong>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('site.appointment.store') }}" method="post" class="appointment-form"
                                id="appointment-form">
                                @csrf

                                {{-- Spam trap: hidden from real visitors --}}
                                <div style="position:absolute; left:-9999px;" aria-hidden="true">
                                    <label for="app-website">Leave this field empty</label>
                                    <input type="text" name="website" id="app-website" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="row gy-3">

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-name">Full Name</label>
                                            <input type="text" name="name" id="app-name" class="form-control"
                                                placeholder="e.g. Jordan Reeves" value="{{ old('name') }}" required
                                                maxlength="120">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-email">Email Address</label>
                                            <input type="email" name="email" id="app-email" class="form-control"
                                                placeholder="name@example.com" value="{{ old('email') }}" required
                                                maxlength="150">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-phone">Phone Number</label>
                                            <input type="tel" name="phone" id="app-phone" class="form-control"
                                                placeholder="+91 98765 43210" value="{{ old('phone') }}" required
                                                maxlength="25">
                                            <span class="input-help">We'll call or text to confirm your visit</span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <label for="app-gender">Gender</label>
                                            <select name="gender" id="app-gender" class="form-select" required>
                                                <option value="">Select</option>
                                                @foreach (['Male', 'Female', 'Other'] as $gender)
                                                    <option value="{{ $gender }}"
                                                        {{ old('gender') == $gender ? 'selected' : '' }}>{{ $gender }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <label for="app-dob">Date of Birth</label>
                                            <input type="date" name="date_of_birth" id="app-dob"
                                                class="form-control" max="{{ now()->subDay()->toDateString() }}"
                                                value="{{ old('date_of_birth') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="input-group">
                                            <label for="app-mrn">Patient ID (MRN) <span
                                                    class="label-meta">Optional</span></label>
                                            <input type="text" name="mrn" id="app-mrn" class="form-control"
                                                placeholder="Only if you have visited us before, e.g. MRN-2026-000123"
                                                value="{{ old('mrn') }}" maxlength="20">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-department">Department</label>
                                            <select name="department_id" id="app-department" class="form-select"
                                                required>
                                                <option value="">Choose department</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}"
                                                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                                        {{ $department->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-doctor">Specialist</label>
                                            <select name="doctor_id" id="app-doctor" class="form-select"></select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-date">Preferred Date</label>
                                            <input type="date" name="preferred_date" id="app-date"
                                                class="form-control" min="{{ now()->toDateString() }}"
                                                max="{{ $maxDate }}" value="{{ old('preferred_date') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="input-group">
                                            <label>Preferred Time Slot</label>
                                            <div id="slot-message" class="input-help">
                                                Choose a specialist and a date to see free time slots.
                                            </div>
                                            <div id="slot-list" class="slot-grid"></div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="input-group">
                                            <label for="app-message">Reason for Visit <span
                                                    class="label-meta">Optional</span></label>
                                            <textarea class="form-control" name="reason" id="app-message" rows="4" maxlength="1000"
                                                placeholder="Briefly describe your symptoms or concern...">{{ old('reason') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-actions">
                                            <button type="submit" class="btn btn-primary-action">
                                                <i class="bi bi-calendar-plus"></i>
                                                <span>Send Appointment Request</span>
                                            </button>
                                            <button type="reset" class="btn btn-ghost-action">Reset Fields</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div><!-- End Appointment Form -->

                    <!-- Appointment Info -->
                    <div class="col-lg-5">
                        <aside class="info-stack">

                            {{-- Track a request --}}
                            <div class="info-panel" data-aos="fade-up" data-aos-delay="150">
                                <span class="badge-label">Already requested?</span>
                                <h4>Check Your Request</h4>
                                <p>Enter the reference number you received and your phone number.</p>

                                <form action="{{ route('site.appointment') }}" method="get" class="appointment-form">
                                    <div class="row gy-2">
                                        <div class="col-12">
                                            <input type="text" name="reference" class="form-control"
                                                placeholder="Reference e.g. REQ-000123"
                                                value="{{ request('reference') }}" required>
                                        </div>
                                        <div class="col-12">
                                            <input type="tel" name="phone" class="form-control"
                                                placeholder="Phone number used in the request"
                                                value="{{ request('phone') }}" required>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary-action">
                                                <i class="bi bi-search"></i> <span>Check Status</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                @if ($searched)
                                    <hr>
                                    @if ($tracked)
                                        <p class="mb-1">
                                            <strong>{{ $tracked->reference_no }}</strong>
                                            &mdash;
                                            <span
                                                class="badge bg-{{ $tracked->status_color }}">{{ $tracked->status }}</span>
                                        </p>
                                        <p class="mb-1">
                                            <i class="bi bi-person"></i> {{ $tracked->name }}<br>
                                            <i class="bi bi-building"></i> {{ $tracked->department?->name }}
                                            @if ($tracked->doctor)
                                                &bull; {{ $tracked->doctor->display_name }}
                                            @endif
                                        </p>

                                        @if ($tracked->status === 'Confirmed' && $tracked->appointment)
                                            <div class="alert alert-success mb-0">
                                                <i class="bi bi-calendar-check"></i>
                                                Your appointment
                                                <strong>{{ $tracked->appointment->appointment_no }}</strong>
                                                is confirmed for
                                                <strong>{{ $tracked->appointment->appointment_date->format('l, d M Y') }}</strong>
                                                at <strong>{{ $tracked->appointment->start_label }}</strong>
                                                with {{ $tracked->appointment->doctor?->display_name }}.
                                                Please arrive 10 minutes early.
                                            </div>
                                        @elseif ($tracked->status === 'Rejected')
                                            <div class="alert alert-danger mb-0">
                                                <i class="bi bi-x-circle"></i>
                                                We could not confirm this request.
                                                @if ($tracked->rejection_reason)
                                                    Reason: {{ $tracked->rejection_reason }}.
                                                @endif
                                                Please send a new request or call us.
                                            </div>
                                        @else
                                            <div class="alert alert-warning mb-0">
                                                <i class="bi bi-hourglass-split"></i>
                                                Your request for
                                                <strong>{{ $tracked->preferred_date->format('d M Y') }}</strong>
                                                @if ($tracked->preferred_time_label)
                                                    at <strong>{{ $tracked->preferred_time_label }}</strong>
                                                @endif
                                                is waiting for confirmation.
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-danger mb-0">
                                            <i class="bi bi-exclamation-circle"></i>
                                            No request found. Please check the reference number and phone number.
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <ul class="feature-list" data-aos="fade-up" data-aos-delay="250">

                                <li class="feature-row">
                                    <span class="feature-icon"><i class="bi bi-calendar-check"></i></span>
                                    <div class="feature-body">
                                        <h6>Real Available Slots</h6>
                                        <p>You only see time slots that are actually free in the doctor's schedule.</p>
                                    </div>
                                </li><!-- End Feature -->

                                <li class="feature-row">
                                    <span class="feature-icon"><i class="bi bi-stopwatch"></i></span>
                                    <div class="feature-body">
                                        <h6>Quick Review</h6>
                                        <p>Our team reviews every request and confirms it with you.</p>
                                    </div>
                                </li><!-- End Feature -->

                                <li class="feature-row">
                                    <span class="feature-icon"><i class="bi bi-shield-check"></i></span>
                                    <div class="feature-body">
                                        <h6>Trusted Specialists</h6>
                                        <p>Work with experienced doctors across many departments.</p>
                                    </div>
                                </li><!-- End Feature -->

                            </ul>

                            <div class="emergency-panel" data-aos="fade-up" data-aos-delay="300">
                                <div class="emergency-head">
                                    <span class="emergency-icon"><i class="bi bi-telephone-fill"></i></span>
                                    <span class="emergency-tag">24/7 Hotline</span>
                                </div>
                                <h6>Need Urgent Care?</h6>
                                <p>For immediate medical assistance, contact our emergency response line at any hour.</p>
                                <a href="tel:+15559114567" class="emergency-phone">+1 (555) 911-4567</a>
                            </div>

                        </aside>
                    </div><!-- End Appointment Info -->

                </div>

            </div>

        </section><!-- /Appointmnet Section -->

    </main>

    <style>
        .slot-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .slot-grid label {
            margin: 0;
            padding: 8px 14px;
            border: 1px solid #cfd6df;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            background: #fff;
            user-select: none;
        }

        .slot-grid input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .slot-grid label.selected {
            background: var(--accent-color, #1977cc);
            border-color: var(--accent-color, #1977cc);
            color: #fff;
        }
    </style>

    <script>
        (function() {
            const doctors = @json($doctors);
            const slotsUrl = @json(route('site.appointment.slots'));

            const form = document.getElementById('appointment-form');
            const deptEl = document.getElementById('app-department');
            const docEl = document.getElementById('app-doctor');
            const dateEl = document.getElementById('app-date');
            const listEl = document.getElementById('slot-list');
            const msgEl = document.getElementById('slot-message');

            let selectedTime = @json(old('preferred_time', ''));
            const oldDoctor = @json(old('doctor_id', ''));

            function fillDoctors(keep) {
                const dept = deptEl.value;
                docEl.innerHTML = '';
                docEl.appendChild(new Option(dept ? 'Any available doctor' : 'Choose a department first', ''));

                doctors.filter(d => String(d.department_id) === dept).forEach(function(d) {
                    const label = d.name + (d.fee > 0 ? ' - \u20B9' + d.fee : '');
                    docEl.appendChild(new Option(label, d.id));
                });

                if (keep) docEl.value = String(keep);
            }

            function renderSlots(slots) {
                listEl.innerHTML = '';

                slots.forEach(function(slot) {
                    const label = document.createElement('label');
                    const input = document.createElement('input');

                    input.type = 'radio';
                    input.name = 'preferred_time';
                    input.value = slot.start;
                    input.required = true;
                    input.checked = (slot.start === selectedTime);

                    function paint() {
                        listEl.querySelectorAll('label').forEach(l => l.classList.remove('selected'));
                        const checked = listEl.querySelector('input:checked');
                        if (checked) checked.parentElement.classList.add('selected');
                    }

                    input.addEventListener('change', function() {
                        selectedTime = input.value;
                        paint();
                    });

                    label.appendChild(input);
                    label.appendChild(document.createTextNode(slot.label));
                    listEl.appendChild(label);
                });

                const checked = listEl.querySelector('input:checked');
                if (checked) checked.parentElement.classList.add('selected');
            }

            function loadSlots() {
                listEl.innerHTML = '';

                if (!docEl.value) {
                    selectedTime = '';
                    msgEl.textContent = deptEl.value ?
                        'No specific doctor chosen: our team will assign the best available doctor and time.' :
                        'Choose a specialist and a date to see free time slots.';
                    return;
                }

                if (!dateEl.value) {
                    msgEl.textContent = 'Now choose a date to see free time slots.';
                    return;
                }

                msgEl.textContent = 'Loading free slots...';

                const params = new URLSearchParams({
                    doctor_id: docEl.value,
                    date: dateEl.value
                });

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
                        if (!data.slots.length) {
                            msgEl.textContent = data.message || 'No free slots on this date.';
                            return;
                        }
                        msgEl.textContent = data.slots.length + ' free slot(s). Click one to select:';
                        renderSlots(data.slots);
                    })
                    .catch(function() {
                        msgEl.textContent = 'Could not load slots. Please try again.';
                    });
            }

            deptEl.addEventListener('change', function() {
                selectedTime = '';
                fillDoctors();
                loadSlots();
            });

            docEl.addEventListener('change', function() {
                selectedTime = '';
                loadSlots();
            });

            dateEl.addEventListener('change', function() {
                selectedTime = '';
                loadSlots();
            });

            form.addEventListener('reset', function() {
                selectedTime = '';
                setTimeout(function() {
                    fillDoctors();
                    loadSlots();
                }, 0);
            });

            // first load (also after a validation error, to restore the choices)
            fillDoctors(oldDoctor);
            loadSlots();
        })();
    </script>

@endsection
