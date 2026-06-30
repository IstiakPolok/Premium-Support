@extends('frontend.layouts.master')
@section('title', 'Page Not Found | PSFM')
@section('meta_robots', 'noindex,follow')
@section('suppress_seo_identity_links', '1')
@section('meta_description', 'The requested PSFM page could not be found. Use the main navigation or contact PSFM for facility management support in Saudi Arabia.')
@section('content')
    @php
        $logo = App\Models\Logo::first();
    @endphp
    <section class="container d-flex flex-column">
        <div class="py-10 row align-items-center justify-content-center g-0 py-lg-10">
            <!-- Docs -->
            <div class="text-center offset-xl-1 col-xl-4 col-lg-6 col-md-12 col-12 text-lg-start">
                <h1 class="mb-3 display-1 text-primary ">404</h1>

                <p class="px-4 mb-5 lead px-md-0">
                    We could not find the page you were looking for. If you need help reaching a service or contact page,
                    please
                    <a href="{{ route('frontend_Contact_Index') }}" class="btn-link">contact PSFM</a>
                </p>
                <a href="{{ route('home_Index') }}" class="btn btn-primary me-2">Back to Home</a>
            </div>
            <!-- img -->
            <div class="mt-8 offset-xl-1 col-xl-6 col-lg-6 col-md-12 col-12 mt-lg-0">
                <img src="{{ asset('backend') }}/assets/images/error/404-error-img.svg" alt="error" class="w-100">
            </div>
        </div>
    </section>
@endsection
