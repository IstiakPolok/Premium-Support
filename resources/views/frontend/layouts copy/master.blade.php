<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $seo = App\Models\WebsiteSeo::first();
        $logo = App\Models\Logo::first();
        $currency = App\Models\Currency::first();
        $websiteInFo = App\Models\WebsiteInfo::first();
        $authUser = Illuminate\Support\Facades\Auth::user();

        # Auth User Defaiult Image Set
        if ($authUser) {
            $authUserImagePath = asset('/media/profile') . '/' . ($authUser->avatar ?? 'default.png');
            if (!file_exists('media/profile/' . $authUser->avatar)) {
                $authUserImagePath = asset('/media/profile/default.png');
            }
        }
    @endphp

    <link rel="stylesheet" href="{{ asset('backend') }}/assets/libs/magnific-popup/dist/magnific-popup.css">
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script>
        // Render blocking JS:
        if (localStorage.theme) document.documentElement.setAttribute("data-theme", localStorage.theme);
    </script>

    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/media/logo') . '/' . $logo->favicon }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <!-- Libs CSS -->
    <link href="{{ asset('backend') }}/assets/fonts/feather/feather.css" rel="stylesheet">
    <link href="{{ asset('backend') }}/assets/libs/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/assets/libs/%40mdi/font/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="{{ asset('backend') }}/assets/libs/simplebar/dist/simplebar.min.css" rel="stylesheet">


    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('backend') }}/assets/css/theme.min.css">
    <link rel="canonical" href="#">
    <link href="{{ asset('backend') }}/assets/libs/tiny-slider/dist/tiny-slider.css" rel="stylesheet">
    <!-- Sweet Alert JS -->
    <script src="{{ asset('backend') }}/assets/js/sweetalert2@11.js"></script>

    <meta name="keywords" content="@yield('meta_keywords', optional($seo)->keywords ?? $websiteInFo->website_name)" />
    <meta name="description" content="@yield('meta_description', optional($seo)->description ?? $websiteInFo->website_name)" />
    <meta name="author" content="Codescandy">
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <meta property="og:title" content="@yield('meta_title', optional($seo)->title ?? $websiteInFo->website_name)" />
    <meta property="og:description" content="@yield('meta_description', optional($seo)->description ?? $websiteInFo->website_name)" />
    <meta property="og:url" content="{{ url()->current() }}">
    {{-- <meta name="og:image" content="@yield('meta_image', asset('/media/logo/' . $logo->frontlogo) ?? asset('/media/logo/' . $logo->frontlogo))" /> --}}
    <meta name="og:image" content="@yield('meta_image', asset('/media/about/' . $seo->image) ?? asset('/media/logo/' . $logo->frontlogo))" />

    <meta name="twitter:site" content="{{ $websiteInFo->website_name }}" />
    <meta name="twitter:title" content="@yield('meta_title', optional($seo)->title ?? $websiteInFo->website_name)" />
    <meta name="twitter:description" content="@yield('meta_description', optional($seo)->description ?? $websiteInFo->website_name)" />
    <meta name="twitter:keywords" content="@yield('meta_keywords', optional($seo)->keywords ?? $websiteInFo->website_name)" />
    <meta name="twitter:image" content="@yield('meta_image', asset('/media/about/' . $seo->image) ?? asset('/media/logo/' . $logo->frontlogo))" />

    <meta property="og:image:height" content="360" />
    <meta property="og:image:width" content="540" />
    <meta property="og:site_name" content="{{ $websiteInFo->website_name }}" />
    <meta property="og:type" content="service" />

    <meta name="p:domain_verify" content="2279f49d6ca818166a63fa9f2c65ab97" />

    <title>@yield('title') {{ $websiteInFo->website_name }}</title>


    <!--  CUSTOM CSS -->
    @include('frontend.layouts.css')
    <!--  CUSTOM CSS -->

</head>

<body class="bg-white">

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
    <!-- Page content -->

    <!-- navbar login -->
    @include('frontend.layouts.header')
    <!-- navbar login -->

    <style>
        .mobileContentClassMain {
            padding-top: 61px;
        }

        @media only screen and (max-width: 991px) {
            .mobileContentClassMain {
                padding-top: 61px
            }
        }

        @media only screen and (max-width: 500px) {
            .mobileContentClassMain {
                /* padding-top: 61px */
            }
        }
    </style>

    <!-- section -->
    {{-- <main class="" > --}}
    {{-- <main class="" style="padding-top: 61px"> --}}
    <main class="mobileContentClassMain">

        <!-- ---------------PAGE CONTENT -->
        @yield('content')
        <!-- ---------------PAGE CONTENT -->

    </main>
    <!-- Footer -->
    @include('frontend.layouts.footer')
    <!-- footer -->


    <!--  NAV MENU -->
    @include('frontend.layouts.menu')
    <!--  NAV MENU -->


    <!--  CUSTOM JS -->
    @include('frontend.layouts.javascript')
    <!--  CUSTOM JS -->


    <!-- Scripts -->
    <!-- Libs JS -->
    <script src="{{ asset('backend') }}/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/simplebar/dist/simplebar.min.js"></script>

    <!-- Theme JS -->
    <script src="{{ asset('backend') }}/assets/js/theme.min.js"></script>

    <script src="{{ asset('backend') }}/assets/libs/tiny-slider/dist/min/tiny-slider.js"></script>
    <script src="{{ asset('backend') }}/assets/js/vendors/tnsSlider.js"></script>
    <script src="{{ asset('backend') }}/assets/libs/magnific-popup/dist/jquery.magnific-popup.min.js"></script>
    <script src="{{ asset('backend') }}/assets/js/vendors/popup.js"></script>

</body>

</html>
