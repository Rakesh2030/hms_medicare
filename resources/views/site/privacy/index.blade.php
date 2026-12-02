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
                        <li class="breadcrumb-item active current">Privacy</li>
                    </ol>
                </nav>
            </div>

            <div class="title-wrapper">
                <h1>Privacy</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis,
                    pulvinar dapibus leo.</p>
            </div>
        </div><!-- End Page Title -->

        <!-- Privacy Section -->
        <section id="privacy" class="privacy section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Header -->
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="policy-header" data-aos="fade-up" data-aos-delay="100">
                            <span class="effective-badge">Effective Date: March 15, 2026</span>
                            <h1>Privacy Policy</h1>
                            <p class="lead-text">Discover how we handle, safeguard, and manage your personal data throughout
                                your experience with our platform and services.</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Navigation -->
                <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-lg-10">
                        <div class="quick-nav">
                            <div class="row g-3 justify-content-center">
                                <div class="col-auto">
                                    <a href="#" class="nav-pill"><i class="bi bi-info-circle"></i> Overview</a>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="nav-pill"><i class="bi bi-database"></i> Data Collection</a>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="nav-pill"><i class="bi bi-gear"></i> Data Usage</a>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="nav-pill"><i class="bi bi-share"></i> Sharing</a>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="nav-pill"><i class="bi bi-shield-lock"></i> Security</a>
                                </div>
                                <div class="col-auto">
                                    <a href="#" class="nav-pill"><i class="bi bi-person-check"></i> Your Rights</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Policy Content -->
                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        <!-- Section 1 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-number">01</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-info-circle"></i></div>
                                <h2>Overview</h2>
                                <p>Utilizing our platform means entrusting us with your data. We recognize this
                                    responsibility and are committed to ensuring your information remains protected and
                                    under your control at all times.</p>
                                <p>Curabitur aliquet quam id dui posuere blandit. Vivamus magna justo, lacinia eget
                                    consectetur sed, convallis at tellus. Nulla porttitor accumsan tincidunt.</p>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Section 2 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="150">
                            <div class="card-number">02</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-database"></i></div>
                                <h2>Data We Gather</h2>
                                <p>We gather data to deliver enhanced experiences to every user. Below are the categories of
                                    data we may process:</p>

                                <div class="row g-4 mt-2">
                                    <div class="col-md-6">
                                        <div class="sub-card">
                                            <h3><i class="bi bi-person-lines-fill"></i> Data You Share</h3>
                                            <p>Upon registration or service usage, you supply personal details including:
                                            </p>
                                            <ul>
                                                <li>Full name and contact details</li>
                                                <li>Login credentials and authentication data</li>
                                                <li>Billing and payment details where applicable</li>
                                                <li>Notification and communication settings</li>
                                            </ul>
                                        </div>
                                    </div><!-- End Sub Card -->
                                    <div class="col-md-6">
                                        <div class="sub-card">
                                            <h3><i class="bi bi-cpu"></i> Automated Collection</h3>
                                            <p>Certain data is gathered automatically during your platform interactions:</p>
                                            <ul>
                                                <li>Hardware specifications and unique identifiers</li>
                                                <li>Activity logs and engagement metrics</li>
                                                <li>Geographic data when permissions are granted</li>
                                                <li>Browser configuration and language settings</li>
                                            </ul>
                                        </div>
                                    </div><!-- End Sub Card -->
                                </div>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Section 3 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-number">03</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-gear"></i></div>
                                <h2>How Your Data Is Applied</h2>
                                <p>The data we process serves to deliver, sustain, and enhance our platform. Your
                                    information enables us to:</p>
                                <div class="usage-grid">
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span>Customize and deliver tailored experiences</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span>Handle transactions and dispatch confirmations</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span>Distribute alerts and platform announcements</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span>Uphold security measures and confirm identities</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span>Evaluate and optimize platform performance</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Section 4 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="150">
                            <div class="card-number">04</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-share"></i></div>
                                <h2>Sharing and Disclosure Practices</h2>
                                <p>Personal data is not distributed to external companies, organizations, or individuals
                                    except under these circumstances:</p>

                                <div class="row g-4 mt-2">
                                    <div class="col-md-6">
                                        <div class="sub-card">
                                            <h3><i class="bi bi-hand-thumbs-up"></i> With Your Authorization</h3>
                                            <p>Donec sollicitudin molestie malesuada. Praesent sapien massa, convallis a
                                                pellentesque nec, egestas non nisi. We share data externally only when you
                                                grant explicit permission.</p>
                                        </div>
                                    </div><!-- End Sub Card -->
                                    <div class="col-md-6">
                                        <div class="sub-card">
                                            <h3><i class="bi bi-building"></i> For Compliance Purposes</h3>
                                            <p>Data may be disclosed when reasonably necessary to:</p>
                                            <ul>
                                                <li>Comply with applicable regulations or legal proceedings</li>
                                                <li>Uphold our Terms of Use agreements</li>
                                                <li>Identify, mitigate, or resolve security threats</li>
                                                <li>Safeguard the rights and property of our users</li>
                                            </ul>
                                        </div>
                                    </div><!-- End Sub Card -->
                                </div>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Section 5 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-number">05</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-shield-lock"></i></div>
                                <h2>Information Protection</h2>
                                <p>We implement rigorous measures to defend against unauthorized access, modification,
                                    exposure, or destruction of stored data:</p>
                                <div class="usage-grid">
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-lock-fill"></i>
                                                <span>End-to-end SSL encryption across all services</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-clipboard-check"></i>
                                                <span>Periodic audits of data handling and storage protocols</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-people"></i>
                                                <span>Restricted data access limited to authorized personnel</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Section 6 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="150">
                            <div class="card-number">06</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-person-check"></i></div>
                                <h2>Your Data Rights</h2>
                                <p>You maintain specific entitlements concerning your personal information, such as:</p>
                                <div class="usage-grid">
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-eye"></i>
                                                <span>Right to view and retrieve your stored data</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Right to amend any inaccurate records</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-trash3"></i>
                                                <span>Right to request complete data removal</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="usage-item">
                                                <i class="bi bi-slash-circle"></i>
                                                <span>Right to limit or contest data processing</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Section 7 -->
                        <div class="policy-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="card-number">07</div>
                            <div class="card-body-content">
                                <div class="card-icon"><i class="bi bi-arrow-repeat"></i></div>
                                <h2>Policy Revisions</h2>
                                <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae.
                                    This policy may be revised periodically. Any modifications will be published on this
                                    page along with an updated effective date.</p>
                                <p>Continued use of our platform following any revisions indicates your acceptance of the
                                    updated terms and conditions outlined herein.</p>
                            </div>
                        </div><!-- End Policy Card -->

                        <!-- Contact Section -->
                        <div class="contact-banner" data-aos="zoom-in" data-aos-delay="100">
                            <div class="row align-items-center">
                                <div class="col-lg-7">
                                    <h2>Have Questions?</h2>
                                    <p>For inquiries regarding this policy or our data practices, reach out to our team.</p>
                                </div>
                                <div class="col-lg-5">
                                    <div class="contact-info-items">
                                        <div class="info-item">
                                            <i class="bi bi-envelope"></i>
                                            <span><a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                    data-cfemail="4622273227363429322325322f292806233e272b362a236825292b">[email&#160;protected]</a></span>
                                        </div>
                                        <div class="info-item">
                                            <i class="bi bi-geo-alt"></i>
                                            <span>2847 Oakwood Drive, Portland, OR 97205</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Contact Banner -->

                    </div>
                </div>

            </div>

        </section><!-- /Privacy Section -->

    </main>

@endsection
