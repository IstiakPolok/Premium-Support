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
                            <input type="file" name="avatar"
                                class="form-control @error('avatar') is-invalid @enderror" id="avatar"
                                accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                            <small class="text-muted">Upload a clear JPG, PNG, GIF, or WebP profile image up to 5 MB.</small>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="name">
                                <i class="fas fa-user me-2"></i>
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $authUser->name) }}"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Full name"
                                id="name" autocomplete="name" required maxlength="255">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="username">
                                <i class="fas fa-user-tag me-2"></i>
                                Username
                            </label>
                            <input type="text" name="username" value="{{ old('username', $authUser->username) }}"
                                class="form-control @error('username') is-invalid @enderror" placeholder="Portal username"
                                id="username" autocomplete="username" maxlength="255">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="organisation_name">
                                <i class="fas fa-user-tag me-2"></i>
                                Organisation Name
                            </label>
                            <input type="text" name="organisation_name"
                                value="{{ old('organisation_name', $authUser->organisation_name) }}" class="form-control @error('organisation_name') is-invalid @enderror"
                                placeholder="Company or department name" id="organisation_name" autocomplete="organization" maxlength="255">
                            @error('organisation_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="email">
                                <i class="fas fa-envelope me-2"></i>
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $authUser->email) }}"
                                class="form-control @error('email') is-invalid @enderror" placeholder="name@company.com"
                                id="email" autocomplete="email" required maxlength="255">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="number">
                                <i class="fas fa-phone me-2"></i>
                                Phone Number <span class="text-danger">*</span>
                            </label>
                            <input type="tel" name="number" value="{{ old('number', $authUser->number) }}"
                                class="form-control @error('number') is-invalid @enderror" placeholder="+966 5X XXX XXXX"
                                id="number" autocomplete="tel" required maxlength="40">
                            @error('number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                            <select name="country" class="form-select text-dark @error('country') is-invalid @enderror" id="countrySelect" autocomplete="country-name">
                                <option disabled value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option @selected(old('country', $authUser->country) == $country->country_name)
                                        value="{{ $country->country_name }}">
                                        {{ $country->country_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label" for="address">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                Address
                            </label>
                            <input type="text" name="address" value="{{ old('address', $authUser->address) }}"
                                class="form-control @error('address') is-invalid @enderror" placeholder="Office, site, or street address"
                                id="address" autocomplete="street-address" maxlength="255">
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="state">
                                <i class="fas fa-city me-2"></i>
                                State
                            </label>
                            <input type="text" name="state" value="{{ old('state', $authUser->state) }}"
                                class="form-control @error('state') is-invalid @enderror" placeholder="Province or region"
                                id="state" autocomplete="address-level1" maxlength="255">
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="zipcode">
                                <i class="fas fa-mail-bulk me-2"></i>
                                Post Code
                            </label>
                            <input type="text" name="zipcode" value="{{ old('zipcode', $authUser->zipcode) }}"
                                class="form-control @error('zipcode') is-invalid @enderror" placeholder="Postal code"
                                id="zipcode" autocomplete="postal-code" maxlength="255">
                            @error('zipcode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- input -->
                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="city">
                                <i class="fas fa-building me-2"></i>
                                City
                            </label>
                            <input type="text" name="city" value="{{ old('city', $authUser->city) }}"
                                class="form-control @error('city') is-invalid @enderror" placeholder="City"
                                id="city" autocomplete="address-level2" maxlength="255">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3 col-md-4">
                            <label class="form-label" for="preferred_locale">
                                <i class="fas fa-language me-2"></i>
                                Preferred Language
                            </label>
                            <select name="preferred_locale" class="form-select @error('preferred_locale') is-invalid @enderror" id="preferred_locale">
                                <option value="en" @selected(old('preferred_locale', $authUser->preferred_locale ?: 'en') === 'en')>English</option>
                                <option value="ar" @selected(old('preferred_locale', $authUser->preferred_locale) === 'ar')>Arabic</option>
                            </select>
                            @error('preferred_locale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4 d-flex flex-column flex-sm-row gap-2 justify-content-end">
                            <button class="btn btn-outline-danger rounded-pill1 px-4" type="reset">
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
                                class="form-control @error('current_password') is-invalid @enderror"
                                placeholder="Enter your current password" id="current_password"
                                autocomplete="current-password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="password">
                                New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter a new secure password" id="password"
                                autocomplete="new-password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- input -->
                        <div class="mb-3 col-md-12">
                            <label class="form-label" for="password_confirmation">
                                Confirm New Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                placeholder="Confirm the new password" id="password_confirmation"
                                autocomplete="new-password" required>
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-3">
                            <!-- List group -->
                            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-end">
                                <button class="btn btn-outline-danger rounded-pill1 px-4" type="reset">
                                    <i class="fas fa-redo me-2"></i> Reset
                                </button>
                                <button class="btn btn-primary px-4" type="submit">
                                    <i class="fa fa-lock me-2"></i> Change Password
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
