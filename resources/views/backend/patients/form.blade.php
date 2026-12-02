{{--
    Shared form fields for create and edit.
    $patient is null on create, a Patient model on edit.
--}}
@php
    $p = $patient ?? null;
@endphp

{{-- ================= Personal Details ================= --}}
<h5 class="mb-3">Personal Details</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="first_name">First Name <span class="text-danger">*</span></label>
        <input type="text" name="first_name" id="first_name" class="form-control" placeholder="Enter first name"
            value="{{ old('first_name', $p?->first_name) }}" required>
        @error('first_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Enter last name"
            value="{{ old('last_name', $p?->last_name) }}">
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
                <option value="{{ $gender }}" {{ old('gender', $p?->gender) == $gender ? 'selected' : '' }}>
                    {{ $gender }}
                </option>
            @endforeach
        </select>
        @error('gender')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
        <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" max="{{ date('Y-m-d') }}"
            value="{{ old('date_of_birth', $p?->date_of_birth?->format('Y-m-d')) }}" required>
        @error('date_of_birth')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="blood_group">Blood Group</label>
        <select name="blood_group" id="blood_group" class="form-control">
            <option value="">Select blood group</option>
            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                <option value="{{ $group }}"
                    {{ old('blood_group', $p?->blood_group) == $group ? 'selected' : '' }}>
                    {{ $group }}
                </option>
            @endforeach
        </select>
        @error('blood_group')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Contact Details ================= --}}
<h5 class="mt-4 mb-3">Contact Details</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="phone">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter phone number"
            value="{{ old('phone', $p?->phone) }}" required>
        @error('phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Enter email"
            value="{{ old('email', $p?->email) }}">
        @error('email')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="address">Address</label>
    <textarea name="address" id="address" class="form-control" rows="2" placeholder="Enter address">{{ old('address', $p?->address) }}</textarea>
    @error('address')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="city">City</label>
        <input type="text" name="city" id="city" class="form-control" placeholder="Enter city"
            value="{{ old('city', $p?->city) }}">
        @error('city')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="state">State</label>
        <input type="text" name="state" id="state" class="form-control" placeholder="Enter state"
            value="{{ old('state', $p?->state) }}">
        @error('state')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="pincode">Pincode</label>
        <input type="text" name="pincode" id="pincode" class="form-control" placeholder="Enter pincode"
            value="{{ old('pincode', $p?->pincode) }}">
        @error('pincode')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Emergency Contact ================= --}}
<h5 class="mt-4 mb-3">Emergency Contact</h5>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="emergency_contact_name">Contact Name</label>
        <input type="text" name="emergency_contact_name" id="emergency_contact_name" class="form-control"
            placeholder="Enter contact name"
            value="{{ old('emergency_contact_name', $p?->emergency_contact_name) }}">
        @error('emergency_contact_name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="emergency_contact_phone">Contact Phone</label>
        <input type="text" name="emergency_contact_phone" id="emergency_contact_phone" class="form-control"
            placeholder="Enter contact phone"
            value="{{ old('emergency_contact_phone', $p?->emergency_contact_phone) }}">
        @error('emergency_contact_phone')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="emergency_contact_relation">Relation</label>
        <input type="text" name="emergency_contact_relation" id="emergency_contact_relation" class="form-control"
            placeholder="e.g. Father, Spouse"
            value="{{ old('emergency_contact_relation', $p?->emergency_contact_relation) }}">
        @error('emergency_contact_relation')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Basic Medical Info ================= --}}
<h5 class="mt-4 mb-3">Basic Medical Info</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="allergies">Allergies</label>
        <textarea name="allergies" id="allergies" class="form-control" rows="3"
            placeholder="Known allergies (if any)">{{ old('allergies', $p?->allergies) }}</textarea>
        @error('allergies')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 form-group">
        <label for="chronic_conditions">Chronic Conditions</label>
        <textarea name="chronic_conditions" id="chronic_conditions" class="form-control" rows="3"
            placeholder="e.g. Diabetes, Hypertension">{{ old('chronic_conditions', $p?->chronic_conditions) }}</textarea>
        @error('chronic_conditions')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- ================= Photo & Status ================= --}}
<h5 class="mt-4 mb-3">Photo & Status</h5>

<div class="row">
    <div class="col-md-6 form-group">
        <label for="photo">Patient Photo</label>
        <input type="file" name="photo" id="photo" class="form-control"
            accept="image/jpeg,image/png,image/webp">
        <small class="text-muted d-block mt-1">
            JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
            @if ($p)
                Leave empty to keep the current photo.
            @endif
        </small>
        @error('photo')
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror

        <div class="mt-3">
            <img id="imagePreview" src="{{ $p?->photo ? asset('storage/' . $p->photo) : '' }}"
                alt="Patient photo preview"
                style="{{ $p?->photo ? 'display:block;' : 'display:none;' }} max-width:150px; max-height:150px; object-fit:cover; border-radius:8px;">
        </div>
    </div>

    <div class="col-md-6 form-group">
        <label for="status">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-control" required>
            @foreach (['Active', 'Inactive'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $p?->status ?? 'Active') == $status ? 'selected' : '' }}>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- Photo preview script --}}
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
</script>
