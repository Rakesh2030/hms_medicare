{{-- $doctor is null on create, a Doctor model on edit --}}
@php
    $d = $doctor ?? null;
    $selectedSpecs = old('specializations', $d ? $d->specializations->pluck('id')->all() : []);
@endphp

{{-- ================= Personal Details ================= --}}
<h5 class="mb-3">Personal Details</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="first_name">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" id="first_name" class="form-control" placeholder="Enter first name"
            value="{{ old('first_name', $d?->first_name) }}" required>
        @error('first_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Enter last name"
            value="{{ old('last_name', $d?->last_name) }}">
        @error('last_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="gender">Gender <span class="text-danger">*</span></label>
        <select name="gender" id="gender" class="form-control" required>
            <option value="">Select gender</option>
            @foreach (['Male', 'Female', 'Other'] as $gender)
                <option value="{{ $gender }}" {{ old('gender', $d?->gender) == $gender ? 'selected' : '' }}>
                    {{ $gender }}</option>
            @endforeach
        </select>
        @error('gender')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" max="{{ date('Y-m-d') }}"
            value="{{ old('date_of_birth', $d?->date_of_birth?->format('Y-m-d')) }}">
        @error('date_of_birth')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="phone">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number"
            value="{{ old('phone', $d?->phone) }}" required>
        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Enter email"
            value="{{ old('email', $d?->email) }}">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="photo">Doctor Photo</label>
        <input type="file" name="photo" id="photo" class="form-control"
            accept="image/jpeg,image/png,image/webp">
        <small class="text-muted d-block mt-1">
            JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
            @if ($d)
                Leave empty to keep the current photo.
            @endif
        </small>
        @error('photo')
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror

        <div class="mt-3">
            <img id="imagePreview" src="{{ $d?->photo ? asset('storage/' . $d->photo) : '' }}"
                alt="Doctor photo preview"
                style="{{ $d?->photo ? 'display:block;' : 'display:none;' }} max-width:120px; max-height:120px; object-fit:cover; border-radius:8px;">
        </div>
    </div>
</div>

{{-- ================= Professional Details ================= --}}
<h5 class="mt-4 mb-3">Professional Details</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="department_id">Department <span class="text-danger">*</span></label>
        <select name="department_id" id="department_id" class="form-control" required>
            <option value="">Select department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    {{ old('department_id', $d?->department_id) == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
            {{-- Keep an inactive current department visible while editing --}}
            @if ($d && !$departments->contains('id', $d->department_id) && $d->department)
                <option value="{{ $d->department_id }}" selected>{{ $d->department->name }} (Inactive)</option>
            @endif
        </select>
        @error('department_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="specializations">Specializations <span class="text-danger">*</span></label>
        <select name="specializations[]" id="specializations" class="form-control" multiple size="5" required>
            @foreach ($specializations as $specialization)
                <option value="{{ $specialization->id }}"
                    {{ in_array($specialization->id, $selectedSpecs) ? 'selected' : '' }}>
                    {{ $specialization->name }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Hold Ctrl (Cmd on Mac) to select more than one.</small>
        @error('specializations')
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror
        @error('specializations.*')
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="qualification">Qualification</label>
        <input type="text" name="qualification" id="qualification" class="form-control"
            placeholder="e.g. MBBS, MD (Cardiology)" value="{{ old('qualification', $d?->qualification) }}">
        @error('qualification')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="medical_registration_number">Medical Registration No.</label>
        <input type="text" name="medical_registration_number" id="medical_registration_number"
            class="form-control" placeholder="Council registration number"
            value="{{ old('medical_registration_number', $d?->medical_registration_number) }}">
        @error('medical_registration_number')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="experience_years">Experience (years)</label>
        <input type="number" name="experience_years" id="experience_years" class="form-control" min="0"
            value="{{ old('experience_years', $d?->experience_years) }}">
        @error('experience_years')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="consultation_fee">Consultation Fee (&#8377;)</label>
        <input type="number" step="0.01" min="0" name="consultation_fee" id="consultation_fee"
            class="form-control" value="{{ old('consultation_fee', $d?->consultation_fee) }}">
        @error('consultation_fee')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="joining_date">Joining Date</label>
        <input type="date" name="joining_date" id="joining_date" class="form-control"
            value="{{ old('joining_date', $d?->joining_date?->format('Y-m-d')) }}">
        @error('joining_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="bio">About / Bio</label>
    <textarea name="bio" id="bio" class="form-control" rows="3" placeholder="Short professional bio">{{ old('bio', $d?->bio) }}</textarea>
    @error('bio')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

{{-- ================= Login Account ================= --}}
@if (!$d)
    <h5 class="mt-4 mb-3">Login Account</h5>

    <div class="form-check mb-3">
        <label class="form-check-label">
            <input type="checkbox" class="form-check-input" name="create_login" id="create_login" value="1"
                {{ old('create_login') ? 'checked' : '' }}>
            Create a login account for this doctor (role: Doctor)
            <i class="input-helper"></i>
        </label>
    </div>

    <div id="loginFields" style="{{ old('create_login') ? '' : 'display:none;' }}">
        <div class="alert alert-info py-2">
            The doctor will log in with the <strong>Email</strong> entered above (required if you create a login).
        </div>

        <div class="row">
            <div class="col-md-6 form-group">
                <label for="password">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="Minimum 8 characters" autocomplete="new-password">
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6 form-group">
                <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                    autocomplete="new-password">
            </div>
        </div>
    </div>
@elseif ($d->user)
    <h5 class="mt-4 mb-3">Login Account</h5>
    <div class="alert alert-secondary">
        <i class="mdi mdi-account-key"></i>
        Linked login: <strong>{{ $d->user->email }}</strong>
    </div>
@endif

{{-- ================= Status ================= --}}
<h5 class="mt-4 mb-3">Status</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="status">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-control" required>
            @foreach (['Active', 'Inactive'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $d?->status ?? 'Active') == $status ? 'selected' : '' }}>{{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Website ================= --}}
<h5 class="mt-4 mb-3">Public Website</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <input type="hidden" name="show_on_website" value="0">
        <div class="form-check">
            <label class="form-check-label">
                <input type="checkbox" class="form-check-input" name="show_on_website" value="1"
                    {{ old('show_on_website', $d?->show_on_website ? 1 : 0) ? 'checked' : '' }}>
                Show this doctor on the public website
                <i class="input-helper"></i>
            </label>
        </div>
        @error('show_on_website')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <input type="hidden" name="is_featured" value="0">
        <div class="form-check">
            <label class="form-check-label">
                <input type="checkbox" class="form-check-input" name="is_featured" value="1"
                    {{ old('is_featured', $d?->is_featured ? 1 : 0) ? 'checked' : '' }}>
                Featured (listed first)
                <i class="input-helper"></i>
            </label>
        </div>
        @error('is_featured')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<script>
    document.getElementById('photo').addEventListener('change', function() {
        const preview = document.getElementById('imagePreview');

        if (this.files && this.files[0]) {
            preview.src = URL.createObjectURL(this.files[0]);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });

    const loginToggle = document.getElementById('create_login');
    if (loginToggle) {
        loginToggle.addEventListener('change', function() {
            document.getElementById('loginFields').style.display = this.checked ? 'block' : 'none';
        });
    }
</script>
