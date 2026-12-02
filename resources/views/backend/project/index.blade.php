@extends('backend.layouts.app')
@section('title', 'Project Table')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Project List</h4>

                    <a href="{{ route('projects.create') }}" class="btn btn-outline-primary">
                        <i class="mdi mdi-plus"></i> Add Project
                    </a>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Message --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Project Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table id="order-listing" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Project Name</th>
                                    <th>Image</th>
                                    <th>Category</th>
                                    <th>Client</th>
                                    {{-- <th>Budget</th> --}}
                                    <th>Start Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($projects as $project)
                                    <tr>
                                        {{-- Serial Number --}}
                                        <td>{{ $loop->iteration }}</td>

                                        {{-- Project Details --}}
                                        <td>{{ $project->project_name }}</td>

                                        {{-- Project Image --}}
                                        <td>
                                            @if ($project->image)
                                                <img src="{{ asset($project->image) }}"
                                                    alt="{{ $project->project_name }}"
                                                    style="width: 65px; height: 45px; object-fit: cover; border-radius: 5px;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>

                                        

                                        <td>{{ $project->category }}</td>

                                        <td>{{ $project->client }}</td>

                                        {{-- <td>
                                            ₹{{ number_format((float) $project->budget, 2) }}
                                        </td> --}}

                                        <td>
                                            {{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d-m-Y') : 'N/A' }}
                                        </td>

                                        {{-- Status --}}
                                        <td>
                                            @if ($project->status === 'Completed')
                                                <span class="badge badge-success">
                                                    Completed
                                                </span>
                                            @elseif ($project->status === 'In Progress')
                                                <span class="badge badge-warning">
                                                    In Progress
                                                </span>
                                            @elseif ($project->status === 'Pending')
                                                <span class="badge badge-secondary">
                                                    Pending
                                                </span>
                                            @else
                                                <span class="badge badge-light">
                                                    {{ $project->status }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td>
                                            <div class="d-flex align-items-center">

                                                {{-- Edit --}}
                                                <a href="{{ route('projects.edit', $project->id) }}"
                                                    class="btn btn-outline-primary btn-sm mr-2">
                                                    <i class="mdi mdi-pencil"></i> Edit
                                                </a>

                                                {{-- Delete --}}
                                                <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this project?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="mdi mdi-delete"></i> Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No projects found.
                                            <a href="{{ route('projects.create') }}">
                                                Add Project
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
