{{-- $staff is null on create, a StaffMember on edit --}}
@php
    $s = $staff ?? null;
    $canAddLogin = !$s || !$s->user_id;
@endphp

{{-- ================= Personal Details ================= --}}
<h5 class="mb-3">Personal Details</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="first_name">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" id="first_name" class="form-control" placeholder="Enter first name"
            value="{{ old('first_name', $s?->first_name) }}" required>
        @error('first_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Enter last name"
            value="{{ old('last_name', $s?->last_name) }}">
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
                <option value="{{ $gender }}" {{ old('gender', $s?->gender) == $gender ? 'selected' : '' }}>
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
            value="{{ old('date_of_birth', $s?->date_of_birth?->format('Y-m-d')) }}">
        @error('date_of_birth')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="phone">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number"
            value="{{ old('phone', $s?->phone) }}" required>
        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Enter email"
            value="{{ old('email', $s?->email) }}">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="photo">Photo</label>
        <input type="file" name="photo" id="photo" class="form-control"
            accept="image/jpeg,image/png,image/webp">
        <small class="text-muted d-block mt-1">
            JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
            @if ($s)
                Leave empty to keep the current photo.
            @endif
        </small>
        @error('photo')
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror

        <div class="mt-3">
            <img id="imagePreview" src="{{ $s?->photo ? asset('storage/' . $s->photo) : '' }}" alt="Photo preview"
                style="{{ $s?->photo ? 'display:block;' : 'display:none;' }} max-width:120px; max-height:120px; object-fit:cover; border-radius:8px;">
        </div>
    </div>
</div>

<div class="form-group">
    <label for="address">Address</label>
    <textarea name="address" id="address" class="form-control" rows="2" placeholder="Enter address">{{ old('address', $s?->address) }}</textarea>
    @error('address')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

{{-- ================= Job Details ================= --}}
<h5 class="mt-4 mb-3">Job Details</h5>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="staff_role">Role <span class="text-danger">*</span></label>
        <select name="staff_role" id="staff_role" class="form-control" required>
            <option value="">Select role</option>
            @foreach ($roles as $role)
                <option value="{{ $role }}"
                    {{ old('staff_role', $s?->staff_role) == $role ? 'selected' : '' }}>
                    {{ $role }}</option>
            @endforeach
        </select>
        @error('staff_role')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="department_id">Department</label>
        <select name="department_id" id="department_id" class="form-control">
            <option value="">None</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    {{ old('department_id', $s?->department_id) == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}</option>
            @endforeach
        </select>
        @error('department_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="designation">Designation</label>
        <input type="text" name="designation" id="designation" class="form-control"
            placeholder="e.g. Senior Nurse, Front Desk Executive" value="{{ old('designation', $s?->designation) }}">
        @error('designation')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="qualification">Qualification</label>
        <input type="text" name="qualification" id="qualification" class="form-control"
            placeholder="e.g. GNM, B.Pharm, DMLT" value="{{ old('qualification', $s?->qualification) }}">
        @error('qualification')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="shift">Shift <span class="text-danger">*</span></label>
        <select name="shift" id="shift" class="form-control" required>
            @foreach ($shifts as $shift)
                <option value="{{ $shift }}"
                    {{ old('shift', $s?->shift ?? 'General') == $shift ? 'selected' : '' }}>
                    {{ $shift }}</option>
            @endforeach
        </select>
        @error('shift')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="joining_date">Joining Date</label>
        <input type="date" name="joining_date" id="joining_date" class="form-control"
            value="{{ old('joining_date', $s?->joining_date?->format('Y-m-d')) }}">
        @error('joining_date')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Emergency Contact ================= --}}
<h5 class="mt-4 mb-3">Emergency Contact</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="emergency_contact_name">Contact Name</label>
        <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control"
            value="{{ old('emergency_contact_name', $s?->emergency_contact_name) }}">
        @error('emergency_contact_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="emergency_contact_phone">Contact Phone</label>
        <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control"
            value="{{ old('emergency_contact_phone', $s?->emergency_contact_phone) }}">
        @error('emergency_contact_phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Login Account ================= --}}
<h5 class="mt-4 mb-3">Login Account</h5>

@if ($canAddLogin)
    <div class="form-check mb-3">
        <label class="form-check-label">
            <input type="checkbox" class="form-check-input" name="create_login" id="create_login" value="1"
                {{ old('create_login') ? 'checked' : '' }}>
            Create a login account (the role above is assigned automatically)
            <i class="input-helper"></i>
        </label>
    </div>

    <div id="loginFields" style="{{ old('create_login') ? '' : 'display:none;' }}">
        <div class="alert alert-info py-2">
            The staff member will log in with the <strong>Email</strong> entered above (required for a login).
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
@else
    <div class="alert alert-secondary">
        <i class="mdi mdi-account-key"></i>
        Linked login: <strong>{{ $s->user->email }}</strong>
        <small class="d-block text-muted">
            Changing the role updates the login's role. Setting the status to Inactive removes panel access.
        </small>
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
                    {{ old('status', $s?->status ?? 'Active') == $status ? 'selected' : '' }}>{{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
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
