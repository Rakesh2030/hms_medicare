<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title', 'MediCare')</title>

    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicons -->
    <link href="{{ asset('assets/site/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/site/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/site/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/vendors/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/vendors/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/vendors/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/vendors/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets/site/css/main.css') }}" rel="stylesheet">

    <!-- =======================================================
        Template Name: MediCare
        Template URL: https://bootstrapmade.com/medicare-bootstrap-template/
        Updated: Apr 28 2026 with Bootstrap v5.3.8
        Author: BootstrapMade.com
        License: https://bootstrapmade.com/license/
    ======================================================== -->
</head>

<body class="index-page">

    <!-- Header -->
    <header id="header" class="header d-flex align-items-center fixed-top">

        <div
            class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto me-xl-0">

                <!-- Uncomment below if you want to use an image logo -->
                <!-- <img src="{{ asset('assets/site/img/logo.webp') }}" alt="MediCare Logo"> -->

                @if($siteSettings?->logo_image)<img src="{{ asset($siteSettings->logo_image) }}" alt="{{ $siteSettings->name }}">@else<i class="bi bi-heart-pulse"></i>@endif
                <h1 class="sitename">{{ $siteSettings?->name ?: 'MediCare' }}</h1>

            </a>

            <!-- Navigation -->
            <nav id="navmenu" class="navmenu">
                <ul>
                    {{-- Home --}}
                    <li>
                        <a href="{{ url('/') }}">Home</a>
                    </li>

                    {{-- About --}}
                    <li>
                        <a href="{{ url('/medinova/about') }}">About</a>
                    </li>

                    {{-- Departments --}}
                    <li>
                        <a href="{{ url('/medinova/departments') }}">Departments</a>
                    </li>

                    {{-- Services --}}
                    <li>
                        <a href="{{ url('/medinova/services') }}">Services</a>
                    </li>

                    {{-- Doctors --}}
                    <li>
                        <a href="{{ url('/medinova/doctors') }}">Doctors</a>
                    </li>

                    {{-- More Pages Dropdown --}}
                    <li class="dropdown">
                        <a href="#">
                            <span>More</span>
                            <i class="bi bi-chevron-down toggle-dropdown"></i>
                        </a>

                        <ul>
                            <li>
                                <a href="{{ url('/medinova/appointment') }}">Appointment</a>
                            </li>

                            <li>
                                <a href="{{ url('/medinova/testimonial') }}">Testimonials</a>
                            </li>

                            <li>
                                <a href="{{ url('/medinova/faq') }}">Frequently Asked Questions</a>
                            </li>

                            <li>
                                <a href="{{ url('/medinova/gallery') }}">Gallery</a>
                            </li>

                            <li>
                                <a href="{{ url('/medinova/terms') }}">Terms</a>
                            </li>

                            <li>
                                <a href="{{ url('/medinova/privacy') }}">Privacy</a>
                            </li>
                        </ul>
                    </li>

                    {{-- Contact --}}
                    <li>
                        <a href="{{ url('/medinova/contact') }}">Contact</a>
                    </li>
                </ul>

                {{-- Mobile Navigation Toggle --}}
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            {{-- Appointment Button / Patient Auth --}}
            @auth
                {{-- Logged-in patient: show name dropdown --}}
                <div class="dropdown" style="margin-left: 10px;">
                    <a class="btn-getstarted dropdown-toggle d-flex align-items-center gap-1"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                       style="padding-right: 1.1rem;">
                        <i class="bi bi-person-circle"></i>
                        <span class="d-none d-sm-inline">{{ Str::limit(auth()->user()->name, 14) }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li>
                            <a class="dropdown-item" href="{{ route('patient.settings') }}">
                                <i class="bi bi-gear me-2 text-primary"></i>My Settings
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('site.appointment') }}">
                                <i class="bi bi-calendar-plus me-2 text-primary"></i>Book Appointment
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('patient.logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                {{-- Guest: Appointment button + Login link --}}
                <a class="btn-getstarted" href="{{ route('patient.login') }}">
                    <i class="bi bi-person me-1"></i>Login
                </a>
            @endauth

        </div>

    </header>
