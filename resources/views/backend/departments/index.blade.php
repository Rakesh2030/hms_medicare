@extends('backend.layouts.app')
@section('title', 'Departments')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">

            {{-- Add Department --}}
            @can('departments.create')
                <div class="col-md-4 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add Department</h4>

                            <form action="{{ route('departments.store') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Department Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="e.g. Cardiology" value="{{ old('name') }}" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3"
                                        placeholder="Short description">{{ old('description') }}</textarea>
                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach (['Active', 'Inactive'] as $status)
                                            <option value="{{ $status }}"
                                                {{ old('status', 'Active') == $status ? 'selected' : '' }}>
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
                                        placeholder="bi-heart-pulse" value="{{ old('icon', '') }}">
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
                                            {{ old('show_on_website', 0) ? 'checked' : '' }}>
                                        Show on the public website home page
                                        <i class="input-helper"></i>
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-success">Save Department</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- Department list --}}
            <div class="@can('departments.create') col-md-8 @else col-md-12 @endcan grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Department List</h4>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Name</th>
                                        <th>Doctors</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($departments as $department)
                                        <tr>
                                            <td>{{ $departments->firstItem() + $loop->index }}</td>
                                            <td>
                                                <strong>{{ $department->name }}</strong>
                                                @if ($department->description)
                                                    <br><small class="text-muted">{{ \Illuminate\Support\Str::limit($department->description, 60) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $department->doctors_count }}</td>
                                            <td>
                                                <span class="badge badge-{{ $department->status === 'Active' ? 'success' : 'secondary' }}">
                                                    {{ $department->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('departments.update')
                                                        <a href="{{ route('departments.edit', $department->id) }}"
                                                            class="btn btn-outline-primary btn-sm mr-2">
                                                            <i class="mdi mdi-pencil"></i> Edit
                                                        </a>
                                                    @endcan

                                                    @can('departments.delete')
                                                        <form action="{{ route('departments.destroy', $department->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this department?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                                <i class="mdi mdi-delete"></i> Delete
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No departments found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">{{ $departments->links() }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection