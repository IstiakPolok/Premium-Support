@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Terms & Condition</h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Terms & Condition
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <!-- button -->
                    <div>
                        {{-- <a href="#" class="me-5 text-body"><i class="fe fe-upload me-2"></i>Export</a> --}}
                        <a href="{{ route('Website_TermsCondition_Edit') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-pen-to-square me-2"></i>UPDATE
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">
                    <!-- Card header -->
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fa-solid fa-circle-info me-2"></i>
                            Terms & Condition InFo
                        </h4>
                    </div>
                    <!-- Tab -->
                    <div class="card-body">
                        {{-- <b>Image</b><br>
                        <img src="{{ asset('/media/about') . '/' . $privacyPolicy->image }}" alt="Terms & Condition Image"
                            class="rounded img-4by3-md">
                        <hr>
                        <b>Title</b><br>
                        {!! $privacyPolicy->title !!}
                        <hr> --}}
                        {!! $privacyPolicy->description !!}
                        <hr>
                        {{-- <b>Video url</b><br>
                        {!! $privacyPolicy->video_url !!}
                        <hr>
                        <b>website url</b><br>
                        {!! $privacyPolicy->website_url !!}
                        <hr> --}}
                        <b>Views</b><br>
                        {!! $privacyPolicy->views !!}
                        <hr>
                        <b>CREATE DATA</b><br>
                        {{ $privacyPolicy->created_at }}
                        <hr>
                        <b>UPDATE DATE</b><br>
                        {{ $privacyPolicy->updated_at }}
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
