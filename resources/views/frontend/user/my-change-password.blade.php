@extends('frontend.user.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid pb-5 mb-5">
        <form action="{{ route('user_My_Change_Password_Update') }}" method="POST">
            @csrf

            <div class="card">
                <div class="card-header">
                    <span class="h4">
                        <i class="fa-solid fa-lock me-2"></i> Change Password
                    </span>
                </div>
                <div class="card-body">
                    <div class="row gx-3">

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
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-outline-danger me-2" type="reset">
                                    <i class="fas fa-redo me-2"></i>Reset
                                </button>
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="fa fa-lock me-2"></i>Change Password
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
