@extends('site.layout.main')
@section('title', 'about medinova')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="breadcrumbs">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#"><i class="bi bi-house"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Category</a></li>
                        <li class="breadcrumb-item active current">About</li>
                    </ol>
                </nav>
            </div>

            <div class="title-wrapper">
                <h1>About Us</h1>
            </div>
        </div>

        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="intro-block">
                    <div class="row align-items-end g-4">
                        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                            <span class="eyebrow-label">About Our Practice</span>
                            <h2>Modern healthcare built around every patient.</h2>
                        </div>
                        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="150">
                            <p class="intro-paragraph">Sed ut perspiciatis unde omnis iste natus error sit voluptatem
                                accusantium doloremque laudantium. Our clinical teams pair evidence-based protocols with
                                attentive, person-first service.</p>
                        </div>
                    </div>
                </div>

                <div class="feature-board">
                    <div class="row g-4">
                        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                            <div class="media-card">
                                <img src="{{ asset('assets/site/img/health/facilities-3.webp') }}" class="img-fluid"
                                    alt="Medical facility" loading="lazy">
                                <div class="media-overlay">
                                    <span class="badge-pill">Accredited Facility</span>
                                    <h4>Quibusdam et aut officiis debitis</h4>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-6">
                                    <div class="thumb-card">
                                        <img src="{{ asset('assets/site/img/health/staff-12.webp') }}" class="img-fluid"
                                            alt="Medical team" loading="lazy">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="thumb-card">
                                        <img src="{{ asset('assets/site/img/health/consultation-4.webp') }}"
                                            class="img-fluid" alt="Patient consultation" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="150">
                            <div class="info-card">
                                <div class="info-card-header">
                                    <span class="eyebrow-label">Performance</span>
                                    <h3>A trusted partner in care delivery</h3>
                                    <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium
                                        voluptatum deleniti atque corrupti.</p>
                                </div>

                                <div class="metric-list">
                                    <div class="metric-row">
                                        <div class="metric-value">
                                            <span data-purecounter-start="0" data-purecounter-end="24500"
                                                data-purecounter-duration="0" class="purecounter">24500</span>
                                        </div>
                                        <div class="metric-detail">
                                            <h5>Treatments Delivered</h5>
                                            <p>Across primary and specialty programs</p>
                                        </div>
                                    </div>

                                    <div class="metric-row">
                                        <div class="metric-value">
                                            <span data-purecounter-start="0" data-purecounter-end="97"
                                                data-purecounter-duration="0" class="purecounter">97</span><span
                                                class="unit">%</span>
                                        </div>
                                        <div class="metric-detail">
                                            <h5>Recommendation Rate</h5>
                                            <p>From verified post-visit surveys</p>
                                        </div>
                                    </div>

                                    <div class="metric-row">
                                        <div class="metric-value">
                                            <span data-purecounter-start="0" data-purecounter-end="120"
                                                data-purecounter-duration="0" class="purecounter">120</span><span
                                                class="unit">+</span>
                                        </div>
                                        <div class="metric-detail">
                                            <h5>Board-Certified Clinicians</h5>
                                            <p>Working across thirty-two specialties</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pillar-block">
                    <div class="row g-4">
                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="pillar-card">
                                <div class="pillar-head">
                                    <div class="pillar-icon"><i class="bi bi-heart"></i></div>
                                    <span class="badge-pill">Mission</span>
                                </div>
                                <h4>Care that begins with listening</h4>
                                <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit
                                    anim id est laborum sed do.</p>
                            </div>
                        </div>

                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="150">
                            <div class="pillar-card">
                                <div class="pillar-head">
                                    <div class="pillar-icon"><i class="bi bi-eye"></i></div>
                                    <span class="badge-pill">Vision</span>
                                </div>
                                <h4>Setting a new regional standard</h4>
                                <p>Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae
                                    consequatur, vel illum.</p>
                            </div>
                        </div>

                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="pillar-card">
                                <div class="pillar-head">
                                    <div class="pillar-icon"><i class="bi bi-star"></i></div>
                                    <span class="badge-pill">Promise</span>
                                </div>
                                <h4>Dignity, comfort, and clarity</h4>
                                <p>Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia
                                    consequuntur magni dolores.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="specialty-block">
                    <div class="row align-items-end g-3 specialty-heading" data-aos="fade-up" data-aos-delay="100">
                        <div class="col-lg-7">
                            <span class="eyebrow-label">Departments</span>
                            <h3>Specialties working in concert</h3>
                        </div>
                        <div class="col-lg-5">
                            <p class="block-description">Multidisciplinary teams collaborate so every diagnosis benefits
                                from the right expertise at the right moment.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="100">
                            <div class="specialty-card">
                                <i class="bi bi-activity"></i>
                                <span>Cardiology</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="150">
                            <div class="specialty-card">
                                <i class="bi bi-brain"></i>
                                <span>Neurology</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="200">
                            <div class="specialty-card">
                                <i class="bi bi-person-hearts"></i>
                                <span>Pediatrics</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="250">
                            <div class="specialty-card">
                                <i class="bi bi-scissors"></i>
                                <span>Surgery</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="300">
                            <div class="specialty-card">
                                <i class="bi bi-file-medical"></i>
                                <span>Oncology</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" data-aos-delay="350">
                            <div class="specialty-card">
                                <i class="bi bi-clipboard2-pulse"></i>
                                <span>Emergency</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="trust-block" data-aos="fade-up" data-aos-delay="100">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-3">
                            <span class="eyebrow-label">Accreditations</span>
                            <h4>Audited by independent review boards</h4>
                        </div>
                        <div class="col-lg-9">
                            <div class="logo-grid">
                                <div class="logo-tile">
                                    <img src="{{ asset('assets/site/img/clients/clients-6.webp') }}" class="img-fluid"
                                        alt="Healthcare accreditation" loading="lazy">
                                </div>
                                <div class="logo-tile">
                                    <img src="{{ asset('assets/site/img/clients/clients-7.webp') }}" class="img-fluid"
                                        alt="Medical certification" loading="lazy">
                                </div>
                                <div class="logo-tile">
                                    <img src="{{ asset('assets/site/img/clients/clients-8.webp') }}" class="img-fluid"
                                        alt="Quality assurance" loading="lazy">
                                </div>
                                <div class="logo-tile">
                                    <img src="{{ asset('assets/site/img/clients/clients-9.webp') }}" class="img-fluid"
                                        alt="Healthcare excellence" loading="lazy">
                                </div>
                                <div class="logo-tile">
                                    <img src="{{ asset('assets/site/img/clients/clients-10.webp') }}" class="img-fluid"
                                        alt="Medical standards" loading="lazy">
                                </div>
                                <div class="logo-tile">
                                    <img src="{{ asset('assets/site/img/clients/clients-11.webp') }}" class="img-fluid"
                                        alt="Healthcare certification" loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>

    </main>
@endsection
