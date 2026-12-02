<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Reset Password | Chroma Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/admin/vendors/iconfonts/simple-line-icon/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendor.bundle.addons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">

    <link rel="shortcut icon" href="{{ asset('assets/admin/images/favicon.png') }}">
</head>

<body>
    <div class="container-scroller">
        <div class="container-fluid page-body-wrapper full-page-wrapper">
            <div class="content-wrapper d-flex align-items-center auth auth-bg-1 theme-one">

                <div class="row w-100 mx-auto">
                    <div class="col-lg-4 mx-auto">

                        <div class="auto-form-wrapper">

                            <h4 class="text-center mb-2">Reset Password</h4>
                            <p class="text-center text-muted mb-4">
                                Enter your new password below.
                            </p>

                            {{-- Success message --}}
                            @if (session('status'))
                                <div class="alert alert-success">
                                    {{ session('status') }}
                                </div>
                            @endif

                            {{-- Validation errors --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0 pl-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif


                            <form method="POST" action="{{ route('password.change.post') }}">
                                @csrf

                                {{-- Success message --}}
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                {{-- Validation errors --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0 pl-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- Current password --}}
                                <div class="form-group">
                                    <label class="label">Current Password</label>
                                    <div class="input-group">
                                        <input type="password" name="current_password" class="form-control"
                                            placeholder="Enter current password" required>

                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="mdi mdi-lock-outline"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- New password --}}
                                <div class="form-group">
                                    <label class="label">New Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password" class="form-control"
                                            placeholder="Enter new password" required>

                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="mdi mdi-lock-outline"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Confirm password --}}
                                <div class="form-group">
                                    <label class="label">Confirm Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Confirm new password" required>

                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="mdi mdi-lock-check-outline"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Submit --}}
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary submit-btn btn-block">
                                        Update Password
                                    </button>
                                </div>

                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.login') }}" class="text-black text-small">
                                        Back to Login
                                    </a>
                                </div>
                            </form>

                        </div>

                        <p class="footer-text text-center mt-4">
                            Copyright © 2018 Bootstrapdash. All rights reserved.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('assets/admin/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/vendor.bundle.addons.js') }}"></script>
</body>

</html>
