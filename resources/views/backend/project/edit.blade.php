@extends('backend.layouts.app')

@section('title', 'Edit Project')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">Edit Project</h4>

                            <a href="{{ route('projects.index') }}" class="btn btn-light btn-sm">
                                Back to List
                            </a>
                        </div>

                        <form action="{{ route('projects.update', $project->id) }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            {{-- Project Name --}}
                            <div class="form-group">
                                <label for="project_name">Project Name</label>

                                <input type="text" name="project_name" id="project_name" class="form-control"
                                    placeholder="Enter project name"
                                    value="{{ old('project_name', $project->project_name) }}" required>

                                @error('project_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Category --}}
                            <div class="form-group">
                                <label for="category">Category</label>

                                <input type="text" name="category" id="category" class="form-control"
                                    placeholder="Enter project category" value="{{ old('category', $project->category) }}"
                                    required>

                                @error('category')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Client --}}
                            <div class="form-group">
                                <label for="client">Client</label>

                                <input type="text" name="client" id="client" class="form-control"
                                    placeholder="Enter client name" value="{{ old('client', $project->client) }}" required>

                                @error('client')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Budget --}}
                            {{-- <div class="form-group">
                                <label for="budget">Budget</label>

                                <input type="number" name="budget" id="budget" class="form-control"
                                    placeholder="Enter project budget" value="{{ old('budget', $project->budget) }}"
                                    min="0" step="any" required>

                                @error('budget')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div> --}}

                            {{-- Start Date --}}
                            <div class="form-group">
                                <label for="start_date">Start Date</label>

                                <input type="date" name="start_date" id="start_date" class="form-control"
                                    value="{{ old('start_date', $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '') }}">

                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="form-group">
                                <label for="status">Project Status</label>

                                <select name="status" id="status" class="form-control" required>

                                    <option value="">Select project status</option>

                                    <option value="Pending"
                                        {{ old('status', $project->status) == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="Completed"
                                        {{ old('status', $project->status) == 'Completed' ? 'selected' : '' }}>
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

                                <input type="file" name="image" id="image" class="form-control"
                                    accept="image/jpeg,image/png,image/webp">

                                <small class="text-muted d-block mt-1">
                                    JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.
                                    Leave empty to keep the current image.
                                </small>

                                @error('image')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror

                                <div class="mt-3">
                                    <img id="imagePreview"
                                        src="{{ $project->image ? asset($project->image) : '' }}"
                                        alt="Project image preview"
                                        style="{{ $project->image ? 'display:block;' : 'display:none;' }} max-width:200px; max-height:150px; object-fit:contain;">

                                </div>
                            </div>

                            {{-- Buttons --}}
                            <button type="submit" class="btn btn-success mr-2">
                                Update Project
                            </button>

                            <a href="{{ route('projects.index') }}" class="btn btn-light">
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
        document.getElementById('image').addEventListener('change', function() {
            const preview = document.getElementById('imagePreview');

            if (this.files && this.files[0]) {
                preview.src = URL.createObjectURL(this.files[0]);
                preview.style.display = 'block';
            } else {
                preview.src = "{{ $project->image ? asset('storage/' . $project->image) : '' }}";
                preview.style.display = "{{ $project->image ? 'block' : 'none' }}";
            }
        });
    </script>

@endsection
