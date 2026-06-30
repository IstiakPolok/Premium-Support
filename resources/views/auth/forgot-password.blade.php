@extends('frontend.layouts.master')
@section('content')
@section('title', 'Reset Portal Password')
@php
    $authFrontLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl();
@endphp
<section class="container d-flex flex-column">
    <div class="row align-items-center justify-content-center g-0 min-vh-100">
        <div class="py-8 col-lg-5 col-md-8 py-xl-0">
            <!-- Card -->
            <div class="shadow card ">
                <!-- Card body -->
                <div class="p-3 card-body">
                    <div class="mb-4 text-center">
                        <a href="{{ route('home_Index') }}">
                            <img style="height: 45px" src="{{ $authFrontLogoUrl }}"
                                class="mb-2" alt="PSFM logo">
                        </a>
                        <h1 class="mb-1 fw-bold">Reset Portal Password</h1>
                        <span>Enter the approved portal email address and PSFM will send a secure reset link.
                            <a href="{{ route('frontend_Contact_Index') }}" class="ms-1">Contact PSFM</a>
                        </span>
                    </div>

                    <div class="message">
                        @if ($errors->any())
                            <div class="alert alert-danger" style="background: #DA1D25; color:#ffffff">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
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
                    </div>

                    <!-- Form -->
                    <form method="POST" action="{{ route('password.email') }}" class="text-left">
                        @csrf
                        <!-- Username -->
                        <div class="mb-2">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" class="form-control" name="email" value="{{ old('email') }}"
                                placeholder="name@company.com" autocomplete="email" required>
                            <div class="form-text">Use the email connected to your PSFM portal account.</div>
                        </div>


                        <div>
                            <!-- Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Send Password Reset Link</button>
                            </div>
                            <div class="d-grid mt-3 d-flex">
                                <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 me-2">
                                    Back to Login
                                </a>
                                <a href="{{ route('frontend_Contact_Index') }}" class="btn btn-outline-danger w-100">
                                    Contact PSFM
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
