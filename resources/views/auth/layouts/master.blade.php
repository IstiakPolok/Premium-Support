<!DOCTYPE html>
<html lang="en">

<head> <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Premium Support Facility Management Company Ltd">
    <!-- Favicon icon-->
    @php
        $websiteInFo = App\Models\WebsiteInfo::first();
        $authFaviconUrl = \App\Support\AdminBrandAssets::faviconUrl();
        $authSiteName = optional($websiteInFo)->website_name ?: 'Premium Support Facility Management';
    @endphp
    <link rel="shortcut icon" type="image/x-icon" href="{{ $authFaviconUrl }}">

    <!-- Libs CSS -->
    <link href="{{ asset('backend') }}/assets/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/assets/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/assets/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/assets/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/theme.min.css">
    <link rel="canonical" href="">

    <title>@yield('title') {{ $authSiteName }}</title>
</head>

<body>
    <!-- Page content -->
    <main>
        <!-- ---------------PAGE CONTENT -->
        @yield('content')
        <!-- ---------------PAGE CONTENT -->
    </main>
    <!-- Scripts -->
    <!-- Libs JS -->
    <script src="{{ asset('backend') }}/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/simplebar/dist/simplebar.min.js"></script>
    <!-- Theme JS -->
    <script src="{{ asset('backend') }}/assets/js/theme.min.js"></script>

</body>

</html>
