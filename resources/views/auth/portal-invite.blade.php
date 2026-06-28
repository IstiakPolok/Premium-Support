@extends('frontend.layouts.master')
@section('meta_robots', 'noindex,nofollow')
@section('title', 'Portal Invite')
@section('content')
@php
    $user = $invite->user;
    $locale = app()->getLocale();
    $portalLabel = ($invite->portal_type === 'vendor')
        ? ($locale === 'ar' ? 'بوابة الموردين' : 'Supplier Portal')
        : ($locale === 'ar' ? 'بوابة الموظفين' : 'Employee Portal');
@endphp
<section class="py-5" style="background:#07172c;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-3">
                    <div class="card-body p-4 p-lg-5">
                        <span class="badge bg-danger mb-3">PSFM SECURE PORTAL</span>
                        <h1 class="h3 fw-bold mb-2">{{ $locale === 'ar' ? 'دعوة' : 'Invite' }} {{ $portalLabel }}</h1>
                        <p class="text-muted mb-4">{{ $locale === 'ar' ? 'أنشئ كلمة المرور للوصول المعتمد إلى بوابة PSFM. تنتهي صلاحية هذه الدعوة في' : 'Create your password for approved PSFM portal access. This invite expires on' }} {{ optional($invite->expires_at)->format('d M Y H:i') }}.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="alert alert-light border">
                            <strong>{{ $user->name }}</strong><br>
                            {{ $user->email }}<br>
                            {{ $portalLabel }}
                        </div>

                        <form action="{{ route('portal_Invite_Complete', ['token' => $token]) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="password">{{ $locale === 'ar' ? 'كلمة مرور جديدة' : 'New Password' }}</label>
                                <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="password_confirmation">{{ $locale === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password' }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-lock me-2"></i>{{ $locale === 'ar' ? 'إنشاء كلمة مرور البوابة' : 'Create Portal Password' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
