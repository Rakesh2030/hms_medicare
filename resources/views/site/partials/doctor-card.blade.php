{{-- One doctor card. Needs: $doctor (with department, specializations, schedules, leaves loaded), $bookUrl, $bookText --}}
@php
    $available = $doctor->isAvailableOn(now());
    $photo = $doctor->photo ? asset('storage/' . $doctor->photo) : asset('assets/site/img/health/staff-1.webp');
    $role = $doctor->specializations->first()?->name ?? $doctor->department?->name;
@endphp

<div class="col-12 col-lg-6">
    <article class="clinician-row {{ $doctor->is_featured ? 'featured' : '' }}">
        <div class="row-media">
            <img src="{{ $photo }}" alt="{{ $doctor->display_name }}" class="img-fluid" loading="lazy">
            <span class="presence {{ $available ? 'active' : 'offline' }}"
                aria-label="{{ $available ? 'Available today' : 'Not available today' }}"
                title="{{ $available ? 'Available today' : 'Not available today' }}"></span>
        </div>
        <div class="row-body">
            <div class="row-head">
                <div>
                    @if ($doctor->is_featured)
                        <span class="chip chip-accent">Featured</span>
                    @endif
                    <h3>{{ $doctor->display_name }}</h3>
                    <p class="role">{{ $role }}</p>
                </div>

                @if ((float) $doctor->consultation_fee > 0)
                    <div class="score-block">
                        <span class="value">&#8377;{{ number_format((float) $doctor->consultation_fee, 0) }}</span>
                        <span class="reviews">Consultation</span>
                    </div>
                @endif
            </div>

            <ul class="meta-row">
                @if ($doctor->qualification)
                    <li><i class="bi bi-patch-check"></i> {{ $doctor->qualification }}</li>
                @endif
                @if ($doctor->experience_years)
                    <li><i class="bi bi-briefcase"></i> {{ $doctor->experience_years }} yrs</li>
                @endif
                @if ($doctor->department)
                    <li><i class="bi bi-building"></i> {{ $doctor->department->name }}</li>
                @endif
            </ul>

            <div class="row-actions">
                <a href="{{ $bookUrl }}" class="btn-solid">{{ $bookText }}</a>
            </div>
        </div>
    </article>
</div>
