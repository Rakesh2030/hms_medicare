@extends('backend.layouts.app')
@section('title', 'Home Page Content')

@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Home Page Content</h4>
                        <small class="text-muted">Edit the texts, images and links of the public home page. Changes go live
                            immediately.</small>
                    </div>

                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                        <i class="mdi mdi-open-in-new"></i> View Website
                    </a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Section</th>
                                <th>Status</th>
                                <th>Last Edited</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sections as $key => $definition)
                                @php $row = $saved->get($key); @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $definition['title'] }}</strong><br>
                                        <small class="text-muted">{{ $definition['description'] }}</small>
                                    </td>
                                    <td>
                                        @if ($row && !$row->is_visible)
                                            <span class="badge badge-secondary">Hidden</span>
                                        @else
                                            <span class="badge badge-success">Visible</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($row)
                                            {{ $row->updated_at->format('d-m-Y h:i A') }}<br>
                                            <small class="text-muted">{{ $row->updatedBy?->name }}</small>
                                        @else
                                            <span class="text-muted">Default content</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ route('home-content.edit', $key) }}"
                                                class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="mdi mdi-pencil"></i> Edit
                                            </a>

                                            <form action="{{ route('home-content.visibility', $key) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                @if ($row && !$row->is_visible)
                                                    <button type="submit" class="btn btn-outline-success btn-sm">
                                                        <i class="mdi mdi-eye"></i> Show
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                        <i class="mdi mdi-eye-off"></i> Hide
                                                    </button>
                                                @endif
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="mdi mdi-information-outline"></i>
                    Department cards come from <a href="{{ route('departments.index') }}">Departments</a> and the doctor
                    list comes from <a href="{{ route('doctors.index') }}">Doctors</a>. Tick "Show on website" there.
                </div>

            </div>
        </div>
    </div>

@endsection
