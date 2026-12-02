@extends('backend.layouts.app')
@section('title', 'Edit Service — ' . $service->name)

@section('content')

    <div class="content-wrapper">

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7 grid-margin">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h4 class="card-title mb-0">Edit Service</h4>
                            <a href="{{ route('hospital-services.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="mdi mdi-arrow-left"></i> Back to Services
                            </a>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('hospital-services.update', $service->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">

                                {{-- Service Code (read-only) --}}
                                <div class="col-md-4 form-group">
                                    <label>Service Code</label>
                                    <input type="text" class="form-control" value="{{ $service->service_code }}"
                                        readonly>
                                    <small class="text-muted">Auto-generated, cannot be changed.</small>
                                </div>

                                {{-- Name --}}
                                <div class="col-md-8 form-group">
                                    <label for="name">Service Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $service->name) }}" required>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Category --}}
                                <div class="col-md-6 form-group">
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                    <select name="category" id="category"
                                        class="form-control @error('category') is-invalid @enderror" required>
                                        <option value="">— Select Category —</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}"
                                                {{ old('category', $service->category) == $cat ? 'selected' : '' }}>
                                                {{ $cat }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Department --}}
                                <div class="col-md-6 form-group">
                                    <label for="department_id">Department</label>
                                    <select name="department_id" id="department_id"
                                        class="form-control @error('department_id') is-invalid @enderror">
                                        <option value="">— None —</option>
                                        @foreach ($departments as $dept)
                                            <option value="{{ $dept->id }}"
                                                {{ old('department_id', $service->department_id) == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('department_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Price --}}
                                <div class="col-md-6 form-group">
                                    <label for="price">Price (₹) <span class="text-danger">*</span></label>
                                    <input type="number" name="price" id="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $service->price) }}" min="0" step="0.01" required>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Status --}}
                                <div class="col-md-6 form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach (['Active', 'Inactive'] as $s)
                                            <option value="{{ $s }}"
                                                {{ old('status', $service->status) == $s ? 'selected' : '' }}>
                                                {{ $s }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div class="col-md-12 form-group">
                                    <label for="description">Description</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                        rows="4">{{ old('description', $service->description) }}</textarea>
                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>{{-- /.row --}}

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-content-save"></i> Update Service
                                </button>

                                @can('hospital-services.delete')
                                    <form action="{{ route('hospital-services.destroy', $service->id) }}" method="POST"
                                        onsubmit="return confirm('Permanently delete this service?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="mdi mdi-delete"></i> Delete Service
                                        </button>
                                    </form>
                                @endcan
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
