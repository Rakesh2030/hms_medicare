@extends('backend.layouts.app')

@section('title', 'Hospital Dashboard')

@section('content')

    <div class="content-wrapper">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Hospital Dashboard</h4>
                <small class="text-muted">{{ now()->format('l, d F Y') }}</small>
            </div>
        </div>

        @include('backend.hospital-dashboard._widgets', ['hospitalData' => $hospitalData])

    </div>

@endsection
