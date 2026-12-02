@extends('backend.layouts.app')

@section('title', 'New Invoice')

@section('content')

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title mb-0">New Invoice</h4>
                            <a href="{{ route('invoices.index') }}" class="btn btn-light btn-sm">Back to List</a>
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

                        <div class="alert alert-info py-2">
                            <i class="mdi mdi-information-outline"></i>
                            The invoice is saved as a <strong>Draft</strong> first. Review it, then issue it to lock it
                            and start taking payments.
                        </div>

                        <form action="{{ route('invoices.store') }}" method="POST">
                            @csrf

                            @include('backend.invoices._form')

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success mr-2">Save Draft</button>
                                <a href="{{ route('invoices.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
