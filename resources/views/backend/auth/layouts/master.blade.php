<!DOCTYPE html>
<html lang="en">

<head> <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Premium Support Facility Management Company Ltd">
    <meta name="robots" content="noindex,nofollow">
    <!-- Favicon icon-->
    @php
        $adminAuthFaviconUrl = \App\Support\AdminBrandAssets::faviconUrl();
        $backendAssetVersion = \Illuminate\Support\Facades\File::exists(base_path('backend/assets/css/theme.min.css'))
            ? \Illuminate\Support\Facades\File::lastModified(base_path('backend/assets/css/theme.min.css'))
            : time();
        $backendAsset = fn (string $path): string => asset('backend/assets/' . ltrim($path, '/')) . '?v=' . $backendAssetVersion;
    @endphp
    <link rel="shortcut icon" type="image/x-icon" href="{{ $adminAuthFaviconUrl }}">

    <!-- Libs CSS -->
    <link href="{{ $backendAsset('fonts/feather/feather.css') }}" rel="stylesheet">
    <link href="{{ $backendAsset('libs/bootstrap-icons/font/bootstrap-icons.css') }}" rel="stylesheet" />
    <link href="{{ $backendAsset('libs/%40mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" />
    <link href="{{ $backendAsset('libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ $backendAsset('css/theme.min.css') }}">
    <title>PSFM Admin Portal</title>
</head>

<body class="psfm-admin-auth-shell">
    <!-- Page content -->
    <main>
        <!-- ---------------PAGE CONTENT -->
        @yield('content')
        <!-- ---------------PAGE CONTENT -->
    </main>
    <!-- Scripts -->
    <!-- Libs JS -->
    <script src="{{ $backendAsset('libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ $backendAsset('libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ $backendAsset('libs/simplebar/dist/simplebar.min.js') }}"></script>
    <!-- Theme JS -->
    <script src="{{ $backendAsset('js/theme.min.js') }}"></script>

</body>

</html>
