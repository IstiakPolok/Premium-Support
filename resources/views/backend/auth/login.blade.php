@extends('backend.auth.layouts.master')
@section('content')
    @php
        $frontLogo = \App\Support\AdminBrandAssets::frontLogoUrl();
    @endphp
    <style>
        .psfm-admin-auth-shell {
            background: #07172c;
        }

        .psfm-admin-login {
            min-height: 100vh;
            background:
                radial-gradient(circle at 14% 16%, rgba(237, 28, 36, 0.28), transparent 28%),
                radial-gradient(circle at 84% 82%, rgba(255, 255, 255, 0.20), transparent 32%),
                linear-gradient(135deg, #07172c 0%, #102847 54%, #f8fafc 54%, #ffffff 100%);
            color: #ffffff;
            overflow-x: hidden;
        }

        .psfm-admin-login-grid {
            margin-left: 0;
            margin-right: 0;
            width: 100%;
        }

        .psfm-admin-login-form-col {
            max-width: 440px;
            min-width: 0;
        }

        .psfm-admin-login .card-body {
            padding: clamp(1.35rem, 5vw, 2.5rem);
        }

        .psfm-admin-login-card {
            border: 1px solid rgba(7, 23, 44, 0.08);
            border-radius: 16px;
            box-shadow: 0 30px 70px rgba(7, 23, 44, 0.18);
            overflow: hidden;
        }

        .psfm-admin-login-card::before {
            content: "";
            display: block;
            height: 5px;
            background: linear-gradient(90deg, #ed1c24, #c9a227, #07172c);
        }

        .psfm-admin-login-logo {
            max-width: min(190px, 72vw);
            max-height: 58px;
            object-fit: contain;
        }

        .psfm-admin-login-brandmark {
            align-items: center;
            background: #ffffff;
            border-radius: 14px;
            display: inline-flex;
            min-height: 72px;
            padding: .65rem 1rem;
        }

        .psfm-admin-login-title {
            color: #07172c;
            font-weight: 800;
            line-height: 1.2;
        }

        .psfm-admin-login-note {
            color: #64748b;
            font-size: .92rem;
            line-height: 1.55;
        }

        .psfm-admin-login-panel {
            background:
                linear-gradient(145deg, #07172c, #102847);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 18px;
            box-shadow: 0 24px 55px rgba(7, 23, 44, .20);
            padding: clamp(1.25rem, 3vw, 2rem);
        }

        .psfm-admin-login-panel h2 {
            color: #ffffff;
            font-size: clamp(1.65rem, 3vw, 2.65rem);
            font-weight: 900;
            letter-spacing: 0;
            line-height: 1.08;
        }

        .psfm-admin-login-panel p,
        .psfm-admin-login-panel small {
            color: rgba(255, 255, 255, .78);
        }

        .psfm-admin-login-pill {
            align-items: center;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 999px;
            color: #ffffff;
            display: inline-flex;
            font-size: .78rem;
            font-weight: 800;
            gap: .4rem;
            padding: .42rem .72rem;
        }

        .psfm-admin-login-list {
            display: grid;
            gap: .75rem;
            list-style: none;
            margin: 1.4rem 0 0;
            padding: 0;
        }

        .psfm-admin-login-list li {
            align-items: flex-start;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 12px;
            display: flex;
            gap: .7rem;
            padding: .8rem;
        }

        .psfm-admin-login-list i {
            color: #fecaca;
            margin-top: .15rem;
        }

        .psfm-admin-login .form-control {
            border-color: #dbe3ee;
            border-radius: 8px;
            min-height: 48px;
        }

        .psfm-admin-login .form-control:focus {
            border-color: rgba(237, 28, 36, .5);
            box-shadow: 0 0 0 .2rem rgba(237, 28, 36, .13);
        }

        .psfm-admin-login .btn-primary {
            min-height: 48px;
            border-color: #ed1c24;
            background: #ed1c24;
            border-radius: 8px;
            font-weight: 800;
            box-shadow: 0 14px 30px rgba(237, 28, 36, .22);
        }

        .psfm-admin-login .btn-primary:hover,
        .psfm-admin-login .btn-primary:focus {
            border-color: #c9151d;
            background: #c9151d;
        }

        .psfm-admin-login .form-check-input:checked {
            border-color: #ed1c24;
            background-color: #ed1c24;
        }

        .psfm-admin-login-secure-note {
            background: #f8fafc;
            border: 1px solid #e6ebf2;
            border-radius: 12px;
            color: #475569;
            font-size: .82rem;
            line-height: 1.5;
            padding: .8rem;
        }

        @media (max-width: 767.98px) {
            .psfm-admin-login {
                background: linear-gradient(180deg, #07172c 0%, #102847 42%, #ffffff 42%, #ffffff 100%);
            }

            .psfm-admin-login-grid {
                min-height: 100vh;
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            .psfm-admin-login-form-col {
                padding-left: 0 !important;
                padding-right: 0 !important;
                width: 100%;
            }

            .psfm-admin-login-panel {
                border-radius: 14px;
                margin-top: 1rem;
            }
        }

        @media (max-width: 991.98px) {
            .psfm-admin-login-panel-col {
                display: none !important;
            }
        }
    </style>
    <section class="psfm-admin-login container-fluid d-flex flex-column">
        <div class="row align-items-center justify-content-center g-4 min-vh-100 px-3 py-5 psfm-admin-login-grid">
            <div class="col-xl-5 col-lg-6 d-none d-lg-block psfm-admin-login-panel-col">
                <div class="psfm-admin-login-panel">
                    <span class="psfm-admin-login-pill">
                        <i class="bi bi-shield-lock"></i>
                        Secure PSFM operations access
                    </span>
                    <h2 class="mt-4 mb-3">Manage leads, services, SEO, and operations with clarity.</h2>
                    <p class="mb-0">
                        The admin portal is reserved for Premium Support Facility Management Ltd teams handling
                        client enquiries, facility service operations, manpower requests, content, and system health.
                    </p>
                    <ul class="psfm-admin-login-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>
                                <strong class="d-block">Review-first automation</strong>
                                <small>AI drafts and recommendations stay internal until approved.</small>
                            </span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>
                                <strong class="d-block">Protected client data</strong>
                                <small>CRM, bookings, vendors, and HR submissions remain behind admin access.</small>
                            </span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>
                                <strong class="d-block">Saudi corporate control</strong>
                                <small>Built for PSFM operations, sales, SEO, and management workflows.</small>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="py-4 col-xl-4 col-lg-5 col-md-7 py-xl-0 psfm-admin-login-form-col">
                <div class="card psfm-admin-login-card">
                    <!-- Card body -->
                    <div class="p-6 card-body">
                        <div class="mb-4 text-center">
                            <a href="{{ route('home_Index') }}" class="psfm-admin-login-brandmark" aria-label="Premium Support Facility Management website">
                                <img src="{{ $frontLogo }}" class="psfm-admin-login-logo" alt="Premium Support Facility Management logo">
                            </a>
                            <h1 class="h3 mt-4 mb-2 psfm-admin-login-title">PSFM Admin Portal</h1>
                            <p class="mb-0 psfm-admin-login-note">Secure access for enquiries, leads, content, SEO, and operations management.</p>
                        </div>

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

                        <!-- Form -->
                        <form method="POST" action="{{ route('admin_Login') }}">
                            @csrf
                            <!-- Username -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Username or email</label>
                                <input type="text" id="email" class="form-control" name="login"
                                    placeholder="Enter username or email" value="" required="" autocomplete="username">
                            </div>
                            <!-- Password -->
                            <div class="mb-3">
                                <label for="myInput" class="form-label fw-bold">Password</label>
                                <input type="password" id="myInput" class="form-control" name="password"
                                    placeholder="Enter password" value="" required="" autocomplete="current-password">

                                <div class="form-check mt-3">
                                    <input type="checkbox" class="form-check-input" onclick="myAdminPasswordShow()"
                                        id="showPassword">
                                    <label class="form-check-label fw-semibold" for="showPassword">Show Password</label>
                                </div>

                                <script>
                                    function myAdminPasswordShow() {
                                        var x = document.getElementById("myInput");
                                        if (x.type === "password") {
                                            x.type = "text";
                                        } else {
                                            x.type = "password";
                                        }
                                    }
                                </script>

                            </div>
                            <div>
                                <!-- Button -->
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Sign in securely</button>
                                </div>
                            </div>
                        </form>
                        <div class="psfm-admin-login-secure-note mt-4">
                            Authorized PSFM users only. Keep credentials private and sign out after shared-device use.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
