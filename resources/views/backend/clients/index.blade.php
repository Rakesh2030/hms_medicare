@extends('backend.layouts.app')

@section('title', 'Clients List')

@section('content')

    <div class="content-wrapper">

        <div class="card">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Clients List</h4>
                        <p class="text-muted mb-0">
                            Manage your client names and logos.
                        </p>
                    </div>

                    <div>
                        <span class="badge badge-info mr-2">
                            Total: {{ $clients->count() }}
                        </span>

                        <a href="{{ route('admin.clients.create') }}" class="btn btn-outline-primary">
                            <i class="mdi mdi-plus"></i> Add Client
                        </a>
                    </div>
                </div>

                {{-- Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}

                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                @endif

                {{-- Clients Table --}}
                <div class="row">
                    <div class="col-12 table-responsive">

                        <table id="order-listing" class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Client Name</th>
                                    <th>Client Logo</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($clients as $index => $client)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $client->title }}</td>

                                        <td>
                                            @if (!empty($client->image))
                                                <img src="{{ asset($client->image) }}" alt="{{ $client->title }}"
                                                    style="width: 100px; height: 55px;
                                                       object-fit: contain;
                                                       border-radius: 5px;">
                                            @else
                                                <span class="text-muted">
                                                    No image available
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">

                                                {{-- Edit --}}
                                                <a href="{{ route('admin.clients.edit', $client->id) }}"
                                                    class="btn btn-outline-primary btn-sm mr-2">
                                                    <i class="mdi mdi-pencil"></i>
                                                    Edit
                                                </a>

                                                {{-- Delete --}}
                                                <form action="{{ route('admin.clients.destroy', $client->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this client?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="mdi mdi-delete"></i>
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4" class="text-center py-5">

                                            <i class="mdi mdi-domain" style="font-size: 40px; color: #adb5bd;"></i>

                                            <h5 class="mt-2">No Clients Found</h5>

                                            <p class="text-muted mb-3">
                                                Add your first client to display it here.
                                            </p>

                                            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary btn-sm">
                                                <i class="mdi mdi-plus"></i>
                                                Add Client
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
