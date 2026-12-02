@extends('site.layout.main')
@section('title', 'Patient Login')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="breadcrumbs">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="bi bi-house"></i> Home</a></li>
                    <li class="breadcrumb-item active current">Login</li>
                </ol>
            </nav>
        </div>
        <div class="title-wrapper">
            <h1>Patient Login</h1>
            <p>Log in to book and manage your appointments.</p>
        </div>
    </div>

    <!-- Login Section -->
    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h4 class="mb-4 text-center fw-semibold">Sign In</h4>

                            <form method="POST" action="{{ route('patient.login') }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}"
                                           placeholder="you@example.com" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                           id="password" name="password" placeholder="Your password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">Log In</button>
                                </div>
                            </form>

                            <hr class="my-4">

                            <p class="text-center mb-0">
                                Don't have an account?
                                <a href="{{ route('patient.register') }}" class="fw-semibold">Register here</a>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main>
@endsection
