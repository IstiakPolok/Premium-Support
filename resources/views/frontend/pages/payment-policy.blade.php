@extends('frontend.layouts.master')
@section('title', 'Payment Policy')
@section('meta_title', 'Payment Policy for PSFM Service Quotations in Saudi Arabia')
@section('meta_description', 'Review PSFM payment policy for service quotations, commercial coordination, invoice communication, and client engagement terms in Saudi Arabia.')
@section('canonical', route('frontend_PaymentPolicy_Index'))
@section('content')

    {{-- <!-- Page Banner --> --}}
    <div class="site-breadcrumb">
        <div class="site-breadcrumb-wrapper" style="background: url({{ \App\Support\PsfmMedia::websiteHeroImage() }})">
            <div class="container">
                <h2 class="breadcrumb-title">Payment Policy</h2>
                <ul class="breadcrumb-menu">
                    <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> Home</a></li>
                    <li class="active">Payment Policy</li>
                </ul>
            </div>
        </div>
    </div>
    {{-- <!-- Page Banner --> --}}

    <section class="bg-cover bg-light py-3">
        <div class="container">
            <div class="mb-4">
                <h1 class="h2 text-dark">Payment Policy</h1>
                <p class="mb-0">Review the payment and commercial policy information relevant to PSFM service engagements and business coordination.</p>
            </div>
            {!! $paymentPolicy->description !!}
        </div>
    </section>

@endsection
