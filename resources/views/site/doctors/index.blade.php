@extends('site.layout.main')
@section('title', 'Our Doctors - MediNova Hospital')

@section('content')
<main class="main">

    <!-- Page Title & Breadcrumbs -->
    <div class="page-title light-background">
        <div class="breadcrumbs">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('site.home') }}"><i class="bi bi-house"></i> Home</a></li>
                    <li class="breadcrumb-item active current">Doctors</li>
                </ol>
            </nav>
        </div>

        <div class="title-wrapper">
            <h1>Our Medical Specialists</h1>
            <p>Meet our team of experienced, board-certified doctors and clinicians dedicated to providing compassionate, world-class healthcare.</p>
        </div>
    </div><!-- End Page Title -->

    <!-- Doctors Section -->
    <section id="doctors" class="doctors section py-5">
        <div class="container" data-aos="fade-up">

            <!-- Search & Filter Toolbar -->
            <div class="doctor-filter-box card border-0 shadow-sm rounded-4 p-4 mb-4">
                <form action="{{ url()->current() }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-semibold text-muted small"><i class="bi bi-search me-1"></i> Search Doctor</label>
                        <input type="text" name="search" class="form-control" placeholder="Search by name, qualification..." value="{{ request('search') }}">
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold text-muted small"><i class="bi bi-hospital me-1"></i> Department</label>
                        <select name="department" class="form-select">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string)request('department') === (string)$dept->id ? 'selected' : '' }}>
                                    {{ $dept->name ?? $dept->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if(!empty($specializations) && $specializations->isNotEmpty())
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold text-muted small"><i class="bi bi-heart-pulse me-1"></i> Specialization</label>
                        <select name="specialization" class="form-select">
                            <option value="">All Specializations</option>
                            @foreach($specializations as $spec)
                                <option value="{{ $spec->id }}" {{ (string)request('specialization') === (string)$spec->id ? 'selected' : '' }}>
                                    {{ $spec->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        @if(request()->hasAny(['search', 'department', 'specialization']))
                            <a href="{{ url()->current() }}" class="btn btn-outline-secondary" title="Clear Filters">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Department Quick Pills -->
                @if(!empty($departments) && $departments->isNotEmpty())
                <div class="dept-pills mt-3 pt-3 border-top d-flex flex-wrap gap-2 align-items-center">
                    <span class="small fw-bold text-muted me-2"><i class="bi bi-tags me-1"></i> Quick Filter:</span>
                    <a href="{{ url()->current() }}" class="badge rounded-pill text-decoration-none px-3 py-2 {{ !request('department') ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                        All ({{ $doctors->count() }})
                    </a>
                    @foreach($departments as $dept)
                        @php
                            $deptId = $dept->id ?? null;
                            $deptName = $dept->name ?? $dept->title;
                            $isActive = (string)request('department') === (string)$deptId;
                        @endphp
                        <a href="{{ url()->current() . '?department=' . $deptId }}" class="badge rounded-pill text-decoration-none px-3 py-2 {{ $isActive ? 'bg-primary text-white' : 'bg-light text-dark border' }}">
                            {{ $deptName }}
                        </a>
                    @endforeach
                </div>
                @endif
            </div><!-- End Search & Filter Toolbar -->

            <!-- Results Count Summary -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <p class="text-muted mb-0 small">
                    Showing <strong class="text-dark">{{ $doctors->count() }}</strong> {{ \Illuminate\Support\Str::plural('doctor', $doctors->count()) }}
                    @if(request('search')) for "<em>{{ request('search') }}</em>"@endif
                </p>
                @if(request()->hasAny(['search', 'department', 'specialization']))
                    <a href="{{ url()->current() }}" class="small text-danger text-decoration-none">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset all filters
                    </a>
                @endif
            </div>

            <!-- Doctors Grid -->
            <div class="row g-4">
                @forelse($doctors as $doctor)
                    @php
                        $isDoctorModel = $doctor instanceof \App\Models\Doctor;

                        // Display Name
                        $displayName = $isDoctorModel
                            ? ($doctor->display_name ?? ('Dr. ' . trim($doctor->first_name . ' ' . $doctor->last_name)))
                            : ($doctor->title ?? 'Doctor');

                        // Department Name
                        $deptName = $isDoctorModel
                            ? ($doctor->department?->name ?? 'General Medicine')
                            : ($doctor->subtitle ?? 'General Practice');

                        // Specializations
                        $specialtyList = $isDoctorModel && $doctor->relationLoaded('specializations') && $doctor->specializations->isNotEmpty()
                            ? $doctor->specializations->pluck('name')->implode(', ')
                            : $deptName;

                        // Photo with robust fallback
                        $photoUrl = null;
                        if ($isDoctorModel && !empty($doctor->photo)) {
                            if (str_starts_with($doctor->photo, 'http://') || str_starts_with($doctor->photo, 'https://')) {
                                $photoUrl = $doctor->photo;
                            } elseif (file_exists(public_path($doctor->photo))) {
                                $photoUrl = asset($doctor->photo);
                            } else {
                                $photoUrl = asset('storage/' . $doctor->photo);
                            }
                        } elseif (!$isDoctorModel && !empty($doctor->image)) {
                            $photoUrl = asset($doctor->image);
                        } else {
                            $avatarIndex = (($doctor->id ?? 1) % 11) + 1;
                            $photoUrl = asset('assets/site/img/health/staff-' . $avatarIndex . '.webp');
                        }

                        // Availability
                        $isAvailable = $isDoctorModel && method_exists($doctor, 'isAvailableOn')
                            ? $doctor->isAvailableOn(now())
                            : true;

                        // Featured
                        $isFeatured = $isDoctorModel ? (bool)$doctor->is_featured : false;

                        // Credentials
                        $qualification = $isDoctorModel ? $doctor->qualification : ($doctor->meta[0] ?? null);
                        $experience = $isDoctorModel ? ($doctor->experience_years ? $doctor->experience_years . ' Years Exp.' : null) : ($doctor->meta[1] ?? null);
                        $fee = $isDoctorModel && (float)$doctor->consultation_fee > 0 ? (float)$doctor->consultation_fee : null;

                        // Bio
                        $bio = $isDoctorModel ? $doctor->bio : ($doctor->description ?? '');

                        // Appointment Link
                        $appointmentUrl = route('site.appointment', $isDoctorModel ? ['doctor_id' => $doctor->id] : []);
                    @endphp

                    <div class="col-12 col-md-6 col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 6) * 50 }}">
                        <div class="doctor-profile-card card w-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative d-flex flex-column transition-all {{ $isFeatured ? 'featured-doctor' : '' }}">

                            @if($isFeatured)
                                <div class="featured-badge position-absolute top-0 end-0 m-3 z-2">
                                    <span class="badge bg-warning text-dark shadow-sm px-3 py-1 fw-bold">
                                        <i class="bi bi-star-fill text-warning-emphasis me-1"></i> Featured
                                    </span>
                                </div>
                            @endif

                            <div class="card-body p-4 d-flex flex-column">
                                <!-- Top Row: Avatar & Basic Info -->
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="doctor-avatar-wrap position-relative flex-shrink-0">
                                        <img src="{{ $photoUrl }}"
                                             alt="{{ $displayName }}"
                                             class="doctor-avatar rounded-circle object-fit-cover shadow-sm border border-3 border-white"
                                             width="75"
                                             height="75"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('assets/site/img/health/staff-1.webp') }}';">
                                        <span class="availability-dot position-absolute bottom-0 end-0 rounded-circle border border-2 border-white {{ $isAvailable ? 'bg-success' : 'bg-secondary' }}"
                                              title="{{ $isAvailable ? 'Available Today' : 'Not Scheduled Today' }}"></span>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="h5 fw-bold mb-1 text-truncate text-dark" title="{{ $displayName }}">
                                            {{ $displayName }}
                                        </h3>
                                        <p class="mb-1 text-primary fw-semibold small text-truncate" title="{{ $specialtyList }}">
                                            <i class="bi bi-heart-pulse-fill me-1"></i> {{ $specialtyList }}
                                        </p>
                                        <span class="badge bg-light text-secondary border px-2 py-1 small">
                                            <i class="bi bi-building me-1"></i> {{ $deptName }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Key Meta Tags (Qualification, Experience, Fee) -->
                                <div class="doctor-meta-chips d-flex flex-wrap gap-2 mb-3 py-2 px-3 bg-light rounded-3 small">
                                    @if($qualification)
                                        <span class="text-muted d-inline-flex align-items-center" title="Qualification">
                                            <i class="bi bi-mortarboard-fill text-primary me-1"></i>
                                            <strong class="text-dark">{{ $qualification }}</strong>
                                        </span>
                                    @endif

                                    @if($experience)
                                        <span class="text-muted d-inline-flex align-items-center" title="Experience">
                                            <i class="bi bi-briefcase-fill text-primary me-1"></i>
                                            <strong class="text-dark">{{ $experience }}</strong>
                                        </span>
                                    @endif

                                    @if($fee)
                                        <span class="text-muted d-inline-flex align-items-center" title="Consultation Fee">
                                            <i class="bi bi-cash-stack text-success me-1"></i>
                                            <strong class="text-dark">&#8377;{{ number_format($fee, 0) }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- Bio / Overview -->
                                @if(!empty($bio))
                                    <p class="card-text text-muted small flex-grow-1 mb-3 line-clamp-3" style="min-height: 48px;">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($bio), 125) }}
                                    </p>
                                @else
                                    <p class="card-text text-muted small flex-grow-1 mb-3 fst-italic" style="min-height: 48px;">
                                        Comprehensive care and specialized clinical consultations in {{ $deptName }}.
                                    </p>
                                @endif

                                <!-- Today's Availability Indicator -->
                                <div class="availability-status mb-3 small d-flex align-items-center justify-content-between">
                                    <span class="d-inline-flex align-items-center gap-1 {{ $isAvailable ? 'text-success fw-semibold' : 'text-muted' }}">
                                        <i class="bi {{ $isAvailable ? 'bi-check-circle-fill text-success' : 'bi-clock-history' }}"></i>
                                        {{ $isAvailable ? 'Available Today' : 'Schedule in advance' }}
                                    </span>
                                    @if($isDoctorModel && !empty($doctor->doctor_code))
                                        <span class="text-muted" style="font-size: 0.75rem;">{{ $doctor->doctor_code }}</span>
                                    @endif
                                </div>

                                <!-- Card Footer: Action Button -->
                                <div class="mt-auto pt-2 border-top">
                                    <a href="{{ $appointmentUrl }}" class="btn btn-primary w-100 fw-semibold rounded-3 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                                        <i class="bi bi-calendar2-check"></i> Book Appointment
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-5 text-center">
                        <div class="card border-0 shadow-sm rounded-4 p-5 mx-auto" style="max-width: 550px;">
                            <div class="mb-3">
                                <i class="bi bi-person-x text-muted" style="font-size: 4rem;"></i>
                            </div>
                            <h3 class="h4 fw-bold text-dark">No Doctors Found</h3>
                            <p class="text-muted mb-4">
                                @if(request()->hasAny(['search', 'department', 'specialization']))
                                    We couldn't find any medical specialists matching your current search criteria. Try adjusting or clearing your filters.
                                @else
                                    Doctor profiles are currently being updated by the hospital administration. Please check back shortly or book directly.
                                @endif
                            </p>
                            <div class="d-flex justify-content-center gap-2">
                                @if(request()->hasAny(['search', 'department', 'specialization']))
                                    <a href="{{ url()->current() }}" class="btn btn-primary fw-semibold px-4">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> View All Doctors
                                    </a>
                                @endif
                                <a href="{{ route('site.appointment') }}" class="btn btn-outline-primary fw-semibold px-4">
                                    <i class="bi bi-calendar2-plus me-1"></i> Request Appointment
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div><!-- End Doctors Grid -->

            <!-- Bottom CTA Banner -->
            <div class="card border-0 bg-primary text-white rounded-4 p-4 p-md-5 mt-5 shadow-sm" data-aos="fade-up">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-md-8">
                        <span class="badge bg-white text-primary mb-2 px-3 py-1 fw-bold">Need Immediate Consultation?</span>
                        <h2 class="h3 fw-bold mb-2 text-white">Can't Find the Right Medical Specialist?</h2>
                        <p class="mb-0 text-white-50">Our patient help desk is available to assist you in selecting the right doctor based on your medical symptoms and health requirements.</p>
                    </div>
                    <div class="col-12 col-md-4 text-md-end">
                        <a href="{{ route('site.contact') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3 me-2">
                            <i class="bi bi-telephone-fill me-1"></i> Contact Desk
                        </a>
                        <a href="{{ route('site.appointment') }}" class="btn btn-outline-light fw-bold px-4 py-2 rounded-3">
                            <i class="bi bi-calendar2-week me-1"></i> Book Now
                        </a>
                    </div>
                </div>
            </div><!-- End CTA Banner -->

        </div>
    </section>
</main>

<style>
/* Scoped Doctor Directory Enhancements */
.doctor-profile-card {
    background: var(--surface-color, #ffffff);
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
}
.doctor-profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1) !important;
    border-color: var(--accent-color, #0ea5e9) !important;
}
.doctor-profile-card.featured-doctor {
    border: 1.5px solid #f59e0b !important;
}
.doctor-avatar-wrap {
    width: 75px;
    height: 75px;
}
.doctor-avatar {
    width: 75px;
    height: 75px;
    object-fit: cover;
    background-color: #f1f5f9;
}
.availability-dot {
    width: 14px;
    height: 14px;
}
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.doctor-meta-chips span {
    font-size: 0.82rem;
}
.dept-pills .badge {
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.2s ease;
}
.dept-pills .badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
}
</style>
@endsection
