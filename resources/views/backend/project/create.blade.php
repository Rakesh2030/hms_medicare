
@extends('backend.layouts.app')

@section('title', 'Add Project')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Add Project</h4>

                            <a href="{{ route('projects.index') }}"
                                class="btn btn-light btn-sm">
                                Back to List
                            </a>
                        </div>

                        <form action="{{ route('projects.store') }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            {{-- Project Name --}}
                            <div class="form-group">
                                <label for="project_name">Project Name</label>

                                <input type="text"
                                    name="project_name"
                                    id="project_name"
                                    class="form-control"
                                    placeholder="Enter project name"
                                    value="{{ old('project_name') }}"
                                    required>

                                @error('project_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Category --}}
                            <div class="form-group">
                                <label for="category">Category</label>

                                <input type="text"
                                    name="category"
                                    id="category"
                                    class="form-control"
                                    placeholder="Enter project category"
                                    value="{{ old('category') }}"
                                    required>

                                @error('category')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Client --}}
                            <div class="form-group">
                                <label for="client">Client</label>

                                <input type="text"
                                    name="client"
                                    id="client"
                                    class="form-control"
                                    placeholder="Enter client name"
                                    value="{{ old('client') }}"
                                    required>

                                @error('client')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Budget --}}
                            {{-- <div class="form-group">
                                <label for="budget">Budget</label>

                                <input type="number"
                                    name="budget"
                                    id="budget"
                                    class="form-control"
                                    placeholder="Enter project budget"
                                    value="{{ old('budget') }}"
                                    min="0"
                                    step="any"
                                    required>

                                @error('budget')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div> --}}

                            {{-- Start Date --}}
                            <div class="form-group">
                                <label for="start_date">Start Date</label>

                                <input type="date"
                                    name="start_date"
                                    id="start_date"
                                    class="form-control"
                                    value="{{ old('start_date') }}">

                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="form-group">
                                <label for="status">Project Status</label>

                                <select name="status"
                                    id="status"
                                    class="form-control"
                                    required>

                                    <option value="">Select project status</option>

                                    <option value="Pending"
                                        {{ old('status') == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        {{ old('status') == 'In Progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="Completed"
                                        {{ old('status') == 'Completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Project Image --}}
                            <div class="form-group">
                                <label for="image">Project Image</label>

                                <input type="file"
                                    name="image"
                                    id="image"
                                    class="form-control"
                                    accept="image/jpeg,image/png,image/webp">

                                <small class="text-muted">
                                    JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
                                </small>

                                @error('image')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror

                                <div class="mt-3">  
                                    <img id="imagePreview"
                                        src=""
                                        alt="Project image preview"
                                        style="display:none; max-width:200px; max-height:150px; object-fit:contain;">
                                </div>
                            </div>

                            {{-- Buttons --}}
                            <button type="submit" class="btn btn-success mr-2">
                                Save Project
                            </button>

                            <a href="{{ route('projects.index') }}"
                                class="btn btn-light">
                                Cancel
                            </a>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Image Preview --}}
    <script>
        document.getElementById('image').addEventListener('change', function () {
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

@endsection
