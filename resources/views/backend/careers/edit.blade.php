@extends('backend.layouts.master')
@section('content')
    <section class="p-2 p-lg-4 container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-12">
                <div class="pb-3 mb-3 border-bottom d-md-flex align-items-center justify-content-between">
                    <div class="mb-3 mb-md-0">
                        <h1 class="mb-1 h2 fw-bold">Update Career Opening</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('backend_Home_Index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{ route('backend_Career_Index') }}">Career Openings</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Update Opening</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('backend_Career_Index') }}" class="btn btn-outline-secondary">Back to Openings</a>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('backend_Career_Update', $career) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-xl-9 col-lg-8 col-md-12 col-12">
                    <div class="mb-4 card">
                        <div class="card-header">
                            <h4 class="mb-0"><i class="fa-solid fa-briefcase me-2"></i>Role Overview</h4>
                        </div>
                        <div class="card-body">
                            <div class="row gx-3">
                                <div class="mb-3 col-md-8">
                                    <label class="form-label" for="title">Role Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" value="{{ old('title', $career->title) }}" class="form-control" id="title" required>
                                </div>
                                <div class="mb-3 col-md-8">
                                    <label class="form-label" for="title_ar">Arabic Role Title</label>
                                    <input type="text" name="title_ar" value="{{ old('title_ar', $career->title_ar) }}" class="form-control" id="title_ar" dir="rtl"
                                        placeholder="اكتب المسمى الوظيفي بالعربية">
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="reference_code">Reference Code</label>
                                    <input type="text" name="reference_code" value="{{ old('reference_code', $career->reference_code) }}" class="form-control" id="reference_code">
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="department">Department <span class="text-danger">*</span></label>
                                    <input type="text" name="department" value="{{ old('department', $career->department) }}" class="form-control" id="department" required>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="department_ar">Arabic Department</label>
                                    <input type="text" name="department_ar" value="{{ old('department_ar', $career->department_ar) }}" class="form-control" id="department_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="location">Location <span class="text-danger">*</span></label>
                                    <input type="text" name="location" value="{{ old('location', $career->location) }}" class="form-control" id="location" required>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="location_ar">Arabic Location</label>
                                    <input type="text" name="location_ar" value="{{ old('location_ar', $career->location_ar) }}" class="form-control" id="location_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="employment_type">Employment Type <span class="text-danger">*</span></label>
                                    <input type="text" name="employment_type" value="{{ old('employment_type', $career->employment_type) }}" class="form-control" id="employment_type" required>
                                </div>
                                <div class="mb-3 col-md-4">
                                    <label class="form-label" for="employment_type_ar">Arabic Employment Type</label>
                                    <input type="text" name="employment_type_ar" value="{{ old('employment_type_ar', $career->employment_type_ar) }}" class="form-control" id="employment_type_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="experience_level">Experience Level <span class="text-danger">*</span></label>
                                    <input type="text" name="experience_level" value="{{ old('experience_level', $career->experience_level) }}" class="form-control" id="experience_level" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label" for="experience_level_ar">Arabic Experience Level</label>
                                    <input type="text" name="experience_level_ar" value="{{ old('experience_level_ar', $career->experience_level_ar) }}" class="form-control" id="experience_level_ar" dir="rtl">
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label" for="vacancies">Vacancies <span class="text-danger">*</span></label>
                                    <input type="number" min="1" name="vacancies" value="{{ old('vacancies', $career->vacancies) }}" class="form-control" id="vacancies" required>
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label" for="sort_order">Sort Order</label>
                                    <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $career->sort_order) }}" class="form-control" id="sort_order">
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="summary">Opening Summary <span class="text-danger">*</span></label>
                                    <textarea name="summary" class="form-control" id="summary" rows="4" minlength="40" required>{{ old('summary', $career->summary) }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="summary_ar">Arabic Opening Summary</label>
                                    <textarea name="summary_ar" class="form-control" id="summary_ar" rows="4" dir="rtl"
                                        placeholder="اكتب ملخص الوظيفة بالعربية">{{ old('summary_ar', $career->summary_ar) }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="responsibilities">Key Responsibilities <span class="text-danger">*</span></label>
                                    <textarea name="responsibilities" class="form-control" id="responsibilities" rows="6" minlength="40" required>{{ old('responsibilities', $career->responsibilities) }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="responsibilities_ar">Arabic Key Responsibilities</label>
                                    <textarea name="responsibilities_ar" class="form-control" id="responsibilities_ar" rows="6" dir="rtl">{{ old('responsibilities_ar', $career->responsibilities_ar) }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="requirements">Core Requirements <span class="text-danger">*</span></label>
                                    <textarea name="requirements" class="form-control" id="requirements" rows="6" minlength="40" required>{{ old('requirements', $career->requirements) }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="requirements_ar">Arabic Core Requirements</label>
                                    <textarea name="requirements_ar" class="form-control" id="requirements_ar" rows="6" dir="rtl">{{ old('requirements_ar', $career->requirements_ar) }}</textarea>
                                </div>
                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="image">Opening Image</label>
                                    @if ($career->image_url)
                                        <div class="mb-2">
                                            <img src="{{ $career->image_url }}" alt="{{ $career->title }}" class="rounded border" style="max-width: 220px; height: 130px; object-fit: cover;">
                                        </div>
                                    @endif
                                    <input type="file" name="image" class="form-control" id="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                    <small class="text-muted">Optional replacement image. JPG, JPEG, PNG, or WEBP only. Maximum 2 MB.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-4 col-md-12 col-12">
                    <div class="mb-4 card">
                        <div class="card-header">
                            <h4 class="mb-0"><i class="fa-solid fa-circle-info me-2"></i>Publishing</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 col-md-12">
                                <label class="form-label" for="status">Opening Status</label>
                                <select name="status" class="form-select text-dark" id="status">
                                    <option value="1" {{ old('status', $career->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $career->status) == 0 ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>
                            <p class="mb-0 text-muted small">Keep the public careers page aligned by setting only genuinely open roles to Active.</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('backend_Career_Index') }}" class="btn btn-outline-primary me-2">Cancel</a>
                        <button class="btn btn-outline-danger me-2" type="reset">Reset</button>
                        <button class="btn btn-primary" type="submit">Update Opening</button>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection
