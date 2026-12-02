<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MediCare</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet"
        href="{{ asset('assets/admin/vendors/iconfonts/simple-line-icon/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendor.bundle.addons.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/style.css') }}">
    <!-- endinject -->
    <link rel="shortcut icon" href="{{ asset('assets/admin/images/essel.svg') }}" />
    <style>
        /* Essel Projects sidebar: scoped styles preserve the rest of the admin layout. */
        :root {
            --ep-sidebar-width: 246px;
            --ep-sidebar-bg: #101a34;
            --ep-sidebar-text: #d6deef;
        }

        .ep-sidebar {
            /* width: var(--ep-sidebar-width) !important; */
            min-width: var(--ep-sidebar-width);
            background: var(--ep-sidebar-bg) !important;
            color: var(--ep-sidebar-text);
            border-right: 1px solid rgba(255, 255, 255, .05);
            box-shadow: 5px 0 22px rgba(14, 25, 49, .08);
            overflow: hidden;
        }

        .ep-sidebar-brand {
            min-height: 86px;
            padding: 17px 0;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(210, 224, 255, .12);
            margin: 0 21px 8px;
        }

        .ep-brand-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            text-decoration: none !important;
        }

        .ep-brand-logo {
            display: block;
            width: 38px;
            height: 42px;
            object-fit: contain;
            flex: 0 0 38px;
        }

        .ep-brand-name {
            color: #f7f9ff;
            font-size: 15px;
            line-height: 1.25;
            font-weight: 700;
            letter-spacing: -.2px;
            white-space: nowrap;
        }

        .ep-brand-name small {
            display: block;
            color: #d1d9e9;
            font-size: 12px;
            font-weight: 400;
            margin-top: 2px;
        }

        .ep-sidebar-scroll {
            height: calc(100% - 95px);
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0 10px 24px;
        }

        .ep-sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .ep-sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .18);
            border-radius: 8px;
        }

        .ep-nav-section {
            padding: 0 0 12px;
            margin: 0 0 12px;
            border-bottom: 1px solid rgba(210, 224, 255, .12);
        }

        .ep-nav-section-last {
            border-bottom: 0;
        }

        .ep-section-title {
            color: #b8c5dd;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: .65px;
            margin: 14px 12px 10px;
            line-height: 1.4;
        }

        .ep-nav {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .ep-sidebar .ep-nav .nav-item {
            width: 100%;
            margin: 0;
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 46px;
            padding: 10px 17px !important;
            border-radius: 8px;
            color: var(--ep-sidebar-text) !important;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.35;
            transition: background .18s ease, color .18s ease;
            background: transparent;
            white-space: normal;
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link .ep-menu-icon {
            width: 20px;
            min-width: 20px;
            font-size: 20px;
            line-height: 1;
            text-align: center;
            color: #d2dced;
            margin: 0 !important;
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link .menu-title {
            color: inherit;
            font-size: 14px;
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff !important;
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link:hover .ep-menu-icon {
            color: #fff;
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link.active {
            background: linear-gradient(110deg, #1673ed 0%, #0754c5 100%) !important;
            color: #fff !important;
            box-shadow: 0 5px 13px rgba(0, 82, 198, .22);
        }

        .ep-sidebar .ep-nav .nav-link.ep-nav-link.active .ep-menu-icon {
            color: #fff;
        }

        @media (min-width:992px) {
            .sidebar-icon-only .ep-sidebar {
                width: 70px !important;
                min-width: 70px;
            }

            .sidebar-icon-only .ep-sidebar .ep-sidebar-brand {
                padding-left: 10px;
                padding-right: 10px;
                margin-left: 0;
                margin-right: 0;
                justify-content: center;
            }

            .sidebar-icon-only .ep-sidebar .ep-brand-name,
            .sidebar-icon-only .ep-sidebar .ep-section-title,
            .sidebar-icon-only .ep-sidebar .menu-title {
                display: none !important;
            }

            .sidebar-icon-only .ep-sidebar .ep-nav .nav-link.ep-nav-link {
                justify-content: center;
                padding: 12px 8px !important;
            }
        }

        @media (max-width:991px) {
            .ep-sidebar {
                z-index: 1001;
            }

            .ep-sidebar-brand {
                margin-left: 18px;
                margin-right: 18px;
            }
        }
    </style>

</head>

<body>

    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
                <a class="navbar-brand brand-logo" href="{{ route('admin.index') }}">
                    {{-- <img src="images/logo.svg" alt="logo" /> --}}
                    <img src="https://esselprojects.com/essel.svg" alt="logo" />
                </a>
                <a class="navbar-brand brand-logo-mini" href="{{ route('admin.index') }}">
                    {{-- <img src="images/logo-mini.svg" alt="logo" /> --}}
                    <img src="https://esselprojects.com/essel.svg" alt="logo" />
                </a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-center">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class="mdi mdi-menu"></span>
                </button>
                {{-- <ul class="navbar-nav d-none d-md-block">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" id="LanguageDropdown" href="#" data-toggle="dropdown"
                            aria-expanded="false">
                            <i class="flag-icon flag-icon-us"></i>
                            English
                        </a>
                        <div class="dropdown-menu navbar-dropdown pb-0" aria-labelledby="LanguageDropdown">
                            <a class="dropdown-item preview-item px-3 py-0">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon">
                                        <i class="flag-icon flag-icon-cn"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="font-weight-light mb-0 small-text">
                                        Chinese
                                    </p>
                                </div>
                            </a>
                            <a class="dropdown-item preview-item px-3 py-0">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon">
                                        <i class="flag-icon flag-icon-es"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="font-weight-light mb-0 small-text">
                                        Spanish
                                    </p>
                                </div>
                            </a>
                            <a class="dropdown-item preview-item px-3 py-0">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon">
                                        <i class="flag-icon flag-icon-bl"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="font-weight-light mb-0 small-text">
                                        French
                                    </p>
                                </div>
                            </a>
                            <a class="dropdown-item preview-item px-3 py-0">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon">
                                        <i class="flag-icon flag-icon-ae"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <p class="font-weight-light mb-0 small-text">
                                        Arabic
                                    </p>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul> --}}
                <ul class="navbar-nav navbar-nav-right">
                    {{-- <li class="nav-item search-wrapper d-none d-md-block">
                        <form action="#">
                            <div class="form-group mb-0">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="mdi mdi-magnify"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Search">
                                </div>
                            </div>
                        </form>
                    </li> --}}
                    <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
                        <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown"
                            aria-expanded="false">
                            <div class="dropdown-toggle-wrapper">
                                <div class="inner">
                                    {{-- <img class="img-xs rounded-circle" src="images/faces/face1.jpg" alt="Profile image"> --}}
                                    <img class="img-xs rounded-circle"
                                        src="https://raysitworld.com/assets/img/logo1.png" alt="Profile image">
                                </div>
                                <div class="inner">
                                    <div class="inner">
                                        <span class="profile-text font-weight-bold">Admin</span>
                                        <small class="profile-text small">Admin</small>
                                    </div>
                                    <div class="inner">
                                        <div class="icon-wrapper">
                                            <i class="mdi mdi-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                            <a class="dropdown-item p-0">
                                <div class="d-flex border-bottom">
                                    {{-- <div class="py-3 px-4 d-flex align-items-center justify-content-center">
                                        <i class="mdi mdi-bookmark-plus-outline mr-0 text-gray"></i>
                                    </div>
                                    <div
                                        class="py-3 px-4 d-flex align-items-center justify-content-center border-left border-right">
                                        <i class="mdi mdi-account-outline mr-0 text-gray"></i>
                                    </div>
                                    <div class="py-3 px-4 d-flex align-items-center justify-content-center">
                                        <i class="mdi mdi-alarm-check mr-0 text-gray"></i>
                                    </div> --}}
                                </div>
                            </a>
                            {{-- <a class="dropdown-item mt-2" href="#">
                                Manage Accounts
                            </a> --}}
                            <a href="{{ route('password.change') }}" class="dropdown-item">
                                Change Password
                            </a>
                            {{-- <form action="{{ route('password.reset',['token' => session('password_reset_token')]) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    <button type="submit" class="dropdown-item">
                                        Change Password
                                    </button>
                                </form> --}}
                            {{-- <a class="dropdown-item">
                                Check Inbox
                            </a> --}}
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="dropdown-item">
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </li>
                    {{-- <li class="nav-item dropdown">
                        <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#"
                            data-toggle="dropdown">
                            <i class="mdi mdi-bell-outline"></i>
                            <span class="count">4</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                            aria-labelledby="notificationDropdown">
                            <a class="dropdown-item">
                                <p class="mb-0 font-weight-normal float-left">You have 4 new notifications
                                </p>
                                <span class="badge badge-pill badge-warning float-right">View all</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-success">
                                        <i class="mdi mdi-alert-circle-outline mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-medium text-dark">Application Error</h6>
                                    <p class="font-weight-light small-text">
                                        Just now
                                    </p>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-warning">
                                        <i class="mdi mdi-comment-text-outline mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-medium text-dark">Settings</h6>
                                    <p class="font-weight-light small-text">
                                        Private message
                                    </p>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-info">
                                        <i class="mdi mdi-email-outline mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-medium text-dark">New user registration</h6>
                                    <p class="font-weight-light small-text">
                                        2 days ago
                                    </p>
                                </div>
                            </a>
                        </div>
                    </li> --}}
                    {{-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle count-indicator" id="messageDropdown" href="#"
                            data-toggle="dropdown" aria-expanded="false">
                            <i class="mdi mdi-email-outline"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                            aria-labelledby="messageDropdown">
                            <div class="dropdown-item">
                                <p class="mb-0 font-weight-normal float-left">You have 7 unread mails
                                </p>
                                <span class="badge badge-info badge-pill float-right">View all</span>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <img src="images/faces/face4.jpg" alt="image" class="profile-pic">
                                </div>
                                <div class="preview-item-content flex-grow">
                                    <h6 class="preview-subject ellipsis font-weight-medium text-dark">David Grey
                                        <span class="float-right font-weight-light small-text">1 Minutes ago</span>
                                    </h6>
                                    <p class="font-weight-light small-text">
                                        The meeting is cancelled
                                    </p>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <img src="images/faces/face2.jpg" alt="image" class="profile-pic">
                                </div>
                                <div class="preview-item-content flex-grow">
                                    <h6 class="preview-subject ellipsis font-weight-medium text-dark">Tim Cook
                                        <span class="float-right font-weight-light small-text">15 Minutes ago</span>
                                    </h6>
                                    <p class="font-weight-light small-text">
                                        New product launch
                                    </p>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <img src="images/faces/face3.jpg" alt="image" class="profile-pic">
                                </div>
                                <div class="preview-item-content flex-grow">
                                    <h6 class="preview-subject ellipsis font-weight-medium text-dark"> Johnson
                                        <span class="float-right font-weight-light small-text">18 Minutes ago</span>
                                    </h6>
                                    <p class="font-weight-light small-text">
                                        Upcoming board meeting
                                    </p>
                                </div>
                            </a>
                        </div>
                    </li> --}}
                    <li class="nav-item dropdown color-setting d-none d-md-block">
                        <a class="nav-link count-indicator" href="#">
                            <i class="mdi mdi-invert-colors"></i>
                        </a>
                    </li>
                </ul>
                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button"
                    data-toggle="offcanvas">
                    <span class="mdi mdi-menu"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_settings-panel.html -->
            <div class="theme-setting-wrapper">
                <div id="theme-settings" class="settings-panel">
                    <i class="settings-close mdi mdi-close"></i>
                    <div class="d-flex align-items-center justify-content-between border-bottom">
                        <p class="settings-heading font-weight-bold border-top-0 mb-3 pl-3 pt-0 border-bottom-0 pb-0">
                            Template Skins</p>
                    </div>
                    <div class="sidebar-bg-options" id="sidebar-light-theme">
                        <div class="img-ss rounded-circle bg-light border mr-3"></div>Light
                    </div>
                    <div class="sidebar-bg-options selected" id="sidebar-dark-theme">
                        <div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark
                    </div>
                    <p class="settings-heading font-weight-bold mt-2">Header Skins</p>
                    <div class="color-tiles mx-0 px-4">
                        <div class="tiles primary"></div>
                        <div class="tiles success"></div>
                        <div class="tiles warning"></div>
                        <div class="tiles danger"></div>
                        <div class="tiles pink"></div>
                        <div class="tiles info"></div>
                        <div class="tiles dark"></div>
                        <div class="tiles default"></div>
                    </div>
                </div>
            </div>
            <!-- partial -->
            <!-- partial:partials/_sidebar.html -->
            <nav class="sidebar sidebar-offcanvas sidebar-dark ep-sidebar" id="sidebar" aria-label="Main navigation">
                <div class="ep-sidebar-brand">
                    <a href="{{ route('admin.index') }}" class="ep-brand-link">
                        <img src="https://esselprojects.com/essel.svg" alt="Essel Projects logo"
                            class="ep-brand-logo">
                        <span class="ep-brand-name">MediCare</span>
                    </a>
                </div>
                <div class="ep-sidebar-scroll">
                    <div class="ep-nav-section">
                        <p class="ep-section-title">MAIN</p>
                        <ul class="nav ep-nav">
                            {{-- <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}"
                                    href="{{ route('admin.index') }}"><i class="mdi mdi-home ep-menu-icon"></i><span
                                        class="menu-title">Dashboard</span></a></li> --}}

                            @can('dashboard.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('hospital-dashboard') ? 'active' : '' }}"
                                        href="{{ route('hospital-dashboard') }}"><i
                                            class="mdi mdi-view-dashboard ep-menu-icon"></i><span
                                            class="menu-title">Hospital Dashboard</span></a></li>
                            @endcan

                            @can('content.manage')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('home-content.*') ? 'active' : '' }}"
                                        href="{{ route('home-content.index') }}"><i
                                            class="mdi mdi-web ep-menu-icon"></i><span class="menu-title">Home
                                            Page</span></a></li>
                            @endcan

                            <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('hero.index') ? 'active' : '' }}"
                                    href="{{ route('hero.index') }}"><i class="mdi mdi-home ep-menu-icon"></i><span
                                        class="menu-title">Hero section </span></a></li>
                            @can('patients.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}"
                                        href="{{ route('patients.index') }}"><i
                                            class="mdi mdi-account-multiple ep-menu-icon"></i><span
                                            class="menu-title">Patients</span></a></li>
                            @endcan
                            @can('patient-appointments.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('patient-appointments.*') ? 'active' : '' }}"
                                        href="{{ route('patient-appointments.index') }}"><i
                                            class="mdi mdi-calendar-clock ep-menu-icon"></i><span
                                            class="menu-title">Patient Appointments</span></a></li>
                            @endcan

                            @can('appointment-requests.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('appointment-requests.*') ? 'active' : '' }}"
                                        href="{{ route('appointment-requests.index') }}"><i
                                            class="mdi mdi-calendar-question ep-menu-icon"></i><span
                                            class="menu-title">Online Requests
                                            @php $pendingRequests = \App\Models\AppointmentRequest::where('status', 'Pending')->count(); @endphp
                                            @if ($pendingRequests > 0)
                                                <span class="badge badge-warning ml-1">{{ $pendingRequests }}</span>
                                            @endif
                                        </span></a></li>
                            @endcan

                            @can('hospital-services.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('hospital-services.*') ? 'active' : '' }}"
                                        href="{{ route('hospital-services.index') }}"><i
                                            class="mdi mdi-medical-bag ep-menu-icon"></i><span class="menu-title">Hospital
                                            Services</span></a></li>
                            @endcan

                            @can('rooms.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('rooms.*') ? 'active' : '' }}"
                                        href="{{ route('rooms.index') }}"><i
                                            class="mdi mdi-bed-empty ep-menu-icon"></i><span class="menu-title">Rooms &
                                            Beds</span></a></li>
                            @endcan

                            @can('room-types.manage')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('room-types.*') ? 'active' : '' }}"
                                        href="{{ route('room-types.index') }}"><i
                                            class="mdi mdi-home-city ep-menu-icon"></i><span class="menu-title">Room
                                            Types</span></a></li>
                            @endcan
                            @can('admissions.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('admissions.*') ? 'active' : '' }}"
                                        href="{{ route('admissions.index') }}"><i
                                            class="mdi mdi-hospital-building ep-menu-icon"></i><span
                                            class="menu-title">Admissions</span></a></li>
                            @endcan

                            @can('staff.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}"
                                        href="{{ route('staff.index') }}"><i
                                            class="mdi mdi-account-group ep-menu-icon"></i><span
                                            class="menu-title">Staff</span></a></li>
                            @endcan

                            @can('invoices.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('invoices.*') || request()->routeIs('payments.*') ? 'active' : '' }}"
                                        href="{{ route('invoices.index') }}"><i
                                            class="mdi mdi-receipt ep-menu-icon"></i><span
                                            class="menu-title">Billing</span></a></li>
                            @endcan

                            @can('doctors.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}"
                                        href="{{ route('doctors.index') }}"><i
                                            class="mdi mdi-doctor ep-menu-icon"></i><span
                                            class="menu-title">Doctors</span></a></li>
                            @endcan

                            @can('departments.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}"
                                        href="{{ route('departments.index') }}"><i
                                            class="mdi mdi-hospital-building ep-menu-icon"></i><span
                                            class="menu-title">Departments</span></a></li>
                            @endcan

                            @can('specializations.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('specializations.*') ? 'active' : '' }}"
                                        href="{{ route('specializations.index') }}"><i
                                            class="mdi mdi-stethoscope ep-menu-icon"></i><span
                                            class="menu-title">Specializations</span></a></li>
                            @endcan
                            {{-- <li class="nav-item">
                                <a class="nav-link ep-nav-link {{ request()->routeIs('admin.slider.*') ? 'active' : '' }}"
                                    href="{{ route('admin.slider.index') }}">
                                    <i class="menu-icon icon-grid"></i>
                                    <span class="menu-title">Slider</span>
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('admin.project') ? 'active' : '' }}"
                                    href="{{ route('projects.index') }}"><i
                                        class="mdi mdi-folder-outline ep-menu-icon"></i><span
                                        class="menu-title">Projects</span></a></li> --}}
                            {{-- <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}"
                                    href="{{ route('admin.clients.index') }}"><i
                                        class="mdi mdi-account-multiple-outline ep-menu-icon"></i><span
                                        class="menu-title">Clients</span></a></li> --}}
                            {{-- <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('admin.enquiry') ? 'active' : '' }}"
                                    href="{{ route('admin.enquiry') }}"><i
                                        class="mdi mdi-email-outline ep-menu-icon"></i><span
                                        class="menu-title">Enquiry</span></a></li> --}}
                            {{-- <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('admin.career') ? 'active' : '' }}"
                                    href="{{ route('admin.career') }}"><i
                                        class="mdi mdi-briefcase-outline ep-menu-icon"></i><span
                                        class="menu-title">Career</span></a></li> --}}
                            {{-- <li class="nav-item"><a
                                    class="nav-link ep-nav-link {{ request()->routeIs('admin.contact') ? 'active' : '' }}"
                                    href="{{ route('admin.contact') }}"><i class="menu-icon icon-phone"></i><span
                                        class="menu-title">Contact</span></a></li> --}}
                            {{-- @can('content.manage')
                                <li class="nav-item"><a class="nav-link ep-nav-link {{ request()->routeIs('admin.content.*') ? 'active' : '' }}" href="{{ route('admin.content.index') }}"><i class="mdi mdi-file-document-box ep-menu-icon"></i><span class="menu-title">Homepage Content</span></a></li>
                            @endcan
                            @can('appointments.view')
                                <li class="nav-item"><a class="nav-link ep-nav-link" href="{{ route('admin.appointments.index') }}"><i class="mdi mdi-calendar-check ep-menu-icon"></i><span class="menu-title">Appointments</span></a></li>
                            @endcan
                            @can('messages.view')
                                <li class="nav-item"><a class="nav-link ep-nav-link" href="{{ route('admin.messages.index') }}"><i class="mdi mdi-email-outline ep-menu-icon"></i><span class="menu-title">Messages</span></a></li>
                            @endcan --}}
                        </ul>
                    </div>
                    {{-- <div class="ep-nav-section">
                        <p class="ep-section-title">WEBSITE MANAGEMENT</p>
                        <ul class="nav ep-nav">
                            <li class="nav-item"><a class="nav-link ep-nav-link" href="#"><i
                                        class="mdi mdi-bookmark-outline ep-menu-icon"></i><span
                                        class="menu-title">Banners</span></a></li>
                            <li class="nav-item"><a class="nav-link ep-nav-link" href="#"><i
                                        class="mdi mdi-file-document-outline ep-menu-icon"></i><span
                                        class="menu-title">Pages</span></a></li>
                        </ul>
                    </div> --}}
                    <div class="ep-nav-section ep-nav-section-last">
                        <p class="ep-section-title">SETTINGS</p>
                        <ul class="nav ep-nav">
                            @can('settings.view')
                                <li class="nav-item"><a
                                        class="nav-link ep-nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}"
                                        href="{{ route('admin.settings') }}"><i class="menu-icon icon-settings"></i><span
                                            class="menu-title">Settings</span></a></li>
                            @endcan
                        </ul>
                    </div>
                </div>
            </nav>


            <!-- partial -->
            <div class="main-panel">
