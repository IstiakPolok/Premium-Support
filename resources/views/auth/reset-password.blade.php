@extends('frontend.layouts.master')
@section('content')
@section('title', 'Set New Portal Password')
@php
    $authFrontLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl();
@endphp
<section class="container d-flex flex-column">
    <div class="row align-items-center justify-content-center g-0 min-vh-100">
        <div class="py-4 col-lg-5 col-md-8 py-xl-0">
            <!-- Card -->
            <div class="shadow card ">
                <!-- Card body -->
                <div class="p-3 card-body">
                    <div class="mb-4 text-center">
                        <a href="{{ route('home_Index') }}">
                            <img style="height: 45px" src="{{ $authFrontLogoUrl }}"
                                class="mb-2" alt="PSFM logo">
                        </a>
                        <h1 class="mb-1 fw-bold">Set New Portal Password</h1>
                        <span>Create a secure password for your approved PSFM portal account.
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
                    <form method="POST" action="{{ route('password.store') }}" class="text-left">
                        @csrf

                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <!-- Username -->
                        <div class="mb-2">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" id="email" class="form-control" name="email"
                                value="{{ old('email', $request->email) }}" autocomplete="username" required>
                        </div>


                        <!-- Password -->
                        <div class="mb-2 col-lg-12">
                            <label for="myPassword" class="form-label">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" id="myPassword" class="form-control" name="password"
                                placeholder="Create a secure password" autocomplete="new-password" required>
                        </div>

                        <!-- Password -->
                        <div class="mb-2 col-lg-12">
                            <label for="myPasswordConfirm" class="form-label">
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" id="myPasswordConfirm" class="form-control"
                                name="password_confirmation" placeholder="Confirm your secure password" autocomplete="new-password" required>
                        </div>

                        <div class="mb-3 col-lg-6">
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
                        </div>


                        <div>
                            <!-- Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary ">Reset Password</button>
                            </div>
                            <div class="d-grid mt-3 d-flex">
                                <a href="{{ route('login') }}" class="btn btn-success w-100 me-2">
                                    Back to Login
                                </a>
                                <a href="{{ route('frontend_Contact_Index') }}" class="btn btn-danger w-100">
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


{{-- <form method="POST" action="{{ route('password.store') }}">
@csrf

<!-- Password Reset Token -->
<input type="hidden" name="token" value="{{ $request->route('token') }}">

<!-- Password -->
<div class="mt-4">
    <x-input-label for="password" :value="__('Password')" />
    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
        autocomplete="new-password" />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<!-- Confirm Password -->
<div class="mt-4">
    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation"
        required autocomplete="new-password" />

    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
</div>

<div class="flex items-center justify-end mt-4">
    <x-primary-button>
        {{ __('Reset Password') }}
    </x-primary-button>
</div>
</form> --}}
