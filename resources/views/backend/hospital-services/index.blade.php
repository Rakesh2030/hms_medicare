@extends('backend.layouts.app')
@section('title', 'Hospital Services')

@section('content')

    <div class="content-wrapper">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        <div class="row">

            {{-- ── Add Service Form ── --}}
            @can('hospital-services.create')
                <div class="col-md-4 grid-margin">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add Service</h4>

                            <form action="{{ route('hospital-services.store') }}" method="POST">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Service Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name"
                                        class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                        placeholder="e.g. Blood Test" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                    <select name="category" id="category"
                                        class="form-control @error('category') is-invalid @enderror" required>
                                        <option value="">— Select Category —</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                                {{ $cat }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="department_id">Department</label>
                                    <select name="department_id" id="department_id"
                                        class="form-control @error('department_id') is-invalid @enderror">
                                        <option value="">— None —</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->id }}"
                                                {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="price">Price (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="price" id="price"
                                        class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}"
                                        min="0" step="0.01" required>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                        rows="3" placeholder="Short description">{{ old('description') }}</textarea>
                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach (['Active', 'Inactive'] as $s)
                                            <option value="{{ $s }}"
                                                {{ old('status', 'Active') == $s ? 'selected' : '' }}>
                                                {{ $s }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-success">Save Service</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- ── Service List ── --}}
            <div class="@can('hospital-services.create') col-md-8 @else col-md-12 @endcan grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Hospital Services</h4>

                        {{-- Search / Filter --}}
                        <form method="GET" action="{{ route('hospital-services.index') }}" class="mb-3">
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Search name or code…" value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-control">
                                        <option value="">All Categories</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}"
                                                {{ request('category') == $cat ? 'selected' : '' }}>
                                                {{ $cat }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        @foreach (['Active', 'Inactive'] as $s)
                                            <option value="{{ $s }}"
                                                {{ request('status') == $s ? 'selected' : '' }}>
                                                {{ $s }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex gap-1">
                                    <button type="submit" class="btn btn-primary btn-sm w-50">
                                        <i class="mdi mdi-magnify"></i> Filter
                                    </button>
                                    <a href="{{ route('hospital-services.index') }}"
                                        class="btn btn-outline-secondary btn-sm w-50">
                                        Clear
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Department</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($services as $service)
                                        <tr>
                                            <td>{{ $services->firstItem() + $loop->index }}</td>
                                            <td><code>{{ $service->service_code }}</code></td>
                                            <td>
                                                <strong>{{ $service->name }}</strong>
                                                @if ($service->description)
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ Str::limit($service->description, 50) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-info">{{ $service->category }}</span>
                                            </td>
                                            <td>{{ $service->department?->name ?? '—' }}</td>
                                            <td>₹{{ number_format($service->price, 2) }}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $service->status === 'Active' ? 'success' : 'secondary' }}">
                                                    {{ $service->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('hospital-services.update')
                                                        <a href="{{ route('hospital-services.edit', $service->id) }}"
                                                            class="btn btn-outline-primary btn-sm mr-2">
                                                            <i class="mdi mdi-pencil"></i> Edit
                                                        </a>
                                                    @endcan

                                                    @can('hospital-services.delete')
                                                        <form action="{{ route('hospital-services.destroy', $service->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Delete this service? This cannot be undone.');">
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
                                            <td colspan="8" class="text-center text-muted py-4">
                                                No services found.
                                                @if (request()->hasAny(['search', 'category', 'status']))
                                                    <a href="{{ route('hospital-services.index') }}">Clear filters</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">{{ $services->links() }}</div>

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
