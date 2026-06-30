@extends('frontend.layouts.master')
@section('meta_robots', 'noindex,nofollow')
@section('content')
@section('title', 'Login')
@php
    $authFrontLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl();
    $authHeroBackground = \App\Support\PsfmMedia::websiteHeroImage();
    $locale = app()->getLocale();
    $intendedPortal = $intendedPortal ?? request('portal', 'customer');
    $portalCopies = [
        'customer' => [
            'title' => $locale === 'ar' ? 'تسجيل دخول بوابة PSFM' : 'PSFM Portal Login',
            'eyebrow' => $locale === 'ar' ? 'دخول معتمد للعملاء والفرق والموردين.' : 'Approved access for clients, teams, and suppliers.',
            'login_label' => $locale === 'ar' ? 'البريد الإلكتروني أو اسم المستخدم أو الجوال' : 'Email, Username, or Phone',
            'help' => $locale === 'ar' ? 'تواصل مع PSFM إذا كنت تحتاج إلى تفعيل حساب البوابة.' : 'Contact PSFM if your portal account needs activation.',
        ],
        'employee' => [
            'title' => $locale === 'ar' ? 'بوابة الموظفين' : 'Employee Portal',
            'eyebrow' => $locale === 'ar' ? 'دخول موظفي PSFM المعتمدين للعمليات والموارد البشرية.' : 'Approved PSFM employee access for HR and operations.',
            'login_label' => $locale === 'ar' ? 'بريد الموظف أو اسم المستخدم أو الجوال' : 'Employee Email, Username, or Phone',
            'help' => $locale === 'ar' ? 'يجب أن يكون الحساب مطابقا لملف موظف معتمد لدى PSFM.' : 'The account must match an approved PSFM employee profile.',
        ],
        'vendor' => [
            'title' => $locale === 'ar' ? 'بوابة الموردين وإدارة البائعين' : 'Supplier Portal / Vendor Management Portal',
            'eyebrow' => $locale === 'ar' ? 'دخول الموردين المعتمدين لمراجعة التنسيق والجاهزية.' : 'Approved supplier access for vendor coordination and readiness.',
            'login_label' => $locale === 'ar' ? 'بريد المورد أو اسم المستخدم أو الجوال' : 'Supplier Email, Username, or Phone',
            'help' => $locale === 'ar' ? 'يجب أن يكون الحساب مطابقا لملف مورد معتمد لدى PSFM.' : 'The account must match an approved PSFM supplier profile.',
        ],
        'support' => [
            'title' => $locale === 'ar' ? 'دعم بوابة PSFM' : 'PSFM Support Portal',
            'eyebrow' => $locale === 'ar' ? 'دخول آمن لطلبات الدعم ومتابعة الحسابات المعتمدة.' : 'Secure access for portal support requests and approved account follow-up.',
            'login_label' => $locale === 'ar' ? 'البريد الإلكتروني أو اسم المستخدم أو الجوال' : 'Email, Username, or Phone',
            'help' => $locale === 'ar' ? 'استخدم هذا المسار لطلب دعم الدخول أو متابعة تفعيل الحساب.' : 'Use this access path for portal support or account activation follow-up.',
        ],
    ];
    $portalCopy = $portalCopies[$intendedPortal] ?? $portalCopies['customer'];
    $portalTypeLabel = $locale === 'ar' ? 'نوع البوابة' : 'Portal Type';
    $employeeLabel = $locale === 'ar' ? 'الموظفون' : 'Employee';
    $supplierLabel = $locale === 'ar' ? 'الموردون' : 'Supplier';
    $supportLabel = $locale === 'ar' ? 'الدعم' : 'Support';
    $rememberLabel = $locale === 'ar' ? 'تذكرني' : 'Remember me';
    $forgotLabel = $locale === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot password?';
    $contactLabel = $locale === 'ar' ? 'تواصل مع PSFM' : 'Contact PSFM';
    $loginButtonLabel = $locale === 'ar' ? 'تسجيل الدخول' : 'Login';
    $supportPortalUrl = \Illuminate\Support\Facades\Route::has('support_Login') ? route('support_Login') : route('frontend_Contact_Index');
    $passwordLabel = $locale === 'ar' ? 'كلمة المرور' : 'Password';
    $twoFactorLabel = $locale === 'ar' ? 'رمز التحقق عند التفعيل' : 'Verification Code if Enabled';
    $emailPlaceholder = $locale === 'ar' ? 'أدخل البريد الإلكتروني أو اسم المستخدم' : 'Enter your email or username';
    $passwordPlaceholder = $locale === 'ar' ? 'أدخل كلمة المرور' : 'Enter your password';
    $twoFactorPlaceholder = $locale === 'ar' ? 'أدخل رمز التحقق المرسل للبريد' : 'Enter the emailed verification code';
    $supportTitle = $locale === 'ar' ? 'دعم الدخول إلى البوابة' : 'Portal Access Support';
    $supportCopy = $locale === 'ar'
        ? 'تدعم PSFM دخول الموظفين والموردين المعتمدين فقط. إذا لم يتم تفعيل حسابك، يرجى التواصل مع الإدارة أو فريق المشتريات.'
        : 'PSFM portal access is reserved for approved employees and suppliers. If your account is not active, contact HR, Procurement, or PSFM support.';
    $accessSteps = $locale === 'ar'
        ? [
            ['title' => 'حساب معتمد', 'body' => 'يجب أن يكون حساب البوابة فعالا ومعتمدا لدى PSFM.'],
            ['title' => 'ملف مطابق', 'body' => 'يجب أن يتطابق دخول الموظف أو المورد مع ملفه المعتمد لدى PSFM.'],
            ['title' => 'وصول آمن', 'body' => 'تعرض بيانات الموارد البشرية أو الموردين للحساب المخول فقط.'],
        ]
        : [
            ['title' => 'Approved account', 'body' => 'The portal account must be active and approved by PSFM.'],
            ['title' => 'Verified profile', 'body' => 'Employee and supplier access must match the approved PSFM profile.'],
            ['title' => 'Secure access', 'body' => 'HR, account, and supplier information is shown only to the authorised portal user.'],
        ];
