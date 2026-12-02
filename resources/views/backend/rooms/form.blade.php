{{-- $room is null on create, a Room on edit --}}
@php
    $r = $room ?? null;
@endphp

<div class="row">
    <div class="col-md-4 form-group">
        <label for="room_number">Room Number <span class="text-danger">*</span></label>
        <input type="text" name="room_number" id="room_number" class="form-control" placeholder="e.g. 101"
            value="{{ old('room_number', $r?->room_number) }}" required>
        @error('room_number')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="room_type_id">Room Type <span class="text-danger">*</span></label>
        <select name="room_type_id" id="room_type_id" class="form-control" required>
            <option value="">Select room type</option>
            @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}"
                    {{ old('room_type_id', $r?->room_type_id) == $roomType->id ? 'selected' : '' }}>
                    {{ $roomType->name }} (&#8377;{{ number_format((float) $roomType->daily_charge, 0) }}/day)
                </option>
            @endforeach
            {{-- Keep an inactive current type visible while editing --}}
            @if ($r && !$roomTypes->contains('id', $r->room_type_id) && $r->type)
                <option value="{{ $r->room_type_id }}" selected>{{ $r->type->name }} (Inactive)</option>
            @endif
        </select>
        @error('room_type_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <small class="text-muted">
            Type missing? <a href="{{ route('room-types.index') }}">Manage room types</a>
        </small>
    </div>

    <div class="col-md-4 form-group">
        <label for="floor">Floor</label>
        <input type="text" name="floor" id="floor" class="form-control" placeholder="e.g. Ground, 1st"
            value="{{ old('floor', $r?->floor) }}">
        @error('floor')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group">
        <label for="department_id">Department</label>
        <select name="department_id" id="department_id" class="form-control">
            <option value="">None</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    {{ old('department_id', $r?->department_id) == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}</option>
            @endforeach
        </select>
        @error('department_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-4 form-group">
        <label for="status">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-control" required>
            @foreach (['Active', 'Inactive'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $r?->status ?? 'Active') == $status ? 'selected' : '' }}>{{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    @if (!$r)
        <div class="col-md-4 form-group">
            <label for="bed_count">Number of Beds</label>
            <input type="number" name="bed_count" id="bed_count" class="form-control" min="0" max="50"
                placeholder="e.g. 4" value="{{ old('bed_count') }}">
            <small class="text-muted">Beds are numbered 1, 2, 3... You can add or remove beds later.</small>
            @error('bed_count')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>
    @endif
</div>

<div class="form-group">
    <label for="notes">Notes</label>
    <textarea name="notes" id="notes" class="form-control" rows="2"
        placeholder="Facilities, remarks (optional)">{{ old('notes', $r?->notes) }}</textarea>
    @error('notes')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
