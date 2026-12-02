@extends('site.layout.main')
@section('title', 'Our Services')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="breadcrumbs">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="bi bi-house"></i> Home</a></li>
                        <li class="breadcrumb-item active current">Services</li>
                    </ol>
                </nav>
            </div>
            <div class="title-wrapper">
                <h1>Our Services</h1>
                <p>Comprehensive healthcare services for every stage of life.</p>
            </div>
        </div>

        <!-- Services Section -->
        <section class="services section" style="padding: 60px 0;">
            <div class="container">

                @php
                    $grouped = $services->groupBy('category');
                @endphp

                @if ($services->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-clipboard2-pulse" style="font-size: 3rem; color:#ccc;"></i>
                        <p class="mt-3 text-muted">Services will be listed here shortly.</p>
                    </div>
                @else
                    @foreach ($grouped as $category => $items)
                        <!-- Category Heading -->
                        <div class="row mb-2 mt-4">
                            <div class="col-12">
                                <h4 class="fw-semibold border-bottom pb-2">
                                    <i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>
                                    {{ $category }}
                                </h4>
                            </div>
                        </div>

                        <div class="row g-4 mb-3">
                            @foreach ($items as $service)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body d-flex flex-column p-4">

                                            <!-- Icon by category -->
                                            <div class="mb-3">
                                                @php
                                                    $icons = [
                                                        'Consultation' => 'bi-person-check',
                                                        'Procedure' => 'bi-scissors',
                                                        'Diagnostic' => 'bi-activity',
                                                        'Laboratory' => 'bi-eyedropper',
                                                        'Radiology' => 'bi-broadcast',
                                                        'Room Charges' => 'bi-hospital',
                                                        'Pharmacy' => 'bi-capsule',
                                                        'Other' => 'bi-grid',
                                                    ];
                                                    $icon = $icons[$service->category] ?? 'bi-plus-circle';
                                                @endphp
                                                <span
                                                    style="
                                            display:inline-flex;
                                            align-items:center;
                                            justify-content:center;
                                            width:52px; height:52px;
                                            border-radius:12px;
                                            background:rgba(13,110,253,.1);">
                                                    <i class="bi {{ $icon }}"
                                                        style="font-size:1.5rem;color:#0d6efd;"></i>
                                                </span>
                                            </div>

                                            <h5 class="card-title fw-semibold mb-1">{{ $service->name }}</h5>

                                            @if ($service->department)
                                                <small class="text-muted mb-2">
                                                    <i class="bi bi-building me-1"></i>{{ $service->department->name }}
                                                </small>
                                            @endif

                                            @if ($service->description)
                                                <p class="card-text text-muted small flex-grow-1">
                                                    {{ Str::limit($service->description, 100) }}
                                                </p>
                                            @else
                                                <p class="card-text text-muted small flex-grow-1">
                                                    Professional {{ strtolower($service->category) }} service
                                                    provided by our experienced medical team.
                                                </p>
                                            @endif

                                            <div class="mt-3 d-flex align-items-center justify-content-between">
                                                <span class="fw-bold text-primary" style="font-size:1.1rem;">
                                                    ₹{{ number_format($service->price, 2) }}
                                                </span>
                                                <a href="{{ route('site.appointment') }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Book Now <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                    <!-- CTA Banner -->
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="p-4 rounded text-white text-center"
                                style="background: linear-gradient(135deg,#0d6efd,#0a58ca);">
                                <h4 class="fw-bold mb-2">Need a consultation?</h4>
                                <p class="mb-3 opacity-75">
                                    Our specialists are available 7 days a week. Book your appointment online in minutes.
                                </p>
                                <a href="{{ route('site.appointment') }}" class="btn btn-light fw-semibold px-4">
                                    Book an Appointment
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </section>

    </main>
@endsection
