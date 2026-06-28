@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="p-0 border-bottom card">
            <div class="p-3 card-body">
                <h3 class="m-0">Sitemap Generated</h3>
            </div>
        </div>
        <div class="card">
            <div class="row">
                <div class="col-lg-3 col-12">
                    <!-- Menu them -->
                    @include('backend.theme-option.components.theme-menu')
                    <!-- Menu them -->
                </div>
                <div class="col-lg-9 col-12">

                    <div class="border p-2 mt-3">

                        <div class="card-body text-center bg-primary text-white p-2 rounded-0">
                            <h3 class="m-0 d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-check-circle me-2"></i> Sitemap Generated
                            </h3>
                        </div>

                        <div class="pt-3">
                            <a href="{{ route('admin_Settings_Sitemap_Generate') }}"
                                class="btn btn-outline-primary rounded-0">
                                <i class="fa-solid fa-sitemap me-1"></i> Sitemap Generated
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
