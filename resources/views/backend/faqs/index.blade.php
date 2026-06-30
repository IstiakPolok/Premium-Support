@extends('backend.layouts.master')
@section('content')
    <!-- Container fluid -->
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Page header -->
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-2 mb-lg-0">
                        <h1 class="mb-0 h2 fw-bold">Faqs </h1>
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Faqs
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Faq_Create') }}" class="btn btn-primary me-2">
                            <i class="fa-solid fa-plus me-2"></i>Add Faq
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-1 fw-bold">FAQ Content Intelligence</h2>
                            <p class="mb-0 text-muted">Customer objection coverage, generated-draft review, and structured-data safety.</p>
                        </div>
                        <span class="badge bg-light text-dark border">Visible FAQ before schema</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="row g-3">
                            @foreach ($faqContentIntelligence as $item)
                                <div class="col-xl col-md-6">
                                    <a href="{{ $item['route'] }}" class="admin-report-card text-decoration-none h-100">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <small class="text-uppercase fw-bold">{{ $item['label'] }}</small>
                                            <span class="badge {{ $item['tone'] }}">Live</span>
                                        </div>
                                        <strong>{{ $item['value'] }}</strong>
                                        <small>{{ $item['description'] }}</small>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h2 class="h5 mb-1 fw-bold">Smart FAQ Options</h2>
                        <p class="mb-0 text-muted">Recommended actions for FAQ approval, bilingual quality, and safe public SEO support.</p>
                    </div>
                    <div class="card-body pt-0">
                        <div class="admin-smart-option-list">
                            @foreach ($faqContentOptions as $option)
                                <div class="admin-smart-option">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-danger mt-1"><i class="fa-solid fa-circle-question"></i></span>
                                        <div>
                                            <h3 class="h6 mb-1 fw-bold">{{ $option['title'] }}</h3>
                                            <p class="mb-0 text-muted">{{ $option['description'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <!-- Card -->
                <div class="card rounded-3">

                    <div class="card-header">
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Faq_Index']) ? 'btn-primary' : 'btn-outline-primary  text-dark' }}"
                            href="{{ route('backend_Faq_Index') }}">
                            All <span class="ms-2 badge bg-primary border rounded-5">{{ $faq }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Faq_Active']) ? 'btn-success' : 'btn-outline-success  text-dark' }}"
                            id="active-tab" href="{{ route('backend_Faq_Active') }}">
                            Active <span class="ms-2 badge bg-success border rounded-5">{{ $active_faqs }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Faq_Pending']) ? 'btn-warning' : 'btn-outline-warning  text-dark' }}"
                            id="pending-tab" href="{{ route('backend_Faq_Pending') }}">
                            Pending <span class="ms-2 badge bg-warning border rounded-5">{{ $pending_faqs }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->routeIs(['backend_Faq_Drafts']) ? 'btn-danger' : 'btn-outline-danger  text-dark' }}"
                            id="draft-tab" href="{{ route('backend_Faq_Drafts') }}">
                            Draft <span class="ms-2 badge bg-danger border rounded-5">{{ $draft_faqs }}</span>
                        </a>
                        <a class="me-1 mt-2 px-3 btn btn-sm rounded-0 border-2 {{ request()->boolean('generated_drafts') ? 'btn-dark' : 'btn-outline-dark text-dark' }}"
                            href="{{ route('backend_Faq_Index', ['generated_drafts' => 1]) }}">
                            Generated Review <span class="ms-2 badge bg-dark border rounded-5">{{ $generated_faq_drafts ?? 0 }}</span>
                        </a>
                    </div>

                    <div class="card-body col-md-12">
                        <!-- Form -->
                        <form action="{{ route('backend_Faq_Search') }}" method="GET"
                            class="d-flex flex-column flex-md-row gap-2 align-items-stretch col-12">
                            <div class="position-relative flex-grow-1">
                                <span class="pt-2 position-absolute ps-3 search-icon">
                                    <i class="fe fe-search"></i>
                                </span>
                                <input type="search" name="search" class="form-control ps-6" value="{{ request('search') }}"
                                    placeholder="Search FAQ question, Arabic title, or record ID" aria-label="Search FAQ records">
                            </div>
                            <button class="btn btn-primary" type="submit" aria-label="Search FAQ records">
                                <i class="fa-solid fa-search"></i>
                            </button>
                            <a href="{{ route('backend_Faq_Index') }}" class="btn btn-dark" aria-label="Reset FAQ search">
                                <i class="fa-solid fa-arrow-rotate-right"></i>
                            </a>
                        </form>
                    </div>

                    <div class="border-0 table-responsive">
                        <!-- Table -->
                        <table class="table mb-0 text-nowrap table-hover table-centered table-with-checkbox">
                            <!-- Table Head -->
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="checkAll">
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>FAQ Question</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Table body -->
                                @forelse ($faqs as $item)
                                    @php
                                        $faqTitle = $item->title ?: 'Untitled PSFM FAQ';
                                        $faqCheckboxId = 'faqRow' . $item->id;
                                        $faqDropdownId = 'faqStatusDropdown' . $item->id;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="{{ $faqCheckboxId }}">
                                                <label class="form-check-label" for="{{ $faqCheckboxId }}"></label>
                                            </div>
                                        </td>
                                        <td>
                                            <h5 class="mb-0 text-primary-hover">
                                                <a href="{{ route('backend_Faq_Edit', $item->id) }}" class="text-inherit">
                                                    {{ $faqTitle }}
                                                </a>
                                            </h5>
                                            @if (!empty($item->title_ar))
                                                <div class="small text-muted mt-1" dir="rtl">{{ $item->title_ar }}</div>
                                            @endif
                                            @if (!empty($item->is_generated_draft))
                                                <span class="badge bg-info mt-2">Generated Draft</span>
                                                @if (!empty($item->seo_score_en) || !empty($item->seo_score_ar))
                                                    <span class="badge bg-light text-dark mt-2">EN {{ $item->seo_score_en ?: 'N/A' }} / AR {{ $item->seo_score_ar ?: 'N/A' }}</span>
                                                @endif
                                            @endif

                                            <a class="btn btn-sm btn-outline-danger me-1 mt-1"
                                                href="{{ route('backend_Faq_Destory', $item->id) }}"
                                                onclick="return confirm({{ Js::from('Are you sure you want to delete ' . $faqTitle . '?') }})">
                                                <i class="fe fe-trash"></i> Delete
                                            </a>

                                            <a class="btn btn-sm btn-outline-warning me-1 mt-1"
                                                href="{{ route('backend_Faq_Edit', $item->id) }}">
                                                <i class="fe fe-edit me-1"></i> Edit
                                            </a>
                                            <a class="btn btn-sm btn-outline-dark me-1 mt-1"
                                                href="{{ route('backend_Faq_Edit', $item->id) }}">
                                                <i class="fe fe-eye me-1"></i> View
                                            </a>
                                        </td>
                                        <td>
                                            @if ((int) $item->status === 1)
                                                <span class="badge bg-success badge-dot me-1"></span> Active
                                            @elseif ((int) $item->status === 2)
                                                <span class="badge bg-info badge-dot me-1"></span> Pending
                                            @elseif ((int) $item->status === 0)
                                                <span class="badge bg-warning badge-dot me-1"></span> Draft
                                            @else
                                                <span class="text-muted">Unclassified</span>
                                            @endif
                                            <span class="dropdown dropstart">
                                                <button class="btn-icon btn btn-ghost btn-sm rounded-circle" type="button"
                                                    id="{{ $faqDropdownId }}" data-bs-toggle="dropdown"
                                                    data-bs-offset="-20,20" aria-expanded="false" aria-label="Change {{ $faqTitle }} status">
                                                    <i class="fe fe-more-vertical"></i>
                                                </button>
                                                <span class="dropdown-menu" aria-labelledby="{{ $faqDropdownId }}"
                                                    style="">
                                                    <span class="dropdown-header">Status</span>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Faq_Status', ['faq' => $item->id, "status" => 1]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Active
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Faq_Status', ['faq' => $item->id, "status" => 2]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Pending
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backend_Faq_Status', ['faq' => $item->id, "status" => 0]) }}">
                                                        <i class="fe fe-edit dropdown-item-icon"></i> Draft
                                                    </a>
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-4 text-center text-muted">
                                            No FAQ records match the current view.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer">
                        {{ $faqs->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
