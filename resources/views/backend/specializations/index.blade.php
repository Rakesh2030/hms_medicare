@extends('backend.layouts.app')
@section('title', 'Specializations')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">

            {{-- Add Specialization --}}
            @can('specializations.create')
                <div class="col-md-4 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add Specialization</h4>

                            <form action="{{ route('specializations.store') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Specialization Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="e.g. Interventional Cardiology" value="{{ old('name') }}" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Short description">{{ old('description') }}</textarea>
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

                                <button type="submit" class="btn btn-success">Save Specialization</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- Specialization list --}}
            <div class="@can('specializations.create') col-md-8 @else col-md-12 @endcan grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Specialization List</h4>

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
                                    @forelse ($specializations as $specialization)
                                        <tr>
                                            <td>{{ $specializations->firstItem() + $loop->index }}</td>
                                            <td>
                                                <strong>{{ $specialization->name }}</strong>
                                                @if ($specialization->description)
                                                    <br><small
                                                        class="text-muted">{{ \Illuminate\Support\Str::limit($specialization->description, 60) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $specialization->doctors_count }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $specialization->status === 'Active' ? 'success' : 'secondary' }}">
                                                    {{ $specialization->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('specializations.update')
                                                        <a href="{{ route('specializations.edit', $specialization->id) }}"
                                                            class="btn btn-outline-primary btn-sm mr-2">
                                                            <i class="mdi mdi-pencil"></i> Edit
                                                        </a>
                                                    @endcan

                                                    @can('specializations.delete')
                                                        <form
                                                            action="{{ route('specializations.destroy', $specialization->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this specialization?');">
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
                                            <td colspan="5" class="text-center">No specializations found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">{{ $specializations->links() }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
