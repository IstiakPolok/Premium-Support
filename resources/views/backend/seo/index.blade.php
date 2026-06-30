@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">SEO </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">

                                </li>
                            </ol>
                        </nav>
                    </div>
                    <!-- button -->
                    <div>
                        <a href="{{ route('backend_Seo_Edit') }}" class="btn btn-primary me-2">UPDATE</a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">
                    <!-- Tab -->
                    <div class="card-body">
                        <img src="{{ asset('/media/about') . '/' . $seo->image }}" alt="{{ $seo->title ?? 'PSFM SEO image preview' }}" class="rounded img-fluid"
                            style="height: 150px">
                        <hr>
                        <b>Title</b><br>
                        {{ $seo->title }}
                        <hr>
                        <b>Description</b><br>
                        {!! $seo->description !!}
                        <hr>
                        <b>Keywords</b><br>
                        {!! $seo->keywords !!}
                        <hr>
                        <b>CREATE DATA</b><br>
                        {{ $seo->created_at }}
                        <hr>
                        <b>UPDATE DATE</b><br>
                        {{ $seo->updated_at }}
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
