@extends('site.layout.main')
@section('title', 'MediNova')

@section('content')
    @php
        $img = fn($path) => \App\Support\HomePage::image($path);
        $tel = fn($phone) => \App\Support\HomePage::tel($phone);
        $ic = fn($icon, $fallback = 'bi-circle') => \App\Support\HomePage::icon($icon, $fallback);
    @endphp

    <main class="main">

        {{-- ====================================================== HERO ====================================================== --}}
        @if ($sections['hero']['visible'])
            @php $h = $sections['hero']['content']; @endphp

            <section id="hero" class="hero section">

                <div class="hero-slider swiper init-swiper">
                    <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 800,
            "effect": "fade",
            "fadeEffect": {
              "crossFade": true
            },
            "autoplay": {
              "delay": 6000
            },
            "slidesPerView": 1
          }
        </script>
                    <div class="swiper-wrapper">
                        @foreach ($h['slides'] as $slide)
                            <div class="swiper-slide" style="background-image: url('{{ $img($slide['image']) }}');"></div>
                        @endforeach
                    </div>
                    <div class="slide-overlay"></div>
                </div><!-- End Hero Slider Background -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">
                    <div class="row align-items-center g-5">

                        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="150">
                            <div class="hero-content">
                                @if ($h['badge'])
                                    <span class="hero-badge">
                                        <span class="badge-dot"></span>
                                        {{ $h['badge'] }}
                                    </span>
                                @endif

                                <h1 class="hero-headline">{{ $h['headline'] }}</h1>
                                <p class="hero-subtext">{{ $h['subtext'] }}</p>

                                <div class="action-row">
                                    @if ($h['primary_button_text'])
                                        <a href="{{ $h['primary_button_url'] ?: '#' }}"
                                            class="btn btn-solid">{{ $h['primary_button_text'] }}</a>
                                    @endif
                                    @if ($h['video_button_text'] && $h['video_url'])
                                        <a href="{{ $h['video_url'] }}" class="btn btn-outline glightbox">
                                            <i class="bi bi-play-circle"></i>
                                            <span>{{ $h['video_button_text'] }}</span>
                                        </a>
                                    @endif
                                </div>

                                @if (count($h['quick_links']))
                                    <ul class="meta-row">
                                        @foreach ($h['quick_links'] as $link)
                                            <li>
                                                <a href="{{ $link['url'] ?: '#' }}" class="meta-link">
                                                    <i class="{{ $ic($link['icon']) }}"></i>
                                                    <span>{{ $link['text'] }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div><!-- End Hero Content -->

                        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="250">
                            <div class="info-stack">

                                <div class="info-card emergency-card">
                                    <div class="card-icon">
                                        <i class="bi bi-telephone-fill"></i>
                                    </div>
                                    <div class="card-meta">
                                        <span class="card-label">{{ $h['emergency_label'] }}</span>
                                        <span class="card-value">{{ $h['emergency_phone'] }}</span>
                                    </div>
                                    <a href="{{ $tel($h['emergency_phone']) }}" class="card-action" aria-label="Call now">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                </div><!-- End Emergency Card -->

                                @if (count($h['stats']))
                                    <div class="info-card stats-card">
                                        @foreach ($h['stats'] as $stat)
                                            @if (!$loop->first)
                                                <div class="stat-divider"></div>
                                            @endif
                                            <div class="stat-cell">
                                                <span class="stat-number">{{ $stat['value'] }}</span>
                                                <span class="stat-label">{{ $stat['label'] }}</span>
                                            </div>
                                        @endforeach
                                    </div><!-- End Stats Card -->
                                @endif

                                @if ($h['review_quote'])
                                    <div class="info-card review-card">
                                        <div class="review-header">
                                            <div class="review-rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i
                                                        class="bi {{ $i <= (int) $h['review_stars'] ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="review-score">{{ $h['review_score'] }}</span>
                                        </div>
                                        <p class="review-quote">"{{ $h['review_quote'] }}"</p>
                                        <div class="review-author">
                                            @if ($h['review_author_image'])
                                                <span class="author-avatar">
                                                    <img src="{{ $img($h['review_author_image']) }}"
                                                        alt="{{ $h['review_author_name'] }}" loading="lazy">
                                                </span>
                                            @endif
                                            <div class="author-info">
                                                <span class="author-name">{{ $h['review_author_name'] }}</span>
                                                <span class="author-role">{{ $h['review_author_role'] }}</span>
                                            </div>
                                        </div>
                                    </div><!-- End Review Card -->
                                @endif

                            </div>
                        </div><!-- End Info Stack -->

                    </div>

                    @if (count($h['metrics']))
                        <div class="metrics-bar" data-aos="fade-up" data-aos-delay="300">
                            @foreach ($h['metrics'] as $metric)
                                <div class="metric-item">
                                    <div class="metric-icon">
                                        <i class="{{ $ic($metric['icon']) }}"></i>
                                    </div>
                                    <div class="metric-text">
                                        <span class="metric-number">{{ $metric['number'] }}</span>
                                        <span class="metric-label">{{ $metric['label'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div><!-- End Metrics Bar -->
                    @endif

                </div>

            </section><!-- /Hero Section -->
        @endif


        {{-- ====================================================== ABOUT ====================================================== --}}
        @if ($sections['about']['visible'])
            @php $a = $sections['about']['content']; @endphp

            <section id="home-about" class="home-about section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row align-items-center mb-5 gy-4">
                        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="100">
                            @if ($a['eyebrow'])
                                <span class="eyebrow-badge">
                                    <i class="bi bi-shield-check"></i>
                                    {{ $a['eyebrow'] }}
                                </span>
                            @endif
                            <h2 class="display-heading">{{ $a['heading'] }}</h2>
                        </div>
                        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="150">
                            <p class="intro-copy">{{ $a['intro'] }}</p>
                        </div>
                    </div><!-- End Heading Block -->

                    @if (count($a['stats']))
                        <div class="stats-strip" data-aos="fade-up" data-aos-delay="200">
                            @foreach ($a['stats'] as $stat)
                                <div class="stat-cell">
                                    <div class="stat-value">
                                        <span class="purecounter" data-purecounter-start="0"
                                            data-purecounter-end="{{ $stat['value'] }}"
                                            data-purecounter-duration="0">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}
                                    </div>
                                    <div class="stat-label">{{ $stat['label'] }}</div>
                                </div>
                            @endforeach
                        </div><!-- End Stats Strip -->
                    @endif

                    <div class="row gy-4 mt-2">
                        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                            <div class="media-stack">
                                <figure class="media-card primary">
                                    <img src="{{ $img($a['image_main']) }}" alt="Modern facility" class="img-fluid"
                                        loading="lazy">
                                    @if ($a['image_main_tag'])
                                        <figcaption class="media-tag">
                                            <i class="bi bi-award"></i>
                                            <span>{{ $a['image_main_tag'] }}</span>
                                        </figcaption>
                                    @endif
                                </figure>
                                <div class="media-row">
                                    <figure class="media-card">
                                        <img src="{{ $img($a['image_small_1']) }}" alt="Consultation room"
                                            class="img-fluid" loading="lazy">
                                    </figure>
                                    <figure class="media-card">
                                        <img src="{{ $img($a['image_small_2']) }}" alt="Surgery suite" class="img-fluid"
                                            loading="lazy">
                                    </figure>
                                </div>
                            </div>
                        </div><!-- End Media Stack -->

                        <div class="col-lg-7" data-aos="fade-up" data-aos-delay="150">
                            <div class="feature-card primary-card">
                                <div class="card-head">
                                    <span class="icon-square">
                                        <i class="bi bi-heart-pulse-fill"></i>
                                    </span>
                                    <div class="head-text">
                                        <span class="meta-label">{{ $a['feature_label'] }}</span>
                                        <h3 class="card-title">{{ $a['feature_title'] }}</h3>
                                    </div>
                                </div>
                                <p class="card-description">{{ $a['feature_text'] }}</p>
                            </div><!-- End Primary Card -->

                            @if (count($a['capabilities']))
                                <div class="row g-3 capabilities-grid">
                                    @foreach ($a['capabilities'] as $capability)
                                        <div class="col-sm-6">
                                            <div class="feature-card compact">
                                                <i class="{{ $ic($capability['icon']) }}"></i>
                                                <div class="compact-text">
                                                    <h4>{{ $capability['title'] }}</h4>
                                                    <p>{{ $capability['text'] }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div><!-- End Capabilities Grid -->
                            @endif

                            <div class="action-row">
                                @if ($a['button_1_text'])
                                    <a href="{{ $a['button_1_url'] ?: '#' }}" class="btn-primary-shadcn">
                                        {{ $a['button_1_text'] }}
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                @endif
                                @if ($a['button_2_text'])
                                    <a href="{{ $a['button_2_url'] ?: '#' }}" class="btn-ghost-shadcn">
                                        <i class="bi bi-telephone"></i>
                                        {{ $a['button_2_text'] }}
                                    </a>
                                @endif
                            </div><!-- End Action Row -->
                        </div>
                    </div>

                </div>

            </section><!-- /Home About Section -->
        @endif


        {{-- ====================================================== DEPARTMENTS ====================================================== --}}
        @if ($sections['departments']['visible'])
            @php $d = $sections['departments']['content']; @endphp

            <section id="featured-departments" class="featured-departments section light-background">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="departments-wrapper">

                        <div class="spotlight-panel" data-aos="fade-up" data-aos-delay="150">
                            <div class="row g-0 align-items-stretch">
                                <div class="col-lg-7">
                                    <div class="spotlight-body">
                                        <div class="spotlight-meta">
                                            @if ($d['spotlight_badge'])
                                                <span class="badge-pill">
                                                    <span class="pulse-dot"></span>
                                                    <span>{{ $d['spotlight_badge'] }}</span>
                                                </span>
                                            @endif
                                            <span class="meta-label">{{ $d['spotlight_label'] }}</span>
                                        </div>
                                        <h2 class="spotlight-title">{{ $d['spotlight_title'] }}</h2>
                                        <p class="spotlight-text">{{ $d['spotlight_text'] }}</p>

                                        @if (count($d['spotlight_checks']))
                                            <ul class="checklist">
                                                @foreach ($d['spotlight_checks'] as $check)
                                                    <li>
                                                        <i class="bi bi-check2"></i>
                                                        <div>
                                                            <span class="check-title">{{ $check['title'] }}</span>
                                                            <span class="check-sub">{{ $check['sub'] }}</span>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        <div class="spotlight-actions">
                                            @if ($d['spotlight_button_1_text'])
                                                <a href="{{ $d['spotlight_button_1_url'] ?: '#' }}"
                                                    class="btn-shadcn primary">{{ $d['spotlight_button_1_text'] }}</a>
                                            @endif
                                            @if ($d['spotlight_button_2_text'])
                                                <a href="{{ $d['spotlight_button_2_url'] ?: '#' }}"
                                                    class="btn-shadcn ghost">{{ $d['spotlight_button_2_text'] }} <i
                                                        class="bi bi-arrow-right"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="spotlight-visual">
                                        <img src="{{ $img($d['spotlight_image']) }}" alt="{{ $d['spotlight_title'] }}"
                                            class="img-fluid" loading="lazy">
                                        <div class="visual-overlay">
                                            <div class="overlay-card">
                                                <div class="overlay-stat">
                                                    <span class="stat-value">{{ $d['spotlight_stat_1_value'] }}</span>
                                                    <span class="stat-caption">{{ $d['spotlight_stat_1_caption'] }}</span>
                                                </div>
                                                <div class="overlay-divider"></div>
                                                <div class="overlay-stat">
                                                    <span class="stat-value">{{ $d['spotlight_stat_2_value'] }}</span>
                                                    <span class="stat-caption">{{ $d['spotlight_stat_2_caption'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Spotlight Panel -->

                        {{-- Department cards come from the Departments module --}}
                        @if ($departments->isNotEmpty())
                            <div class="section-heading" data-aos="fade-up" data-aos-delay="200">
                                <div>
                                    <span class="meta-label">{{ $d['heading_label'] }}</span>
                                    <h3 class="heading-title">{{ $d['heading_title'] }}</h3>
                                </div>
                                @if ($d['heading_button_text'])
                                    <a href="{{ $d['heading_button_url'] ?: '#' }}"
                                        class="btn-shadcn secondary">{{ $d['heading_button_text'] }} <i
                                            class="bi bi-grid"></i></a>
                                @endif
                            </div><!-- End Section Heading -->

                            <div class="row g-3">
                                @foreach ($departments as $department)
                                    <div class="col-lg-4 col-md-6" data-aos="fade-up"
                                        data-aos-delay="{{ 250 + $loop->index * 50 }}">
                                        <article class="shadcn-card">
                                            <header class="card-head">
                                                <span class="card-icon"><i
                                                        class="{{ $ic($department->icon, 'bi-heart-pulse') }}"></i></span>
                                                <span class="badge-pill subtle">Department</span>
                                            </header>
                                            <div class="card-body">
                                                <h4 class="card-heading">{{ $department->name }}</h4>
                                                <p class="card-text">
                                                    {{ \Illuminate\Support\Str::limit($department->description, 120) }}</p>
                                            </div>
                                            <footer class="card-foot">
                                                <div class="foot-stat">
                                                    <span class="value">{{ $department->active_doctors_count }}</span>
                                                    <span
                                                        class="caption">{{ \Illuminate\Support\Str::plural('Doctor', $department->active_doctors_count) }}</span>
                                                </div>
                                                <div class="foot-stat">
                                                    <span class="value">{{ $department->active_services_count }}</span>
                                                    <span
                                                        class="caption">{{ \Illuminate\Support\Str::plural('Service', $department->active_services_count) }}</span>
                                                </div>
                                                <a href="{{ route('site.doctors', ['department_id' => $department->id]) }}"
                                                    class="foot-link" aria-label="Doctors in {{ $department->name }}"><i
                                                        class="bi bi-arrow-up-right"></i></a>
                                            </footer>
                                        </article>
                                    </div>
                                @endforeach
                            </div><!-- End Departments Grid -->
                        @endif

                        <div class="banner-cta" data-aos="fade-up" data-aos-delay="250">
                            <div class="banner-icon">
                                <i class="bi bi-hospital"></i>
                            </div>
                            <div class="banner-text">
                                <h4 class="banner-title">{{ $d['banner_title'] }}</h4>
                                <p class="banner-sub">{{ $d['banner_text'] }}</p>
                            </div>
                            <div class="banner-actions">
                                @if ($d['banner_button_1_text'])
                                    <a href="{{ $d['banner_button_1_url'] ?: '#' }}"
                                        class="btn-shadcn primary">{{ $d['banner_button_1_text'] }}</a>
                                @endif
                                @if ($d['banner_button_2_text'])
                                    <a href="{{ $d['banner_button_2_url'] ?: '#' }}"
                                        class="btn-shadcn ghost">{{ $d['banner_button_2_text'] }}</a>
                                @endif
                            </div>
                        </div><!-- End Banner CTA -->

                    </div>

                </div>

            </section><!-- /Featured Departments Section -->
        @endif


        {{-- ====================================================== SERVICES ====================================================== --}}
        @if ($sections['services']['visible'] && count($sections['services']['content']['cards']))
            @php $sv = $sections['services']['content']; @endphp

            <section id="featured-services" class="featured-services section">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="row g-4">
                        @foreach ($sv['cards'] as $card)
                            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="{{ 100 + $loop->index * 50 }}">
                                <article class="service-card">
                                    <div class="card-media">
                                        @if ($card['image'])
                                            <img src="{{ $img($card['image']) }}" alt="{{ $card['title'] }}"
                                                class="img-fluid" loading="lazy">
                                        @endif
                                        @if ($card['badge'])
                                            <span class="badge-label"><i class="{{ $ic($card['icon']) }}"></i>
                                                {{ $card['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <div class="card-head">
                                            <h3>{{ $card['title'] }}</h3>
                                            <span class="meta-tag">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} /
                                                Service</span>
                                        </div>
                                        <p>{{ $card['text'] }}</p>
                                        <div class="card-foot">
                                            <a href="{{ $card['url'] ?: '#' }}"
                                                class="link-action">{{ $sv['link_text'] }} <i
                                                    class="bi bi-arrow-right"></i></a>
                                            <span class="status-dot" aria-label="Available"></span>
                                        </div>
                                    </div>
                                </article>
                            </div><!-- End Service Card -->
                        @endforeach
                    </div>

                </div>

            </section><!-- /Featured Services Section -->
        @endif


        {{-- ====================================================== FIND A DOCTOR ====================================================== --}}
        @if ($sections['doctors']['visible'])
            @php $dc = $sections['doctors']['content']; @endphp

            <section id="find-a-doctor" class="find-a-doctor section">

                <div class="container section-title" data-aos="fade-up">
                    <h2>{{ $dc['title'] }}</h2>
                    <p>{{ $dc['subtitle'] }}</p>
                </div><!-- End Section Title -->

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    @include('site.partials.doctor-filter', [
                        'eyebrow' => $dc['eyebrow'],
                        'heading' => $dc['toolbar_heading'],
                        'text' => $dc['toolbar_text'],
                    ])

                    <div class="results-meta" data-aos="fade-up" data-aos-delay="150">
                        <div class="results-count">
                            <span class="count-number">{{ $doctorTotal }}</span>
                            <span class="count-label">Specialists available</span>
                        </div>
                    </div><!-- End Results Meta -->

                    <div class="row g-3 directory-grid" data-aos="fade-up" data-aos-delay="200">
                        @forelse ($doctors as $doctor)
                            @include('site.partials.doctor-card', [
                                'doctor' => $doctor,
                                'bookUrl' => $dc['book_url'] ?: '#',
                                'bookText' => $dc['book_button_text'],
                            ])
                        @empty
                            <div class="col-12">
                                <p class="text-center text-muted py-4">Our doctor directory will appear here soon.</p>
                            </div>
                        @endforelse
                    </div><!-- End Directory Grid -->

                    @if ($doctors->isNotEmpty())
                        <div class="directory-footer" data-aos="fade-up" data-aos-delay="250">
                            <span class="footer-note">Showing {{ $doctors->count() }} of {{ $doctorTotal }} specialists
                                in our network</span>
                            <a href="{{ route('site.doctors') }}" class="btn-link">
                                {{ $dc['footer_link_text'] }}
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    @endif

                </div>

            </section><!-- /Find A Doctor Section -->
        @endif


        {{-- ====================================================== CALL TO ACTION ====================================================== --}}
        @if ($sections['cta']['visible'])
            @php $c = $sections['cta']['content']; @endphp

            <section id="call-to-action" class="call-to-action section light-background">

                <div class="container" data-aos="fade-up" data-aos-delay="100">

                    <div class="hero-panel" data-aos="fade-up" data-aos-delay="100">
                        <div class="row g-0">
                            <div class="col-lg-7">
                                <div class="panel-content">
                                    @if ($c['panel_badge'])
                                        <span class="badge-pill">
                                            <i class="bi bi-shield-check"></i>
                                            <span>{{ $c['panel_badge'] }}</span>
                                        </span>
                                    @endif
                                    <h2>{{ $c['panel_title'] }}</h2>
                                    <p class="lead-text">{{ $c['panel_text'] }}</p>

                                    <div class="button-row">
                                        @if ($c['panel_button_1_text'])
                                            <a href="{{ $c['panel_button_1_url'] ?: '#' }}"
                                                class="btn-primary-shad">{{ $c['panel_button_1_text'] }}</a>
                                        @endif
                                        @if ($c['panel_button_2_text'])
                                            <a href="{{ $c['panel_button_2_url'] ?: '#' }}" class="btn-ghost-shad">
                                                <span>{{ $c['panel_button_2_text'] }}</span>
                                                <i class="bi bi-arrow-right"></i>
                                            </a>
                                        @endif
                                    </div>

                                    @if (count($c['trust']))
                                        <div class="trust-row">
                                            @foreach ($c['trust'] as $trust)
                                                <div class="trust-item">
                                                    <i class="{{ $ic($trust['icon']) }}"></i>
                                                    <span>{{ $trust['text'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="panel-visual">
                                    @if ($c['panel_image'])
                                        <img src="{{ $img($c['panel_image']) }}" alt="{{ $c['panel_title'] }}"
                                            class="img-fluid" loading="lazy">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div><!-- End Hero Panel -->

                    @if (count($c['metrics']))
                        <div class="metrics-strip" data-aos="fade-up" data-aos-delay="150">
                            <div class="row g-0">
                                @foreach ($c['metrics'] as $metric)
                                    <div class="col-lg-3 col-md-6">
                                        <div class="metric-cell">
                                            <div class="metric-label">{{ $metric['label'] }}</div>
                                            <div class="metric-value">
                                                {{ $metric['value'] }}<span>{{ $metric['suffix'] }}</span></div>
                                            <div class="metric-meta">{{ $metric['meta'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div><!-- End Metrics Strip -->
                    @endif

                    @if (count($c['specialties']))
                        <div class="specialties-section" data-aos="fade-up" data-aos-delay="200">
                            <div class="specialties-header">
                                <span class="section-eyebrow">{{ $c['specialties_eyebrow'] }}</span>
                                <h3>{{ $c['specialties_title'] }}</h3>
                            </div>

                            <div class="row g-3">
                                @foreach ($c['specialties'] as $specialty)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="shad-card" data-aos="fade-up"
                                            data-aos-delay="{{ 100 + $loop->index * 50 }}">
                                            <div class="card-head">
                                                <div class="card-icon">
                                                    <i class="{{ $ic($specialty['icon']) }}"></i>
                                                </div>
                                                @if ($specialty['tag'])
                                                    <span class="card-tag">{{ $specialty['tag'] }}</span>
                                                @endif
                                            </div>
                                            <div class="card-body-shad">
                                                <h4>{{ $specialty['title'] }}</h4>
                                                <p>{{ $specialty['text'] }}</p>
                                            </div>
                                            <div class="card-foot">
                                                <a href="{{ $specialty['url'] ?: '#' }}" class="card-link">
                                                    <span>{{ $c['specialties_link_text'] }}</span>
                                                    <i class="bi bi-arrow-up-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div><!-- End Specialties Section -->
                    @endif

                    <div class="alert-strip" data-aos="fade-up" data-aos-delay="250">
                        <div class="alert-row">
                            <div class="alert-meta">
                                <div class="alert-icon">
                                    <i class="bi bi-telephone-inbound"></i>
                                </div>
                                <div class="alert-text">
                                    <span class="alert-eyebrow">{{ $c['alert_eyebrow'] }}</span>
                                    <h5>{{ $c['alert_title'] }}</h5>
                                    <p>{{ $c['alert_text'] }}</p>
                                </div>
                            </div>
                            <div class="alert-actions">
                                <a href="{{ $tel($c['alert_phone']) }}" class="btn-primary-shad">
                                    <i class="bi bi-telephone"></i>
                                    <span>{{ $c['alert_phone'] }}</span>
                                </a>
                                @if ($c['alert_button_text'])
                                    <a href="{{ $c['alert_button_url'] ?: '#' }}"
                                        class="btn-outline-shad">{{ $c['alert_button_text'] }}</a>
                                @endif
                            </div>
                        </div>
                    </div><!-- End Alert Strip -->

                </div>

            </section><!-- /Call To Action Section -->
        @endif

    </main>
@endsection
