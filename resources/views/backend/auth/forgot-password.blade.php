<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Forgot Password | Chroma Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/simple-line-icon/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendor.bundle.addons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/admin/images/favicon.png') }}">
</head>
<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth auth-bg-1 theme-one">
                <div class="row w-100 mx-auto"><div class="col-lg-4 mx-auto"><div class="auto-form-wrapper">
                    <h4 class="text-center mb-2">Forgot Password</h4>
                    <p class="text-center text-muted mb-4">Enter your email address and we will send a reset link.</p>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    <form method="POST" action="{{ route('admin.forgot.password') }}">
                        @csrf
                        <div class="form-group">
                            <label class="label">Email Address</label>
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                                <div class="input-group-append"><span class="input-group-text"><i class="mdi mdi-email-outline"></i></span></div>
                            </div>
                            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="form-group"><button type="submit" class="btn btn-primary submit-btn btn-block">Email Password Reset Link</button></div>
                        <div class="text-center mt-3"><a href="{{ route('admin.login') }}" class="text-black text-small">Back to Login</a></div>
                    </form>
                </div></div></div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/admin/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/vendor.bundle.addons.js') }}"></script>
</body>
</html>
