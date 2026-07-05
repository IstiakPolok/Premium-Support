<!DOCTYPE html>
<html lang="en">

<head> <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Premium Support Facility Management Company Ltd">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon icon-->
    @php
        $logo = \App\Support\AdminBrandAssets::logo();
        $admin = Illuminate\Support\Facades\Auth::guard('admin')->user();
        $adminFaviconUrl = \App\Support\AdminBrandAssets::faviconUrl($logo);
        $adminBackLogoUrl = \App\Support\AdminBrandAssets::backLogoUrl($logo);
        $adminAvatarUrl = \App\Support\AdminBrandAssets::adminAvatarUrl($admin);
        $backendAssetVersion = \Illuminate\Support\Facades\File::exists(base_path('backend/assets/css/theme.min.css'))
            ? \Illuminate\Support\Facades\File::lastModified(base_path('backend/assets/css/theme.min.css'))
            : time();
        $backendAsset = fn (string $path): string => asset('backend/assets/' . ltrim($path, '/')) . '?v=' . $backendAssetVersion;
    @endphp
    <link rel="shortcut icon" type="image/x-icon" href="{{ $adminFaviconUrl }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <!-- Libs CSS -->
    <link href="{{ $backendAsset('fonts/feather/feather.css') }}" rel="stylesheet">
    <link href="{{ $backendAsset('libs/bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet" />
    <link href="{{ $backendAsset('libs/%40mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" />
    <link href="{{ $backendAsset('libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet">

    <!-- Multi Tags CSS / JS -->
    <link rel="stylesheet" href="{{ $backendAsset('libs/@yaireo/tagify/dist/tagify.css') }}">
    <script src="{{ $backendAsset('libs/@yaireo/tagify/dist/tagify.min.js') }}"></script>

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ $backendAsset('css/theme.min.css') }}">
    <!-- Sweet Alert JS -->
    <script src="{{ $backendAsset('js/sweetalert2@11.js') }}"></script>
    <!-- CUSTOM CSS -->
    @include('backend.layouts.css')


    <title>PSFM Admin Dashboard</title>

    <style>
        ::-webkit-scrollbar {
            width: 6px !important;
            height: 10px !important;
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
</head>

<body class="psfm-admin-shell">

    <div class="message">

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
    <div id="db-wrapper" class="toggled1">
        <!-- navbar vertical -->

        <!-- Sidebar -->
        @include('backend.layouts.side-bar')
        <!-- Sidebar -->

        <!-- Page Content -->
        <main id="page-content">


            <!-- Page Top Bar -->
            @include('backend.layouts.top-bar')
            <!-- Page Top Bar -->


            <!-- ---------------PAGE CONTENT -->
            @yield('content')
            <!-- ---------------PAGE CONTENT -->


        </main>
    </div>
    <!-- Script -->

    <!-- Libs JS -->
    <script src="{{ $backendAsset('libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ $backendAsset('libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ $backendAsset('libs/simplebar/dist/simplebar.min.js') }}"></script>
    <!-- Theme JS -->
    <script src="{{ $backendAsset('js/theme.min.js') }}"></script>
    <script src="{{ $backendAsset('libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ $backendAsset('js/vendors/chart.js') }}"></script>
    <script src="{{ $backendAsset('libs/flatpickr/dist/flatpickr.min.js') }}"></script>
    <script src="{{ $backendAsset('js/vendors/flatpickr.js') }}"></script>
    <script>
        document.addEventListener('click', function (event) {
            var anchor = event.target.closest('a[href]');

            if (!anchor) {
                return;
            }

            var href = anchor.getAttribute('href');

            if (!href) {
                return;
            }

            var url;

            try {
                url = new URL(href, window.location.origin);
            } catch (error) {
                return;
            }

            if (url.origin !== window.location.origin || !url.pathname.startsWith('/admin/dashboard/')) {
                return;
            }

            var postOnlyPatterns = [
                /\/status\/[^/]+\/?$/,
                /\/destory\/[^/]+\/?$/,
                /\/destroy\/[^/]+\/?$/,
                /\/settings\/sitemap\/update\/?$/,
                /\/settings\/cache\/(?:config-clear|cache-clear|route-clear|view-clear|event-clear|optimize-clear|config-cache|cache-cache|route-cache|view-cache|event-cache|optimize)\/?$/
            ];

            if (!postOnlyPatterns.some(function (pattern) { return pattern.test(url.pathname); })) {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            if ((/\/(?:destory|destroy)\//.test(url.pathname) || /\/settings\/(?:sitemap|cache)\//.test(url.pathname))
                && !window.confirm('Please confirm this admin action.')) {
                return;
            }

            var token = document.querySelector('meta[name="csrf-token"]');

            if (!token) {
                return;
            }

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = url.href;
            form.style.display = 'none';

            var csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = token.getAttribute('content');

            form.appendChild(csrfInput);
            document.body.appendChild(form);
            form.submit();
        }, true);
    </script>

</body>

</html>
