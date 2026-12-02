@extends('backend.layouts.app')

@section('title', 'Career Applications')

@section('content')

    <div class="content-wrapper">

        <div class="card">
            <div class="card-body">

                {{-- Page Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Career Applications</h4>
                        {{-- <p class="text-muted mb-0">
                            Manage submitted career applications.
                        </p> --}}
                    </div>

                    <span class="badge badge-info">
                        Total: {{ $career->count() }}
                    </span>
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

                {{-- Error Message --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="row">
                    <div class="col-12 table-responsive">

                        <table id="order-listing" class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>State</th>
                                    <th>District</th>
                                    <th>Pin Code</th>
                                    <th>Contact Number</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($career as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            {{ $item->name }}
                                        </td>

                                        <td>
                                            {{ $item->email }}
                                        </td>

                                        <td>
                                            {{ $item->state }}
                                        </td>

                                        <td>
                                            {{ $item->district }}
                                        </td>

                                        <td>
                                            {{ $item->pin_code }}
                                        </td>

                                        <td>
                                            {{ $item->mobile }}
                                        </td>

                                        <td>
                                            <div class="d-flex">

                                                {{-- Delete Application --}}
                                                <form action="{{ route('admin.career.destroy', $item->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this career application?');">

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
                                        <td colspan="8" class="text-center py-5">
                                            <i class="mdi mdi-file-document-outline"
                                                style="font-size: 40px; color: #adb5bd;"></i>

                                            {{-- <h5 class="mt-2">No Career Applications Found</h5> --}}

                                            <p class="text-muted mb-0">
                                                No Career Applications Found
                                            </p>
                                            {{-- <p class="text-muted mb-0">
                                                Submitted career applications will appear here.
                                            </p> --}}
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
