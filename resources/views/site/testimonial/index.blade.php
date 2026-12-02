@extends('site.layout.main')
@section('title', 'Testimonials')
@section('content')
    <main class="main">
        <div class="page-title light-background">
            <div class="title-wrapper">
                <h1>Testimonials</h1>
                <p>What patients and families say about their care experience.</p>
            </div>
        </div>
        <section id="testimonials" class="testimonials section">
            <div class="container">
                <div class="row g-3">
                    @forelse($testimonials as $testimonial)
                        <div class="col-lg-4 col-md-6">
                            <article class="review-card">
                                <div class="review-card-header"><span class="review-badge">Verified</span>
                                    <div class="review-rating">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <i
                                                class="bi bi-star{{ $star <= ($testimonial->meta[1] ?? 5) ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <div class="review-card-content">
                                    <p class="review-text">{{ $testimonial->description }}</p>
                                </div>
                                <div class="review-card-footer">
                                    @if ($testimonial->image)
                                        <img src="{{ asset($testimonial->image) }}" class="review-avatar"
                                            alt="{{ $testimonial->title }}">
                                    @endif
                                    <div class="review-author">
                                        <h3 class="review-name">{{ $testimonial->title }}</h3><span
                                            class="review-role">{{ $testimonial->meta[0] ?? $testimonial->subtitle }}</span>
                                    </div>
                                </div>
                            </article>
                    </div>@empty<div class="col-12 text-center">Testimonials will be available soon.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
