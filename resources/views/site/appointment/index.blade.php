@extends('site.layout.main')
@section('title', 'medinova departments')
@section('content')


    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="breadcrumbs">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Category</a></li>
                        <li class="breadcrumb-item active current">Appointment</li>
                    </ol>
                </nav>
            </div>

            <div class="title-wrapper">
                <h1>Appointment</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis,
                    pulvinar dapibus leo.</p>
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
                                <p>Get instant booking details delivered straight to your inbox or mobile device.</p>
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
                                <p class="form-card-desc">Fill out the details below and our team will confirm your
                                    appointment within 15 minutes.</p>
                            </div>

                            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                            <form action="{{ route('site.appointment.store') }}" method="post" class="appointment-form">
                                @csrf
                                <div class="row gy-3">

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-name">Full Name</label>
                                            <input type="text" name="name" id="app-name" class="form-control"
                                                placeholder="e.g. Jordan Reeves" required="">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-email">Email Address</label>
                                            <input type="email" name="email" id="app-email" class="form-control"
                                                placeholder="name@example.com" required="">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-phone">Phone Number</label>
                                            <input type="tel" name="phone" id="app-phone" class="form-control"
                                                placeholder="+1 (555) 000-0000" required="">
                                            <span class="input-help">We'll text appointment reminders</span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-date">Preferred Date</label>
                                            <input type="date" name="date" id="app-date" class="form-control"
                                                required="">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-department">Department</label>
                                            <select name="department" id="app-department" class="form-select"
                                                required="">
                                                <option value="">Choose department</option>
                                                @foreach($departments as $department)<option value="{{ $department->title }}">{{ $department->title }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="app-doctor">Specialist</label>
                                            <select name="doctor" id="app-doctor" class="form-select" required="">
                                                <option value="">Choose specialist</option>
                                                @foreach($doctors as $doctor)<option value="{{ $doctor->title }}">{{ $doctor->title }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="input-group">
                                            <label for="app-message">Reason for Visit <span
                                                    class="label-meta">Optional</span></label>
                                            <textarea class="form-control" name="message" id="app-message" rows="4"
                                                placeholder="Briefly describe your symptoms or concern..."></textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="loading">Loading</div>
                                        <div class="error-message"></div>
                                        <div class="sent-message">Your appointment request has been sent successfully. We
                                            will contact you shortly!</div>

                                        <div class="form-actions">
                                            <button type="submit" class="btn btn-primary-action">
                                                <i class="bi bi-calendar-plus"></i>
                                                <span>Confirm Appointment</span>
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

                            <div class="info-panel" data-aos="fade-up" data-aos-delay="200">
                                <span class="badge-label">About Booking</span>
                                <h4>Quick &amp; Easy Online Booking</h4>
                                <p>Reserve your consultation in just a few simple steps. Our certified professionals are
                                    ready to deliver care tailored to you.</p>
                            </div>

                            <ul class="feature-list" data-aos="fade-up" data-aos-delay="250">

                                <li class="feature-row">
                                    <span class="feature-icon"><i class="bi bi-calendar-check"></i></span>
                                    <div class="feature-body">
                                        <h6>Flexible Scheduling</h6>
                                        <p>Pick from multiple slots that fit comfortably with your daily routine.</p>
                                    </div>
                                </li><!-- End Feature -->

                                <li class="feature-row">
                                    <span class="feature-icon"><i class="bi bi-stopwatch"></i></span>
                                    <div class="feature-body">
                                        <h6>Rapid Response</h6>
                                        <p>Receive confirmation in under 15 minutes after submitting your form.</p>
                                    </div>
                                </li><!-- End Feature -->

                                <li class="feature-row">
                                    <span class="feature-icon"><i class="bi bi-shield-check"></i></span>
                                    <div class="feature-body">
                                        <h6>Trusted Specialists</h6>
                                        <p>Work with board-certified doctors across more than fifteen disciplines.</p>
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

@endsection
