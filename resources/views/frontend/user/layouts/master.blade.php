<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head> <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PSFM secure portal for employee, supplier, and client account actions.">
    <meta name="keywords" content="PSFM portal, facility management portal, Saudi Arabia">
    <meta name="author" content="Premium Support Facility Management Company Ltd">
    <!-- Favicon icon-->
    @php
        $logo = App\Models\Logo::first();
        $websiteInFo = App\Models\WebsiteInfo::first();
        $portalFaviconUrl = \App\Support\AdminBrandAssets::faviconUrl($logo);
        $portalBackLogoUrl = \App\Support\AdminBrandAssets::backLogoUrl($logo);
        $portalWebsiteName = trim((string) ($websiteInFo->website_name ?? 'PSFM'));
        $portalWebsiteName = $portalWebsiteName !== '' ? $portalWebsiteName : 'PSFM';

        $authUser = Illuminate\Support\Facades\Auth::user();
        $authUserImagePath = asset('/media/profile/default.png');

        # Auth User Defaiult Image Set
        if ($authUser) {
            $authUserAvatar = basename(trim((string) ($authUser->avatar ?? '')));
            if ($authUserAvatar !== '' && (is_file(base_path('media/profile/' . $authUserAvatar)) || is_file(public_path('media/profile/' . $authUserAvatar)))) {
                $authUserImagePath = asset('/media/profile/' . $authUserAvatar);
            }
        }
    @endphp

    <link rel="shortcut icon" type="image/x-icon" href="{{ $portalFaviconUrl }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <!-- Libs CSS -->
    <link href="{{ asset('backend') }}/assets/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/assets/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/assets/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/assets/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">

    <!-- Multi Tags CSS / JS -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/libs/@yaireo/tagify/dist/tagify.css">
    <script src="{{ asset('backend') }}/assets/libs/@yaireo/tagify/dist/tagify.min.js"></script>

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/theme.min.css">
    <!-- Sweet Alert JS -->
    <script src="{{ asset('backend') }}/assets/js/sweetalert2@11.js"></script>
    <!-- CUSTOM CSS -->
    @include('frontend.user.layouts.css')


    <title>{{ $portalWebsiteName }} Portal Dashboard</title>

    <style>
        ::-webkit-scrollbar {
            width: 6px !important;
            height: 5px !important;
            background: rgb(194, 194, 194);
        }

        ::-webkit-scrollbar-thumb {
            background-color: #ED1C24 !important;
            border-radius: 2px !important;
        }

        ::-webkit-scrollbar-thumb:hover {
            background-color: #7355dd !important;
        }
    </style>

    @include('frontend.layouts.gtm')
</head>

<body>

    @if (filter_var(config('psfm.tracking.enabled', true), FILTER_VALIDATE_BOOLEAN) && filter_var(config('psfm.tracking.gtm_enabled', false), FILTER_VALIDATE_BOOLEAN) && config('psfm.tracking.gtm_web_container_id'))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('psfm.tracking.gtm_web_container_id') }}" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <div class="message">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ session::get('success') }}
            </div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">
                {{ session::get('error') }}
            </div>
        @endif

        @if ($errors->any())
            <script>
                var errorMessage = "<ul>";
                @foreach ($errors->all() as $error)
                    errorMessage += "<li>{{ $error }}</li>";
                @endforeach
                errorMessage += "</ul>";

                swal.fire({
                    title: "Error!",
                    html: errorMessage,
                    icon: "error"
                });
            </script>
        @endif

        @if (session('success_message'))
            <script>
                Swal.fire({
                    title: "Success",
                    text: "{{ session('success_message') }}",
                    icon: "success"
                });
            </script>
        @endif

        @if (session('error_message'))
            <script>
                Swal.fire({
                    title: "Error",
                    text: "{{ session('error_message') }}",
                    icon: "error"
                });
            </script>
        @endif

        @if (session('success_delete_message'))
            <script>
                Swal.fire({
                    title: "Success",
                    text: "{{ session('success_delete_message') }}",
                    icon: "success"
                });
            </script>
        @endif
    </div>

    <!-- Wrapper -->
    <div id="db-wrapper">
        <!-- navbar vertical -->

        <!-- Sidebar -->
        @include('frontend.user.layouts.side-bar')
        <!-- Sidebar -->

        <!-- Page Content -->
        <main id="page-content">


            <!-- Page Top Bar -->
            @include('frontend.user.layouts.top-bar')
            <!-- Page Top Bar -->


            <!-- ---------------PAGE CONTENT -->
            @yield('content')
            <!-- ---------------PAGE CONTENT -->


        </main>
    </div>
    <!-- Script -->




    <style>
        .mobile-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #fffffff1;
            border-top: 1px solid #ddd;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            z-index: 1000;
        }

        .mobile-nav a {
            text-align: center;
            color: #777;
            font-size: 13px;
            text-decoration: none;
            flex-grow: 1;
        }

        .mobile-nav i {
            display: block;
            font-size: 17px;
            margin-bottom: 3px;
        }

        /* Hide on larger screens */
        @media (min-width: 768px) {
            .mobile-nav {
                display: none;
            }
        }
    </style>

    <div class="mobile-nav pb-1">
        <a href="{{ route('home_Index') }}" class="{{ request()->routeIs('home_Index') ? 'text-primary' : '' }}">
            <i class="fas fa-home"></i> Home
        </a>

        <a href="{{ route('user_My_Dashboard') }}"
            class="{{ request()->routeIs('user_My_Dashboard') ? 'text-primary' : '' }}">
            <i class="fa-solid fa-house-signal"></i> Dashboard
        </a>

        <a href="{{ route('user_My_profile') }}"
            class="{{ request()->routeIs('user_My_profile') ? 'text-primary' : '' }}">
            <i class="fas fa-user"></i> Profile
        </a>

        <a href="{{ route('user_My_Change_Password') }}"
            class="{{ request()->routeIs('user_My_Change_Password') ? 'text-primary' : '' }}">
            <i class="fa fa-lock"></i> Security
        </a>

    </div>
    {{-- -------------------------- --}}

    <!-- Libs JS -->
    <script src="{{ asset('backend') }}/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/simplebar/dist/simplebar.min.js"></script>
    <!-- Theme JS -->
    <script src="{{ asset('backend') }}/assets/js/theme.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/vendors/chart.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/flatpickr/dist/flatpickr.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/vendors/flatpickr.js"></script>

</body>

</html>
