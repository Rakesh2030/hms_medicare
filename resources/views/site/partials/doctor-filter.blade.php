{{-- Needs: $eyebrow, $heading, $text, $filterSpecializations, $filterDepartments --}}
<div class="directory-toolbar" data-aos="fade-up" data-aos-delay="100">
    <div class="toolbar-intro">
        <span class="eyebrow">{{ $eyebrow }}</span>
        <h2>{{ $heading }}</h2>
        <p>{{ $text }}</p>
    </div>

    {{-- No "php-email-form" class on purpose: this is a normal GET search, not an AJAX mail form --}}
    <form class="filter-form" action="{{ route('site.doctors') }}" method="get">
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <label class="field-label">Practitioner</label>
                <div class="field-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" class="form-control" name="doctor_name" placeholder="Type a name"
                        value="{{ request('doctor_name') }}">
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="field-label">Specialty</label>
                <div class="field-wrap">
                    <i class="bi bi-clipboard2-pulse"></i>
                    <select class="form-select" name="specialization_id">
                        <option value="">Any specialty</option>
                        @foreach ($filterSpecializations as $specialization)
                            <option value="{{ $specialization->id }}"
                                {{ request('specialization_id') == $specialization->id ? 'selected' : '' }}>
                                {{ $specialization->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label class="field-label">Department</label>
                <div class="field-wrap">
                    <i class="bi bi-building"></i>
                    <select class="form-select" name="department_id">
                        <option value="">All departments</option>
                        @foreach ($filterDepartments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-2">
                <label class="field-label d-none d-lg-block">&nbsp;</label>
                <button type="submit" class="btn-apply w-100">
                    <i class="bi bi-funnel"></i>
                    <span>Apply</span>
                </button>
            </div>
        </div>
    </form>
</div>
