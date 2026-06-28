@extends('frontend.user.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid pb-5 mb-5">
        <div class="card">
            <div class="card-header">
                <span class="h4">
                    <i class="fa-solid fa-circle-info me-2"></i> Profile Info
                </span>
            </div>
            <div class="card-body">
                <form action="{{ route('user_My_Manage_Profile_Update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row gx-3">
                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="avatar">
                                <i class="fas fa-user-circle me-2"></i>
                                Avatar
                            </label>
                            <input type="file" name="avatar" value="{{ old('avatar') ?? $authUser->avatar }}"
                                class="form-control" placeholder="" id="avatar" accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="name">
                                <i class="fas fa-user me-2"></i>
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') ?? $authUser->name }}"
                                class="form-control" placeholder="" id="name">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="username">
                                <i class="fas fa-user-tag me-2"></i>
                                Username
                            </label>
                            <input type="text" name="username" value="{{ old('username') ?? $authUser->username }}"
                                class="form-control" placeholder="" id="username">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="organisation_name">
                                <i class="fas fa-user-tag me-2"></i>
                                Organisation Name
                            </label>
                            <input type="text" name="organisation_name"
                                value="{{ old('organisation_name') ?? $authUser->organisation_name }}" class="form-control"
                                placeholder="" id="organisation_name">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="email">
                                <i class="fas fa-envelope me-2"></i>
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') ?? $authUser->email }}"
                                class="form-control" placeholder="" id="email">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="number">
                                <i class="fas fa-phone me-2"></i>
                                Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="tel" name="number" value="{{ old('number') ?? $authUser->number }}"
                                class="form-control" placeholder="" id="number">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="countrySelect">
                                <i class="fas fa-globe me-2"></i>
                                Country
                            </label>
                            {{-- <input type="text" name="country" value="{{ old('country') ?? $authUser->country }}"
                                class="form-control" placeholder="" id="country"> --}}
                            @php
                                $countries = App\Models\Country::where('status', 1)->get();
                            @endphp
                            <select name="country" class="form-select text-dark" id="countrySelect">
                                <option disabled value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option @if ($authUser->country == $country->country_name) selected @endif
                                        value="{{ $country->country_name }}">
                                        {{ $country->country_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="address">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                Address
                            </label>
                            <input type="text" name="address" value="{{ old('address') ?? $authUser->address }}"
                                class="form-control" placeholder="" id="address">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="state">
                                <i class="fas fa-city me-2"></i>
                                State
                            </label>
                            <input type="text" name="state" value="{{ old('state') ?? $authUser->state }}"
                                class="form-control" placeholder="" id="state">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="zipcode">
                                <i class="fas fa-mail-bulk me-2"></i>
                                Post Code
                            </label>
                            <input type="text" name="zipcode" value="{{ old('zipcode') ?? $authUser->zipcode }}"
                                class="form-control" placeholder="" id="zipcode">
                        </div>
                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="city">
                                <i class="fas fa-building me-2"></i>
                                City
                            </label>
                            <input type="text" name="city" value="{{ old('city') ?? $authUser->city }}"
                                class="form-control" placeholder="" id="city">
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="preferred_locale">
                                <i class="fas fa-language me-2"></i>
                                Preferred Language
                            </label>
                            <select name="preferred_locale" class="form-select" id="preferred_locale">
                                <option value="en" @selected(old('preferred_locale', $authUser->preferred_locale ?: 'en') === 'en')>English</option>
                                <option value="ar" @selected(old('preferred_locale', $authUser->preferred_locale) === 'ar')>Arabic</option>
                            </select>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button class="btn btn-outline-danger rounded-pill1 px-4 me-2" type="reset">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                            <button class="btn btn-primary rounded-pill1 px-4" type="submit">
                                <i class="fas fa-save me-2"></i> Update Profile
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <span class="h4">
                    <i class="fa-solid fa-lock me-2"></i> Change Password
                </span>
            </div>
            <div class="card-body">
                <form action="{{ route('user_My_Change_Password_Update') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="row gx-3">

                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="current_password">
                                Current Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="current_password"
                                value=""
                                class="form-control" placeholder="" id="current_password">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="password">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password"
                                value="" class="form-control"
                                placeholder="" id="password">
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="password_confirmation">
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                value=""
                                class="form-control" placeholder="" id="password_confirmation">
                        </div>

                        <div class="mt-3">
                            <!-- List group -->
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-outline-danger rounded-pill1 px-4 me-2" type="reset">
                                    <i class="fas fa-redo me-2"></i> Reset
                                </button>
                                <button class="btn btn-primary" type="submit">
                                    <i class="fa fa-lock me-2"></i> Change
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
