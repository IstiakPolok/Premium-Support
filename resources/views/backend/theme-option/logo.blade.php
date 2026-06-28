@extends('backend.layouts.master')
@section('content')
    @php
        $themeFaviconUrl = \App\Support\AdminBrandAssets::faviconUrl($logo ?? null);
        $themeFrontLogoUrl = \App\Support\AdminBrandAssets::frontLogoUrl($logo ?? null);
        $themeBackLogoUrl = \App\Support\AdminBrandAssets::backLogoUrl($logo ?? null);
    @endphp
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="p-0 border-bottom card">
            <div class="p-3 card-body">
                <h3 class="m-0">Theme Options</h3>
            </div>
        </div>
        <div class="card">
            <div class="row">
                <div class="col-lg-3 col-12">
                    <!-- Menu them -->
                    @include('backend.theme-option.components.theme-menu')
                    <!-- Menu them -->
                </div>
                <div class="col-lg-8 col-12">
                    <div class="py-5 rounded-3">
                        <form action="{{ route('backend_Settings_Logo_Update') }}" method="POST"
                            enctype="multipart/form-data" class="m-2">
                            @csrf
                            <div class="row gx-3">
                                <!-- input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="Favicon">
                                        <i class="fa-solid fa-icons me-2"></i> Favicon <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="favicon" class="form-control" id="Favicon">
                                    <img src="{{ $themeFaviconUrl }}" class="admin-logo-preview p-1 mt-2 border"
                                        style="width: 60px; max-height: 60px; object-fit: contain" alt="PSFM favicon"
                                        onerror="this.onerror=null;this.src='{{ $themeBackLogoUrl }}';">
                                </div>

                                <!-- Front Logo Input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="Front_Logo">
                                        <i class="fa-solid fa-image me-2"></i> Frontend Logo <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="frontlogo" class="form-control" id="Front_Logo">
                                    <img src="{{ $themeFrontLogoUrl }}" class="admin-logo-preview p-1 mt-2 border"
                                        style="width: 130px; min-height: 48px; max-height: 72px; object-fit: contain" alt="PSFM frontend logo"
                                        onerror="this.onerror=null;this.src='{{ $themeBackLogoUrl }}';">
                                </div>

                                <!-- Back Logo Input -->
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="Back_Logo">
                                        <i class="fa-solid fa-images me-2"></i> Backend Logo <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="backlogo" class="form-control" id="Back_Logo">
                                    <img src="{{ $themeBackLogoUrl }}" class="admin-logo-preview p-1 mt-2 border"
                                        style="width: 130px; min-height: 48px; max-height: 72px; object-fit: contain" alt="PSFM backend logo"
                                        onerror="this.onerror=null;this.src='{{ asset('/media/logo/backlogo.png') }}';">
                                </div>

                                <div class="col">
                                    <button class="btn btn-primary">
                                        <i class="fa-solid fa-pen-to-square me-2"></i>UPDATE
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
