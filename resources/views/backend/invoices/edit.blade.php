@extends('backend.layouts.app')

@section('title', 'Edit Invoice')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">
                                Edit Invoice
                                <small class="text-muted">&mdash; {{ $invoice->invoice_no }} (Draft)</small>
                            </h4>
                            <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-light btn-sm">Back</a>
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

                        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            @include('backend.invoices._form')

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Changes</button>
                                <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
