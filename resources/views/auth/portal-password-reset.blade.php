@extends('frontend.layouts.master')
@section('meta_robots', 'noindex,nofollow')
@section('title', 'Portal Password Reset')
@section('content')
@php($locale = app()->getLocale())
<section class="py-5" style="background:#07172c;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-3">
                    <div class="card-body p-4 p-lg-5">
                        <span class="badge bg-danger mb-3">{{ $locale === 'ar' ? 'أمان أول تسجيل دخول' : 'FIRST LOGIN SECURITY' }}</span>
                        <h1 class="h3 fw-bold mb-2">{{ $locale === 'ar' ? 'إعادة تعيين كلمة مرور البوابة' : 'Reset Your Portal Password' }}</h1>
                        <p class="text-muted mb-4">{{ $locale === 'ar' ? 'لأمان بوابة PSFM، يجب تعيين كلمة مرور جديدة قبل الوصول إلى سجلات الموظفين أو الموردين.' : 'For PSFM portal security, this account must set a new password before accessing employee or supplier records.' }}</p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('portal_Password_Reset_Update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="current_password">{{ $locale === 'ar' ? 'كلمة المرور الحالية' : 'Current Password' }}</label>
                                <input type="password" name="current_password" id="current_password" class="form-control" required autocomplete="current-password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">{{ $locale === 'ar' ? 'كلمة مرور جديدة' : 'New Password' }}</label>
                                <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="password_confirmation">{{ $locale === 'ar' ? 'تأكيد كلمة المرور الجديدة' : 'Confirm New Password' }}</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fa-solid fa-shield-halved me-2"></i>{{ $locale === 'ar' ? 'تحديث كلمة المرور' : 'Update Password' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