@endphp

<style>
    .psfm-login-page {
        background:
            linear-gradient(135deg, rgba(7, 23, 44, 0.96), rgba(15, 31, 54, 0.92)),
            radial-gradient(circle at 12% 18%, rgba(237, 28, 36, 0.22), transparent 30%),
            #07172c;
        color: #ffffff;
    }

    .psfm-login-shell {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(360px, 0.95fr);
        gap: 28px;
        align-items: stretch;
        padding-block: clamp(48px, 6vw, 76px);
    }

    .psfm-login-info,
    .psfm-login-card {
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 8px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.24);
    }

    .psfm-login-info {
        min-height: 100%;
        padding: clamp(26px, 3vw, 38px);
        background:
            linear-gradient(160deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.04)),
            rgba(255, 255, 255, 0.06);
    }

    .psfm-login-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 8px 12px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.08);
    }

    .psfm-login-page .psfm-login-info h2 {
        color: #ffffff !important;
        font-size: clamp(1.8rem, 3vw, 3rem);
        line-height: 1.06;
        letter-spacing: 0;
        margin-bottom: 16px;
    }

    .psfm-login-page .psfm-login-info p,
    .psfm-login-page .psfm-login-step p {
        color: rgba(255, 255, 255, 0.9) !important;
        line-height: 1.7;
    }

    .psfm-login-page .psfm-login-step strong {
        color: #ffffff !important;
    }

    .psfm-login-steps {
        display: grid;
        gap: 12px;
        margin-top: 26px;
    }

    .psfm-login-step {
        display: grid;
        grid-template-columns: 42px minmax(0, 1fr);
        gap: 12px;
        padding: 16px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .psfm-login-step i {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        background: #ed1c24;
        color: #ffffff;
    }

    .psfm-login-step strong {
        display: block;
        color: #ffffff;
        margin-bottom: 4px;
    }

    .psfm-login-card {
        background: #ffffff;
        color: #0f172a;
        overflow: hidden;
    }

    .psfm-login-card-header {
        padding: 28px 28px 20px;
        border-bottom: 1px solid #e6edf5;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        text-align: center;
    }

    .psfm-login-card-header img {
        max-height: 46px;
        width: auto;
        margin-bottom: 16px;
    }

    .psfm-login-card-header h2 {
        color: #07172c;
        margin-bottom: 8px;
        letter-spacing: 0;
    }

    .psfm-login-card-header span {
        display: block;
        color: #64748b;
        line-height: 1.55;
    }

    .psfm-login-form {
        padding: 26px 28px 30px;
    }

    .psfm-portal-switch {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .psfm-portal-switch a,
    .psfm-login-form .btn {
        min-height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 8px;
        font-weight: 800;
        line-height: 1.2;
        white-space: normal;
    }

    .psfm-login-form .form-control,
    .psfm-login-form .input-group-text {
        min-height: 48px;
        border-color: #d8e0ea;
    }

    .psfm-login-form .form-label {
        color: #0f172a;
        font-weight: 800;
    }

    .psfm-login-form .form-text {
        color: #64748b;
        line-height: 1.5;
    }

    .psfm-login-actions {
        display: grid;
        gap: 10px;
    }

    .psfm-login-support-link {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #e6edf5;
        text-align: center;
        color: #64748b;
        font-size: 0.92rem;
    }

    html[dir="rtl"] .psfm-login-page {
        text-align: right;
    }

    @media (max-width: 991.98px) {
        .psfm-login-shell {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575.98px) {
        .psfm-login-shell {
            padding-block: 28px 42px;
        }

        .psfm-login-info,
        .psfm-login-card-header,
        .psfm-login-form {
            padding: 22px;
        }

        .psfm-portal-switch {
            grid-template-columns: 1fr;
        }

        .psfm-login-step {
            grid-template-columns: 36px minmax(0, 1fr);
            padding: 14px;
        }

        .psfm-login-step i {
            width: 36px;
            height: 36px;
        }
    }
</style>


{{-- <!-- Page Banner --> --}}
<div class="site-breadcrumb">
    <div class="site-breadcrumb-wrapper"
        style="background: url({{ $authHeroBackground }})">
        <div class="container">
            <h2 class="breadcrumb-title">{{ $portalCopy['title'] }}</h2>
            <ul class="breadcrumb-menu">
                <li><a href="{{ route('home_Index') }}"><i class="far fa-home"></i> Home</a></li>
                <li class="active">{{ $portalCopy['title'] }}</li>
            </ul>
        </div>
    </div>
</div>
{{-- <!-- Page Banner --> --}}


<section class="psfm-login-page">
    <div class="container">
        <div class="psfm-login-shell">
            <aside class="psfm-login-info">
                <span class="psfm-login-kicker">
                    <i class="fa-solid fa-shield-check"></i>
                    {{ $supportTitle }}
                </span>
                <h2>{{ $portalCopy['title'] }}</h2>
                <p>{{ $supportCopy }}</p>
                <div class="psfm-login-steps">
                    @foreach ($accessSteps as $step)
                        <div class="psfm-login-step">
                            <i class="fa-solid fa-check"></i>
                            <div>
                                <strong>{{ $step['title'] }}</strong>
                                <p class="mb-0">{{ $step['body'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>

            <div class="psfm-login-card">
                <div class="psfm-login-card-header">
                            <a href="{{ route('home_Index') }}">
                        <img src="{{ $authFrontLogoUrl }}" alt="PSFM">
                            </a>
                    <h2 class="fw-bold">{{ $portalCopy['title'] }}</h2>
                            <span>{{ $portalCopy['eyebrow'] }}
                                <a href="{{ route('frontend_Contact_Index') }}" class="ms-1 text-primary">
                                    <i class="fa-solid fa-headset me-1"></i>{{ $contactLabel }}
                                </a>
                            </span>
                        </div>

                <div class="psfm-login-form">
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

                        <form method="POST" action="{{ route('login') }}" class="text-left">
                            @csrf
                            <input type="hidden" name="intended_portal" value="{{ $intendedPortal }}">

                            <div class="mb-3">
                                <label class="form-label">{{ $portalTypeLabel }}</label>
                            <div class="psfm-portal-switch">
                                        <a href="{{ route('employee_Login') }}" class="btn {{ $intendedPortal === 'employee' ? 'btn-danger' : 'btn-outline-secondary' }} w-100">
                                            <i class="fa-solid fa-id-card-clip me-1"></i>{{ $employeeLabel }}
                                        </a>
                                        <a href="{{ route('supplier_Login') }}" class="btn {{ $intendedPortal === 'vendor' ? 'btn-danger' : 'btn-outline-secondary' }} w-100">
                                            <i class="fa-solid fa-truck-field me-1"></i>{{ $supplierLabel }}
                                        </a>
                                        <a href="{{ $supportPortalUrl }}" class="btn {{ $intendedPortal === 'support' ? 'btn-danger' : 'btn-outline-secondary' }} w-100">
                                            <i class="fa-solid fa-headset me-1"></i>{{ $supportLabel }}
                                        </a>
                                </div>
                            </div>

                            <!-- Email / Username / Phone -->
                            <div class="mb-3">
                                <label for="login" class="form-label">{{ $portalCopy['login_label'] }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-user text-muted"></i></span>
                                    <input type="text" id="login" name="login" class="form-control"
                                    value="{{ old('login') }}" placeholder="{{ $emailPlaceholder }}" autocomplete="username" required>
                                </div>
                                <div class="form-text">{{ $portalCopy['help'] }}</div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                            <label for="myPassword" class="form-label">{{ $passwordLabel }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i
                                            class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="password" id="myPassword" name="password" class="form-control"
                                    placeholder="{{ $passwordPlaceholder }}" autocomplete="current-password" required>
                                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword(this)">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="two_factor_code" class="form-label">{{ $twoFactorLabel }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="fa-solid fa-shield-halved text-muted"></i></span>
                                    <input type="text" id="two_factor_code" name="two_factor_code" class="form-control"
                                        value="{{ old('two_factor_code') }}" placeholder="{{ $twoFactorPlaceholder }}" inputmode="numeric" autocomplete="one-time-code">
                                </div>
                                <div class="form-text">{{ $locale === 'ar' ? 'اتركه فارغا إذا لم يطلب النظام رمز تحقق.' : 'Leave blank unless the portal asks for a verification code.' }}</div>
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberme" name="remember" value="1">
                                    <label class="form-check-label" for="rememberme">{{ $rememberLabel }}</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="text-primary">
                                    <i class="fa-solid fa-key me-1"></i> {{ $forgotLabel }}
                                </a>
                            </div>

                        <div class="psfm-login-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-sign-in-alt me-2"></i>{{ $loginButtonLabel }}
                                </button>
                                <a href="{{ route('frontend_Contact_Index') }}" class="btn btn-outline-primary">
                                    <i class="fa-solid fa-headset me-2"></i>{{ $contactLabel }}
                                </a>
                            </div>
                        <div class="psfm-login-support-link">
                            {{ $locale === 'ar' ? 'للمساعدة في تفعيل الحساب أو تغيير نوع البوابة، تواصل مع فريق PSFM.' : 'For account activation or portal type changes, contact the PSFM team.' }}
                        </div>

                        </form>

                        <!-- Password Toggle Script -->
                        <script>
                            function togglePassword(trigger) {
                                let passwordField = document.getElementById("myPassword");
                                let icon = trigger.querySelector("i");
                                if (passwordField.type === "password") {
                                    passwordField.type = "text";
                                    icon.classList.replace("fa-eye", "fa-eye-slash");
                                } else {
                                    passwordField.type = "password";
                                    icon.classList.replace("fa-eye-slash", "fa-eye");
                                }
                            }
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
