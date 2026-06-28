@extends('frontend.layouts.master')
@section('title', 'Our Team')
@section('meta_title', 'PSFM Facility Management Team in Saudi Arabia')
@section('meta_description', 'Meet the PSFM team supporting facility management, manpower coordination, cleaning, and technical operations in Saudi Arabia.')
@section('canonical', route('frontend_Teams_Index'))
@section('content')

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">Our Team</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> Home</a></li>
                    <li class="active">Our Team</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <div class="py-5 bg-gray-200">
        <div class="container">
            <div class="site-heading text-center mb-5">
                <span class="site-title-tagline">PSFM Team</span>
                <h1 class="site-title">People Behind Our <span>Service Delivery</span></h1>
                <p>Meet the team supporting coordination, client communication, operational follow-through, and service delivery across PSFM scopes.</p>
            </div>
            <div class="row">

                @foreach ($teams as $item)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="team-item">
                            @include('frontend.component.optimized-image', [
                                'directory' => 'team',
                                'filename' => $item->image,
                                'fallbackDirectory' => 'service',
                                'fallbackFilename' => 'psfm-facility-management-technical-team.jpg',
                                'alt' => trim(($item->name ?: 'PSFM team member') . ' - PSFM service delivery team'),
                                'width' => 640,
                                'height' => 640,
                            ])
                            <div class="team-content">
                                <div class="team-bio">
                                    <h6>{{ $item->name }}</h6>
                                    <span>{{ $item->type }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Card Footer -->
                <div class="py-3">
                    {{ $teams->links('vendor.pagination.bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
@endsection
