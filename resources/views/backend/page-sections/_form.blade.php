@php
    $section = $section ?? null;
    $isEdit = (bool) $section;
@endphp

<style>
    .page-section-editor-help {
        border: 1px solid #e4eaf2;
        border-radius: 14px;
        padding: 12px 14px;
        background: #f8fafc;
        color: #475569;
        line-height: 1.55;
    }

    .page-section-item-editor {
        border: 1px solid #e4eaf2 !important;
        border-radius: 18px !important;
        background: linear-gradient(180deg, #ffffff, #f8fafc) !important;
        box-shadow: 0 12px 26px rgba(15, 23, 42, .05);
    }

    .page-section-item-editor .form-label {
        font-weight: 700;
        color: #0f172a;
    }

    .page-section-item-editor textarea,
    .page-section-item-editor input {
        overflow-wrap: anywhere;
    }

    .page-section-item-preview {
        width: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        border-radius: 14px;
    }
</style>

<div class="row">
    <div class="col-xl-8 col-lg-7 col-12">
        <div class="mb-4 card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fa-solid fa-pen-to-square me-2"></i>Editable Section Content</h4>
            </div>
            <div class="card-body">
                <div class="row gx-3">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="page_key">Page <span class="text-danger">*</span></label>
                        <select name="page_key" id="page_key" class="form-select text-dark" required>
                            @foreach ($pageOptions as $key => $label)
                                <option value="{{ $key }}" @selected(old('page_key', $section->page_key ?? 'home') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="section_key">Section Key <span class="text-danger">*</span></label>
                        <input type="text" name="section_key" id="section_key" value="{{ old('section_key', $section->section_key ?? '') }}" class="form-control" placeholder="client_trust" required>
                        <small class="text-muted">Use stable keys like client_trust, saudi_coverage, project_highlights, final_cta.</small>
                    </div>
                    <div class="mb-3 col-md-12">
                        <label class="form-label" for="label">Admin Label</label>
                        <input type="text" name="label" id="label" value="{{ old('label', $section->label ?? '') }}" class="form-control" placeholder="Homepage Client Trust">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="title_en">English Title</label>
                        <input type="text" name="title_en" id="title_en" value="{{ old('title_en', $section->title_en ?? '') }}" class="form-control">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="title_ar">Arabic Title</label>
                        <input type="text" name="title_ar" id="title_ar" value="{{ old('title_ar', $section->title_ar ?? '') }}" class="form-control" dir="rtl">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="subtitle_en">English Subtitle / Tagline</label>
                        <input type="text" name="subtitle_en" id="subtitle_en" value="{{ old('subtitle_en', $section->subtitle_en ?? '') }}" class="form-control">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="subtitle_ar">Arabic Subtitle / Tagline</label>
                        <input type="text" name="subtitle_ar" id="subtitle_ar" value="{{ old('subtitle_ar', $section->subtitle_ar ?? '') }}" class="form-control" dir="rtl">
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="body_en">English Body</label>
                        <textarea name="body_en" id="body_en" class="form-control" rows="7">{{ old('body_en', $section->body_en ?? '') }}</textarea>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="body_ar">Arabic Body</label>
                        <textarea name="body_ar" id="body_ar" class="form-control" rows="7" dir="rtl">{{ old('body_ar', $section->body_ar ?? '') }}</textarea>
                    </div>
                    <div class="mb-3 col-md-12">
                        <label class="form-label" for="items_json">Section Items JSON</label>
                        <textarea name="items_json" id="items_json" class="form-control" rows="10" spellcheck="false">{{ old('items_json', $section && $section->items_json ? json_encode($section->items_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                        <small class="text-muted">Optional legacy payload. Structured items below sync into this field for current frontend sections.</small>
                    </div>
                    <div class="mb-3 col-md-12">
                        <label class="form-label" for="settings_json">Section Settings JSON</label>
                        <textarea name="settings_json" id="settings_json" class="form-control" rows="5" spellcheck="false">{{ old('settings_json', $section && $section->settings_json ? json_encode($section->settings_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                        <small class="text-muted">Optional layout/CTA settings such as {"layout":"grid","cta_style":"primary"}.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4 card">
            <div class="card-header d-md-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0"><i class="fa-solid fa-layer-group me-2"></i>Structured Section Items</h4>
                    <small class="text-muted">Manage cards, chips, CTAs, project highlights, and bilingual content without editing raw JSON.</small>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3 page-section-editor-help">
                    Use structured rows for editable English/Arabic cards, CTAs, chips, and images. Keep Source Type/Slug pointed to existing services, blogs, projects, or locations when possible instead of creating duplicate records.
                </div>
                @foreach (($sectionItemRows ?? collect()) as $index => $itemRow)
                    <div class="p-3 mb-3 page-section-item-editor">
                        <div class="row g-3">
                            <input type="hidden" name="section_items[{{ $index }}][id]" value="{{ old("section_items.$index.id", $itemRow['id'] ?? '') }}">
                            <div class="col-md-3">
                                <label class="form-label">Item Key</label>
                                <input type="text" name="section_items[{{ $index }}][item_key]" value="{{ old("section_items.$index.item_key", $itemRow['item_key'] ?? '') }}" class="form-control" placeholder="cleaning-card">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Source Type</label>
                                <select name="section_items[{{ $index }}][source_type]" class="form-select text-dark">
                                    @foreach (($sourceTypeOptions ?? ['' => 'Manual item']) as $value => $label)
                                        <option value="{{ $value }}" @selected(old("section_items.$index.source_type", $itemRow['source_type'] ?? '') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Source Slug</label>
                                <input type="text" name="section_items[{{ $index }}][source_slug]" value="{{ old("section_items.$index.source_slug", $itemRow['source_slug'] ?? '') }}" class="form-control" placeholder="facilities-management">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Sort / Status</label>
                                <div class="d-flex gap-2">
                                    <input type="number" min="0" name="section_items[{{ $index }}][sort_order]" value="{{ old("section_items.$index.sort_order", $itemRow['sort_order'] ?? (($index + 1) * 10)) }}" class="form-control">
                                    <select name="section_items[{{ $index }}][status]" class="form-select text-dark">
                                        <option value="1" @selected(old("section_items.$index.status", $itemRow['status'] ?? 1) == 1)>Active</option>
                                        <option value="0" @selected(old("section_items.$index.status", $itemRow['status'] ?? 1) == 0)>Draft</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">English Title</label>
                                <input type="text" name="section_items[{{ $index }}][title_en]" value="{{ old("section_items.$index.title_en", $itemRow['title_en'] ?? '') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Arabic Title</label>
                                <input type="text" name="section_items[{{ $index }}][title_ar]" value="{{ old("section_items.$index.title_ar", $itemRow['title_ar'] ?? '') }}" class="form-control" dir="rtl">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">English Subtitle</label>
                                <input type="text" name="section_items[{{ $index }}][subtitle_en]" value="{{ old("section_items.$index.subtitle_en", $itemRow['subtitle_en'] ?? '') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Arabic Subtitle</label>
                                <input type="text" name="section_items[{{ $index }}][subtitle_ar]" value="{{ old("section_items.$index.subtitle_ar", $itemRow['subtitle_ar'] ?? '') }}" class="form-control" dir="rtl">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">English Tag</label>
                                <input type="text" name="section_items[{{ $index }}][tag_en]" value="{{ old("section_items.$index.tag_en", $itemRow['tag_en'] ?? '') }}" class="form-control" placeholder="Cleaning Services">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Arabic Tag</label>
                                <input type="text" name="section_items[{{ $index }}][tag_ar]" value="{{ old("section_items.$index.tag_ar", $itemRow['tag_ar'] ?? '') }}" class="form-control" dir="rtl">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">English Body</label>
                                <textarea name="section_items[{{ $index }}][body_en]" class="form-control" rows="4">{{ old("section_items.$index.body_en", $itemRow['body_en'] ?? '') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Arabic Body</label>
                                <textarea name="section_items[{{ $index }}][body_ar]" class="form-control" rows="4" dir="rtl">{{ old("section_items.$index.body_ar", $itemRow['body_ar'] ?? '') }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">CTA Label EN</label>
                                <input type="text" name="section_items[{{ $index }}][cta_label_en]" value="{{ old("section_items.$index.cta_label_en", $itemRow['cta_label_en'] ?? '') }}" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">CTA Label AR</label>
                                <input type="text" name="section_items[{{ $index }}][cta_label_ar]" value="{{ old("section_items.$index.cta_label_ar", $itemRow['cta_label_ar'] ?? '') }}" class="form-control" dir="rtl">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CTA URL</label>
                                <input type="text" name="section_items[{{ $index }}][cta_url]" value="{{ old("section_items.$index.cta_url", $itemRow['cta_url'] ?? '') }}" class="form-control" placeholder="/contact">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Icon Class</label>
                                <input type="text" name="section_items[{{ $index }}][icon]" value="{{ old("section_items.$index.icon", $itemRow['icon'] ?? '') }}" class="form-control" placeholder="fa-solid fa-check">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Metadata JSON</label>
                                <textarea name="section_items[{{ $index }}][metadata_json]" class="form-control" rows="3" spellcheck="false">{{ old("section_items.$index.metadata_json", $itemRow['metadata_json'] ?? '') }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Item Image</label>
                                @if (!empty($itemRow['image_url']))
                                    <div class="mb-2">
                                        <img src="{{ $itemRow['image_url'] }}" alt="{{ $itemRow['title_en'] ?? 'Section item' }}" class="border page-section-item-preview">
                                    </div>
                                @elseif (!empty($itemRow['image']))
                                    <div class="mb-2 small text-muted">Current image: {{ $itemRow['image'] }}</div>
                                @endif
                                <input type="file" name="section_item_images[{{ $index }}]" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                                <small class="text-muted d-block mt-1">Leave empty to keep the current image. Uploading a new file safely replaces this item image.</small>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="section_items[{{ $index }}][_delete]" value="1" id="section_item_delete_{{ $index }}">
                                    <label class="form-check-label text-danger" for="section_item_delete_{{ $index }}">Remove this item</label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5 col-12">
        <div class="mb-4 card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fa-solid fa-image me-2"></i>Image & Publishing</h4>
            </div>
            <div class="card-body">
                @if ($isEdit && $section->imageUrl())
                    <div class="mb-3">
                        <img src="{{ $section->imageUrl() }}" alt="{{ $section->label ?? $section->section_key }}" class="rounded border w-100" style="max-height: 220px; object-fit: cover;">
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label" for="image">Section Image</label>
                    <input type="file" name="image" id="image" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                    <small class="text-muted">Optional replacement image. Existing image is kept if no new image is uploaded.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="sort_order">Sort Order</label>
                    <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $section->sort_order ?? 0) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <select name="status" id="status" class="form-select text-dark">
                        <option value="1" @selected(old('status', $section->status ?? 1) == 1)>Active</option>
                        <option value="0" @selected(old('status', $section->status ?? 1) == 0)>Draft</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('backend_Page_Sections_Index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update Section' : 'Save Section' }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
