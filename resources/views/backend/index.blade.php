@extends('backend.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="content-wrapper essel-dashboard">

        <div class="essel-dashboard-header">
            <div>
                <h2 class="essel-page-title">Dashboard</h2>
                <p class="essel-page-subtitle">
                    Welcome to your website administration panel. Manage your website content and settings from here.
                </p>
            </div>
            <nav class="essel-breadcrumb" aria-label="breadcrumb">
                <i class="mdi mdi-home-outline"></i>
                <span>/</span>
                <span>Dashboard</span>
            </nav>
        </div>

        @php
            // Sample values: replace with controller/database values when available.
            $stats = [
                [
                    'title' => 'Total Sliders',
                    'value' => 5,
                    'change' => '+2',
                    'icon' => 'mdi-image-multiple',
                    'color' => '#3478f6',
                    'soft' => '#f1f6ff',
                    'route' => 'admin.slider.index',
                ],
                [
                    'title' => 'Total Enquiries',
                    'value' => 48,
                    'change' => '+12',
                    'icon' => 'mdi-email-outline',
                    'color' => '#19a967',
                    'soft' => '#effaf4',
                    'route' => 'admin.enquiry',
                ],
                [
                    'title' => 'Ongoing Projects',
                    'value' => 8,
                    'change' => '+2',
                    'icon' => 'mdi-folder-open',
                    'color' => '#f39a2f',
                    'soft' => '#fff7ed',
                    'route' => 'projects.index',
                ],
                [
                    'title' => 'Total Projects',
                    'value' => 25,
                    'change' => '+2',
                    'icon' => 'mdi-folder-outline',
                    'color' => '#8546ed',
                    'soft' => '#f7f2ff',
                    'route' => 'projects.index',
                ],
                [
                    'title' => 'Total Clients',
                    'value' => 6,
                    'change' => '+1',
                    'icon' => 'mdi-account-multiple-outline',
                    'color' => '#ec438b',
                    'soft' => '#fff1f7',
                    'route' => null,
                ],
                [
                    'title' => 'Total Sidebar',
                    'value' => 8,
                    'change' => '+0',
                    'icon' => 'mdi-apps',
                    'color' => '#22a6b8',
                    'soft' => '#effaff',
                    'route' => null,
                ],
            ];

            $managementSections = [
                [
                    'title' => 'Slider',
                    'description' => 'Manage homepage sliders and images.',
                    'icon' => 'mdi-image-multiple',
                    'color' => '#1764e8',
                    'soft' => '#eef4ff',
                    'route' => 'admin.slider.index',
                ],
                [
                    'title' => 'Banners',
                    'description' => 'Manage website banners and promotional images.',
                    'icon' => 'mdi-bookmark-outline',
                    'color' => '#ec438b',
                    'soft' => '#fff0f6',
                    'route' => null,
                ],
                [
                    'title' => 'Projects',
                    'description' => 'Manage website projects and portfolio.',
                    'icon' => 'mdi-folder-outline',
                    'color' => '#f28a22',
                    'soft' => '#fff5eb',
                    'route' => 'projects.index',
                ],
                [
                    'title' => 'Enquiry',
                    'description' => 'View and manage customer enquiries.',
                    'icon' => 'mdi-email-outline',
                    'color' => '#19a967',
                    'soft' => '#eefaf4',
                    'route' => 'admin.enquiry',
                ],
            ];
        @endphp

        {{-- Statistics cards --}}
        <div class="essel-stats-grid">
            @foreach ($stats as $stat)
                @php
                    $statUrl =
                        !empty($stat['route']) && \Illuminate\Support\Facades\Route::has($stat['route'])
                            ? route($stat['route'])
                            : null;
                @endphp

                @if ($statUrl)
                    <a href="{{ $statUrl }}" class="essel-stat-card"
                        style="--card-color: {{ $stat['color'] }}; --card-soft: {{ $stat['soft'] }};">
                    @else
                        <div class="essel-stat-card"
                            style="--card-color: {{ $stat['color'] }}; --card-soft: {{ $stat['soft'] }};">
                @endif
                <div class="essel-stat-top">
                    <div class="essel-stat-icon"><i class="mdi {{ $stat['icon'] }}"></i></div>
                    <span class="essel-stat-arrow"><i class="mdi mdi-arrow-right"></i></span>
                </div>
                <div class="essel-stat-label">{{ $stat['title'] }}</div>
                <div class="essel-stat-value">{{ $stat['value'] }}</div>
                <div class="essel-stat-footer">
                    <span class="essel-stat-change"><i class="mdi mdi-arrow-up-bold"></i>{{ $stat['change'] }}</span>
                    <span>from last month</span>
                </div>
                @if ($statUrl)
                    </a>
                @else
        </div>
        @endif
        @endforeach
    </div>

    {{-- Website management --}}
    <section class="essel-management-panel">
        <div class="essel-management-heading">
            <h3>Website Management</h3>
            <p>Select a section to manage your website.</p>
        </div>

        <div class="essel-management-grid">
            @foreach ($managementSections as $section)
                @php
                    $sectionUrl =
                        !empty($section['route']) && \Illuminate\Support\Facades\Route::has($section['route'])
                            ? route($section['route'])
                            : null;
                @endphp

                @if ($sectionUrl)
                    <a href="{{ $sectionUrl }}" class="essel-management-card"
                        style="--card-color: {{ $section['color'] }}; --card-soft: {{ $section['soft'] }};">
                    @else
                        <div class="essel-management-card"
                            style="--card-color: {{ $section['color'] }}; --card-soft: {{ $section['soft'] }};">
                @endif
                <div class="essel-management-icon"><i class="mdi {{ $section['icon'] }}"></i></div>
                <div class="essel-management-copy">
                    <h4>{{ $section['title'] }}</h4>
                    <p>{{ $section['description'] }}</p>
                </div>
                <span class="essel-management-arrow"><i class="mdi mdi-arrow-right"></i></span>
                @if ($sectionUrl)
                    </a>
                @else
        </div>
        @endif
        @endforeach
        </div>
    </section>

    </div>

    <style>
        .essel-dashboard {
            padding: 26px;
            background: #f3f7fc;
            min-height: calc(100vh - 70px);
            color: #171d2d;
        }

        .essel-dashboard-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .essel-page-title {
            margin: 0 0 5px;
            color: #171d2d;
            font-size: 29px;
            line-height: 1.25;
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .essel-page-subtitle {
            margin: 0;
            color: #7c879d;
            font-size: 14px;
            line-height: 1.6;
        }

        .essel-breadcrumb {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 12px;
            color: #1764e8;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 500;
        }

        .essel-breadcrumb .mdi {
            font-size: 19px;
        }

        .essel-stats-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .essel-stat-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 192px;
            padding: 15px 18px 16px;
            color: #171d2d;
            text-decoration: none !important;
            background: var(--card-soft);
            border: 1px solid color-mix(in srgb, var(--card-color) 12%, white);
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(26, 44, 80, .025);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .essel-stat-card:hover {
            color: #171d2d;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(26, 44, 80, .08);
        }

        .essel-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .essel-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            color: #fff;
            background: var(--card-color);
            border-radius: 12px;
            box-shadow: 0 4px 9px color-mix(in srgb, var(--card-color) 18%, transparent);
        }

        .essel-stat-icon .mdi {
            font-size: 27px;
            line-height: 1;
        }

        .essel-stat-arrow,
        .essel-management-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            width: 34px;
            height: 34px;
            color: var(--card-color);
            border: 1px solid color-mix(in srgb, var(--card-color) 20%, white);
            border-radius: 50%;
            font-size: 20px;
        }

        .essel-stat-label {
            margin-bottom: 3px;
            color: #202638;
            font-size: 14px;
            font-weight: 500;
        }

        .essel-stat-value {
            margin-bottom: 7px;
            color: #111729;
            font-size: 33px;
            line-height: 1.1;
            font-weight: 700;
            letter-spacing: -.6px;
        }

        .essel-stat-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            color: #7d879a;
            font-size: 11px;
        }

        .essel-stat-change {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            color: #16a05b;
            font-size: 12px;
            font-weight: 700;
        }

        .essel-stat-change .mdi {
            font-size: 15px;
        }

        .essel-management-panel {
            padding: 20px;
            background: #fff;
            border: 1px solid #edf1f7;
            border-radius: 11px;
            box-shadow: 0 3px 12px rgba(30, 50, 85, .025);
        }

        .essel-management-heading {
            margin: 0 0 22px;
        }

        .essel-management-heading h3 {
            margin: 0 0 4px;
            color: #171d2d;
            font-size: 21px;
            font-weight: 700;
        }

        .essel-management-heading p {
            margin: 0;
            color: #7c879d;
            font-size: 14px;
        }

        .essel-management-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .essel-management-card {
            display: flex;
            align-items: center;
            min-width: 0;
            min-height: 108px;
            gap: 20px;
            padding: 18px 21px;
            color: #171d2d;
            text-decoration: none !important;
            background: var(--card-soft);
            border: 1px solid color-mix(in srgb, var(--card-color) 8%, white);
            border-radius: 10px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .essel-management-card:hover {
            color: #171d2d;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(30, 50, 85, .07);
        }

        .essel-management-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 60px;
            width: 60px;
            height: 60px;
            color: var(--card-color);
            background: color-mix(in srgb, var(--card-color) 9%, white);
            border-radius: 12px;
        }

        .essel-management-icon .mdi {
            font-size: 31px;
            line-height: 1;
        }

        .essel-management-copy {
            min-width: 0;
            flex: 1;
        }

        .essel-management-copy h4 {
            margin: 0 0 5px;
            color: #171d2d;
            font-size: 16px;
            font-weight: 700;
        }

        .essel-management-copy p {
            margin: 0;
            color: #7c879d;
            font-size: 13px;
            line-height: 1.55;
        }

        .essel-management-arrow {
            width: 43px;
            height: 43px;
            font-size: 23px;
        }

        @media (max-width: 1400px) {
            .essel-stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767px) {
            .essel-dashboard {
                padding: 18px 12px;
            }

            .essel-dashboard-header {
                flex-direction: column;
                margin-bottom: 20px;
            }

            .essel-page-title {
                font-size: 25px;
            }

            .essel-breadcrumb {
                padding-top: 0;
            }

            .essel-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
                margin-bottom: 20px;
            }

            .essel-stat-card {
                min-height: 175px;
                padding: 13px;
            }

            .essel-stat-icon {
                width: 43px;
                height: 43px;
            }

            .essel-stat-value {
                font-size: 29px;
            }

            .essel-stat-footer {
                gap: 4px;
                font-size: 10px;
            }

            .essel-management-panel {
                padding: 15px 12px;
            }

            .essel-management-heading h3 {
                font-size: 19px;
            }

            .essel-management-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .essel-management-card {
                min-height: 95px;
                gap: 12px;
                padding: 14px;
            }

            .essel-management-icon {
                flex-basis: 49px;
                width: 49px;
                height: 49px;
            }

            .essel-management-icon .mdi {
                font-size: 26px;
            }

            .essel-management-arrow {
                width: 34px;
                height: 34px;
            }
        }

        @media (max-width: 380px) {
            .essel-stat-card {
                padding: 11px;
            }

            .essel-stat-label {
                font-size: 12px;
            }

            .essel-stat-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .essel-management-copy h4 {
                font-size: 14px;
            }

            .essel-management-copy p {
                font-size: 12px;
            }
        }
    </style>
@endsection
