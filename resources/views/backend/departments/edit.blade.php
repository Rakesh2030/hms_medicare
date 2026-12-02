@extends('backend.layouts.app')

@section('title', 'Edit Department')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Edit Department</h4>
                            <a href="{{ route('departments.index') }}" class="btn btn-light btn-sm">Back to List</a>
                        </div>

                        <form action="{{ route('departments.update', $department->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="name">Department Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name', $department->name) }}" required>
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $department->description) }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    @foreach (['Active', 'Inactive'] as $status)
                                        <option value="{{ $status }}"
                                            {{ old('status', $department->status) == $status ? 'selected' : '' }}>
                                            {{ $status }}</option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="icon">Website Icon</label>
                                <input type="text" name="icon" id="icon" class="form-control"
                                    placeholder="bi-heart-pulse" value="{{ old('icon', $department->icon) }}">
                                <small class="text-muted">
                                    Bootstrap Icons name, e.g. bi-heart-pulse.
                                    <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener">Browse icons</a>
                                </small>
                                @error('icon')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <input type="hidden" name="show_on_website" value="0">
                            <div class="form-check mb-3">
                                <label class="form-check-label">
                                    <input type="checkbox" class="form-check-input" name="show_on_website" value="1"
                                        {{ old('show_on_website', $department->show_on_website ? 1 : 0) ? 'checked' : '' }}>
                                    Show on the public website home page
                                    <i class="input-helper"></i>
                                </label>
                            </div>

                            <button type="submit" class="btn btn-success mr-2">Update Department</button>
                            <a href="{{ route('departments.index') }}" class="btn btn-light">Cancel</a>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
