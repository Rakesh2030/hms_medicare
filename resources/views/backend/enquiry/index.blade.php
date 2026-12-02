@extends('backend.layouts.app')

@section('title', 'Enquiry List')

@section('content')

    <div class="content-wrapper">

        <div class="card">
            <div class="card-body">

                {{-- Page Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Enquiry List</h4>
                        {{-- <p class="text-muted mb-0">
                            View and manage website enquiries submitted by users.
                        </p> --}}
                    </div>

                    <span class="badge badge-info">
                        Total: {{ $enquiry->count() }}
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

                <div class="row">
                    <div class="col-12 table-responsive">

                        <table id="order-listing" class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Name / Company Name</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($enquiry as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $item->name }}</td>

                                        <td>{{ $item->email }}</td>

                                        <td>{{ $item->mobile }}</td>

                                        <td>{{ $item->subject }}</td>

                                        <td style="min-width: 250px; white-space: normal;">
                                            {{ $item->message }}
                                        </td>

                                        <td>
                                            <form action="{{ route('admin.enquiry.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this enquiry?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="mdi mdi-delete"></i>
                                                    Delete
                                                </button>

                                            </form>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="mdi mdi-email-outline" style="font-size: 40px; color: #adb5bd;"></i>

                                            {{-- <h5 class="mt-2">No Enquiries Found</h5> --}}

                                            <p class="text-muted mb-0">
                                                No Enquiries Found
                                            </p>
                                            {{-- <p class="text-muted mb-0">
                                                Website enquiries submitted by users will appear here.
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
