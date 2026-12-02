@extends('site.layout.main')
@section('title', 'Our Doctors')

@section('content')
    <main class="main">

        <section id="find-a-doctor" class="find-a-doctor section">

            <div class="container section-title" data-aos="fade-up">
                <h2>Our Doctors</h2>
                <p>Find the right specialist and book your visit.</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                @include('site.partials.doctor-filter', [
                    'eyebrow' => 'Provider Directory',
                    'heading' => 'Find a Practitioner That Matches Your Care Needs',
                    'text' => 'Browse our doctors and book a consultation in minutes.',
                ])

                <div class="results-meta" data-aos="fade-up" data-aos-delay="150">
                    <div class="results-count">
                        <span class="count-number">{{ $doctors->total() }}</span>
                        <span class="count-label">Specialists found</span>
                    </div>
                </div>

                <div class="row g-3 directory-grid" data-aos="fade-up" data-aos-delay="200">
                    @forelse ($doctors as $doctor)
                        @include('site.partials.doctor-card', [
                            'doctor' => $doctor,
                            'bookUrl' => $bookUrl,
                            'bookText' => $bookText,
                        ])
                    @empty
                        <div class="col-12">
                            <p class="text-center text-muted py-5">No doctors match your search. Try clearing the filters.
                            </p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $doctors->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </section>

    </main>
@endsection
