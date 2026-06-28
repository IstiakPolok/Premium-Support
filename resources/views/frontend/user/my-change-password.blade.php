@extends('frontend.user.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid pb-5 mb-5">
        <form action="{{ route('user_My_Change_Password_Update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card">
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
                                <input type="text" name="current_password"
                                    value="{{ old('current_password') ?? $authUser->password_confirmation }}"
                                    class="form-control" placeholder="" id="current_password">
                            </div>

                            <!-- input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="password">
                                    Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password"
                                    value="{{ old('password') ?? $authUser->password_confirmation }}" class="form-control"
                                    placeholder="" id="password">
                            </div>

                            <!-- input -->
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="password_confirmation">
                                    Confirm Password <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password_confirmation"
                                    value="{{ old('password_confirmation') ?? $authUser->password_confirmation }}"
                                    class="form-control" placeholder="" id="password_confirmation">
                            </div>

                            <div class="mt-3">
                                <!-- List group -->
                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                                    <button class="btn btn-outline-primary" type="submit">Change</button>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </form>
    </section>
@endsection
