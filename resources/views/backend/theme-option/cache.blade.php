@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="p-0 border-bottom card">
            <div class="p-3 card-body">
                <h3 class="m-0">Cache Management</h3>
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

                        <div class="card-body text-center bg-primary text-white p-2 rounded-0 mb-2">
                            <h3 class="m-0 d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-tools me-2"></i> Cache Management
                            </h3>
                        </div>

                        <div class="py-2 rounded-3">
                            <a href="{{ route('admin_Settings_CacheClear') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-broom"></i> Cache Clear
                            </a>

                            <a href="{{ route('admin_Settings_ConfigClear') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-cogs"></i> Config Clear
                            </a>

                            <a href="{{ route('admin_Settings_RouteClear') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-road"></i> Route Clear
                            </a>

                            <a href="{{ route('admin_Settings_ViewClear') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-eye-slash"></i> View Clear
                            </a>

                            <a href="{{ route('admin_Settings_EventClear') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-calendar-minus"></i> Event Clear
                            </a>

                            <a href="{{ route('admin_Settings_OptimizeClear') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-bolt"></i> Optimize Clear
                            </a>
                        </div>
                    </div>

                    <div class="border p-2 mt-3">
                        <div class="card-body text-center bg-primary text-white p-2 rounded-0 mb-2">
                            <h3 class="m-0 d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-database me-2"></i> Cache Operations
                            </h3>
                        </div>

                        <div class="py-2 rounded-3">
                            <a href="{{ route('admin_Settings_CacheCache') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-database"></i> Cache Cache
                            </a>

                            <a href="{{ route('admin_Settings_ConfigCache') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-cog"></i> Config Cache
                            </a>

                            <a href="{{ route('admin_Settings_RouteCache') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-route"></i> Route Cache
                            </a>

                            <a href="{{ route('admin_Settings_ViewCache') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-eye"></i> View Cache
                            </a>

                            <a href="{{ route('admin_Settings_EventCache') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-calendar-plus"></i> Event Cache
                            </a>

                            <a href="{{ route('admin_Settings_Optimize') }}" class="btn btn-outline-primary rounded-0">
                                <i class="me-1 fa-solid fa-bolt"></i> Optimize
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
