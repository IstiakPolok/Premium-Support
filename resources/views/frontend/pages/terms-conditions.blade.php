@extends('frontend.layouts.master')
@section('title', 'Terms & Conditions')
@section('meta_title', 'Terms & Conditions | PSFM')
@section('meta_description', 'Review PSFM terms and conditions for website use, service enquiries, quotation communication, client responsibilities, and Saudi business interactions.')
@section('canonical', route('frontend_Terms_Conditions_Index'))
@section('content')

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">Terms & Conditions</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> Home</a></li>
                    <li class="active">Terms & Conditions</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <section class="bg-cover bg-light py-3">
        <div class="container overflow-hidden">
            <div class="mb-4">
                <h1 class="h2 text-dark">Terms & Conditions</h1>
                <p class="mb-0">Review the terms governing the use of the PSFM website, enquiries, and related business interactions.</p>
            </div>
            {!! $termsCondition->description !!}
        </div>
    </section>

@endsection
