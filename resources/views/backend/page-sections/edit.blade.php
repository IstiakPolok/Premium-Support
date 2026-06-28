@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Page Section</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('backend_Home_Index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Page_Sections_Index') }}">Page Sections</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Update Section</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('backend_Page_Sections_Index') }}" class="btn btn-outline-secondary">Back to Sections</a>
                </div>
            </div>
        </div>

        @if (Session::get('success_message'))
            <div class="alert alert-success">{{ session('success_message') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('backend_Page_Sections_Update', $section) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('backend.page-sections._form', ['section' => $section])
        </form>
    </section>
@endsection
