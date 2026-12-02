@extends('backend.layouts.app')

@section('title', 'Contact List')

@section('content')

    <div class="content-wrapper">

        <div class="card">
            <div class="card-body">

                {{-- Page Header --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Contact Submissions</h4>
                        {{-- <p class="text-muted mb-0">
                            View and manage messages submitted through the contact form.
                        </p> --}}
                    </div>

                    <span class="badge badge-info">
                        Total: {{ $contacts->count() }}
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
                                    <th>Name / Company Name</th>
                                    <th>Email</th>
                                    <th>Contact Number</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($contacts as $index => $contact)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>{{ $contact->name }}</td>

                                        <td>{{ $contact->email }}</td>

                                        <td>{{ $contact->mobile }}</td>

                                        <td>{{ $contact->subject }}</td>

                                        <td style="min-width: 250px; white-space: normal;">
                                            {{ $contact->message }}
                                        </td>

                                        <td>
                                            <form action="{{ route('admin.contact.destroy', $contact->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this contact submission?');">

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

                                            {{-- <h5 class="mt-2">No Contact Submissions Found</h5> --}}

                                            <p class="text-muted mb-0">
                                               No Contact Submissions Found
                                            </p>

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
