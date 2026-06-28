@extends('frontend.layouts.master')
@section('content')
@section('title', 'Register')
@php
    $authFrontLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl();
    $authHeroBackground = \App\Support\PsfmMedia::websiteHeroImage();
@endphp



{{-- <!-- Page Banner --> --}}
<div class="site-breadcrumb">
    <div class="site-breadcrumb-wrapper"
        style="background: url({{ $authHeroBackground }})">
        <div class="container">
            <h2 class="breadcrumb-title">Register</h2>
            <ul class="breadcrumb-menu">
                <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> Home</a></li>
                <li class="active">Register</li>
            </ul>
        </div>
    </div>
</div>
{{-- <!-- Page Banner --> --}}


<section class="bg-dark">
    <section class="py-5 container overflow-hidden">
        <div class="py-5 row align-items-center justify-content-center">
            <div class="py-5 col-lg-4 col-md-8">
                <!-- Card -->
                <div class="shadow card">
                    <!-- Card body -->
                    <div class="p-4 card-body py-7">
                        <div class="mb-4 text-center">
                            <a href="{{ route('home_Index') }}">
                                <img style="height: 35px" src="{{ $authFrontLogoUrl }}"
                                    class="mb-2" alt="logo-icon">
                            </a>
                            <h1 class="mb-1 fw-bold">Register</h1>
                            <span>Already have an account?
                                <a href="{{ route('login') }}" class="ms-1 text-primary">
                                    <i class="mdi mdi-login me-1"></i>Login
                                </a>
                            </span>
                        </div>

                        <div class="">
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
                            @if (Session::get('error_message'))
                                <div class="alert alert-danger">
                                    {{ session::get('error_message') }}
                                </div>
                            @endif
                        </div>

                        <!-- Form -->
                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                            @csrf

                            <!-- Full Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-user text-muted"></i></span>
                                    <input type="text" id="name" name="name" class="form-control"
                                        value="{{ old('name') }}" placeholder="Enter your full name" required>
                                </div>
                            </div>

                            <!-- organisation_name -->
                            <div class="mb-3">
                                <label for="organisation_name" class="form-label">Organisation Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fa-solid fa-building text-muted"></i>
                                    </span>
                                    <input type="text" id="organisation_name" name="organisation_name"
                                        class="form-control" value="{{ old('organisation_name') }}"
                                        placeholder="Enter Organisation name" required>
                                </div>
                            </div>


                            <!-- Username -->
                            {{-- <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-user-tag text-muted"></i></span>
                                    <input type="text" id="username" name="username" class="form-control"
                                        value="{{ old('username') }}" placeholder="Choose a username" required>
                                </div>
                            </div> --}}

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-envelope text-muted"></i></span>
                                    <input type="email" id="email" name="email" class="form-control"
                                        value="{{ old('email') }}" placeholder="Enter your email address" required>
                                </div>
                            </div>

                            <!-- Phone Number -->
                            <div class="mb-3">
                                <label for="number" class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-phone text-muted"></i></span>
                                    <input type="text" id="number" name="number" class="form-control"
                                        value="{{ old('number') }}" placeholder="Enter your phone number" required>
                                </div>
                            </div>

                            <!-- Address -->
                            {{-- <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-location-dot text-muted"></i></span>
                                    <input type="text" id="address" name="address" class="form-control"
                                        value="{{ old('address') }}" placeholder="Enter your address" required>
                                </div>
                            </div> --}}

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="myPassword" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="password" id="myPassword" name="password" class="form-control"
                                        placeholder="Create a password" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePassword(this, 'myPassword')">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label for="myPasswordConfirm" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="password" id="myPasswordConfirm" name="password_confirmation"
                                        class="form-control" placeholder="Confirm your password" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePassword(this, 'myPasswordConfirm')">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Toggle Password Script -->
                            <script>
                                function togglePassword(button, fieldId) {
                                    const passwordField = document.getElementById(fieldId);
                                    const icon = button.querySelector("i");

                                    if (passwordField.type === "password") {
                                        passwordField.type = "text";
                                        icon.classList.replace("fa-eye", "fa-eye-slash");
                                    } else {
                                        passwordField.type = "password";
                                        icon.classList.replace("fa-eye-slash", "fa-eye");
                                    }
                                }
                            </script>

                            {{-- <div class="mb-3 ">
                                <div class="form-check mt-2 h5">
                                    <input type="checkbox" class="form-check-input" onclick="myPasswordShow()"
                                        id="showPassword">
                                    <label class="form-check-label " for="showPassword">Show Password</label>
                                </div>

                                <script>
                                    function myPasswordShow() {
                                        var x = document.getElementById("myPassword");
                                        if (x.type === "password") {
                                            x.type = "text";
                                        } else {
                                            x.type = "password";
                                        }
                                        var y = document.getElementById("myPasswordConfirm");
                                        if (y.type === "password") {
                                            y.type = "text";
                                        } else {
                                            y.type = "password";
                                        }
                                    }
                                </script>
                            </div> --}}

                            <!-- Checkbox -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="agreeCheck" required>
                                    <label class="form-check-label" for="agreeCheck">
                                        <span>I agree to the
                                            <a href="{{ route('frontend_Terms_Conditions_Index') }}"
                                                class="text-primary"> Terms of Service </a> and
                                            <a href="{{ route('frontend_PrivacyPolicy_Index') }}"
                                                class="text-primary">Privacy Policy.</a>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <!-- Button Section -->
                            <div class="d-grid gap-2">
                                <!-- Register Button -->
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-account-plus me-2"></i>Create New Account
                                </button>

                                <!-- Login Redirect Button -->
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                                    <i class="mdi mdi-login me-2"></i>Login
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>
</section>
@endsection
