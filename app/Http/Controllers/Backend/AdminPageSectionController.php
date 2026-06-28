<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PageSection;
use App\Models\PageSectionItem;
use App\Support\AdminImageUpload;
use App\Support\PsfmEditableSectionCoverage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPageSectionController extends Controller
{
    public function index(Request $request): View
    {
        $query = PageSection::query()->latest('updated_at');

        if ($request->filled('page_key')) {
            $query->where('page_key', $request->input('page_key'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $sections = $query->paginate(20)->withQueryString();
        $pageOptions = $this->pageOptions();
        $totalSections = PageSection::count();
        $activeSections = PageSection::where('status', 1)->count();
        $draftSections = PageSection::where('status', 0)->count();
        $pagesWithSections = PageSection::query()->distinct('page_key')->count('page_key');
        $pageSectionIntelligence = $this->pageSectionIntelligence($totalSections, $activeSections, $draftSections, $pagesWithSections);
        $pageSectionOptions = $this->pageSectionOptions($activeSections, $draftSections);
        $editableCoverageMatrix = PsfmEditableSectionCoverage::matrix();
        $editableCoverageSummary = PsfmEditableSectionCoverage::summary();

        return view('backend.page-sections.index', compact(
            'sections',
            'pageOptions',
            'pageSectionIntelligence',
            'pageSectionOptions',
            'editableCoverageMatrix',
            'editableCoverageSummary'
        ));
    }

    public function create(): View
    {
        $pageOptions = $this->pageOptions();
        $sourceTypeOptions = $this->sourceTypeOptions();
        $sectionItemRows = collect([$this->blankItemRow(), $this->blankItemRow(), $this->blankItemRow()]);

        return view('backend.page-sections.create', compact('pageOptions', 'sourceTypeOptions', 'sectionItemRows'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $validated['image'] = AdminImageUpload::store($request->file('image'), 'media/page-sections', $validated['section_key']);
        }

        $section = PageSection::create($validated);
        $this->syncItems($request, $section);

        return redirect()->route('backend_Page_Sections_Index')->with('success_message', 'Page section has been saved successfully.');
    }

    public function edit(PageSection $section): View
    {
        $pageOptions = $this->pageOptions();
        $sourceTypeOptions = $this->sourceTypeOptions();
        $sectionItemRows = $this->itemRowsForForm($section);

        return view('backend.page-sections.edit', compact('section', 'pageOptions', 'sourceTypeOptions', 'sectionItemRows'));
    }

    public function update(Request $request, PageSection $section): RedirectResponse
    {
        $validated = $this->validatedData($request, $section);

        if ($request->hasFile('image')) {
            $validated['image'] = AdminImageUpload::replace($section->image, $request->file('image'), 'media/page-sections', $validated['section_key']);
        }

        $section->update($validated);
        $this->syncItems($request, $section);

        return redirect()->back()->with('success_message', 'Page section has been updated successfully.');
    }

    public function status(Request $request, PageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['0', '1'])],
        ]);

        $section->update(['status' => (int) $validated['status']]);

        return redirect()->back()->with('success_message', 'Page section status updated successfully.');
    }

    private function validatedData(Request $request, ?PageSection $section = null): array
    {
        $sectionId = $section?->id;

        $validated = $request->validate([
            'page_key' => ['required', 'string', 'max:80'],
            'section_key' => [
                'required',
                'string',
                'max:120',
                Rule::unique('page_sections', 'section_key')
                    ->where(fn ($query) => $query->where('page_key', $request->input('page_key')))
                    ->ignore($sectionId),
            ],
            'label' => ['nullable', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'subtitle_ar' => ['nullable', 'string', 'max:255'],
            'body_en' => ['nullable', 'string'],
            'body_ar' => ['nullable', 'string'],
            'items_json' => ['nullable', 'json'],
            'settings_json' => ['nullable', 'json'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status' => ['required', Rule::in(['0', '1'])],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['status'] = (int) $validated['status'];
        $validated['items_json'] = filled($validated['items_json'] ?? null)
            ? json_decode($validated['items_json'], true)
            : null;
        $validated['settings_json'] = filled($validated['settings_json'] ?? null)
            ? json_decode($validated['settings_json'], true)
            : null;

        return $validated;
    }

    private function syncItems(Request $request, PageSection $section): void
    {
        if (!Schema::hasTable('page_section_items')) {
            return;
        }

        $rows = $request->input('section_items', []);

        if (!is_array($rows)) {
            return;
        }

        $request->validate([
            'section_items' => ['nullable', 'array'],
            'section_items.*.id' => ['nullable', 'integer'],
            'section_items.*.item_key' => ['nullable', 'string', 'max:120'],
            'section_items.*.source_type' => ['nullable', Rule::in(array_keys($this->sourceTypeOptions()))],
            'section_items.*.source_slug' => ['nullable', 'string', 'max:180'],
            'section_items.*.title_en' => ['nullable', 'string', 'max:255'],
            'section_items.*.title_ar' => ['nullable', 'string', 'max:255'],
            'section_items.*.subtitle_en' => ['nullable', 'string', 'max:255'],
            'section_items.*.subtitle_ar' => ['nullable', 'string', 'max:255'],
            'section_items.*.tag_en' => ['nullable', 'string', 'max:255'],
            'section_items.*.tag_ar' => ['nullable', 'string', 'max:255'],
            'section_items.*.body_en' => ['nullable', 'string'],
            'section_items.*.body_ar' => ['nullable', 'string'],
            'section_items.*.cta_label_en' => ['nullable', 'string', 'max:255'],
            'section_items.*.cta_label_ar' => ['nullable', 'string', 'max:255'],
            'section_items.*.cta_url' => ['nullable', 'string', 'max:2048'],
            'section_items.*.icon' => ['nullable', 'string', 'max:120'],
            'section_items.*.metadata_json' => ['nullable', 'json'],
            'section_items.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'section_items.*.status' => ['nullable', Rule::in(['0', '1'])],
            'section_items.*._delete' => ['nullable', Rule::in(['0', '1'])],
            'section_item_images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ]);

        $images = $request->file('section_item_images', []);

        foreach ($rows as $index => $row) {
            $existing = !empty($row['id'])
                ? $section->items()->whereKey((int) $row['id'])->first()
                : null;

            if (!empty($row['_delete'])) {
                if ($existing) {
                    AdminImageUpload::delete($existing->image, 'media/page-section-items');
                    $existing->delete();
                }
                continue;
            }

            $image = $images[$index] ?? null;
            $hasImage = $image instanceof UploadedFile && $image->isValid();
            $isBlank = !$hasImage && collect($row)
                ->except(['id', 'sort_order', 'status', '_delete'])
                ->filter(fn ($value) => filled($value))
                ->isEmpty();

            if ($isBlank) {
                continue;
            }

            $payload = [
                'page_section_id' => $section->id,
                'item_key' => $row['item_key'] ?? null,
                'source_type' => $row['source_type'] ?? null,
                'source_slug' => $row['source_slug'] ?? null,
                'title_en' => $row['title_en'] ?? null,
                'title_ar' => $row['title_ar'] ?? null,
                'subtitle_en' => $row['subtitle_en'] ?? null,
                'subtitle_ar' => $row['subtitle_ar'] ?? null,
                'tag_en' => $row['tag_en'] ?? null,
                'tag_ar' => $row['tag_ar'] ?? null,
                'body_en' => $row['body_en'] ?? null,
                'body_ar' => $row['body_ar'] ?? null,
                'cta_label_en' => $row['cta_label_en'] ?? null,
                'cta_label_ar' => $row['cta_label_ar'] ?? null,
                'cta_url' => $row['cta_url'] ?? null,
                'icon' => $row['icon'] ?? null,
                'metadata_json' => filled($row['metadata_json'] ?? null) ? json_decode($row['metadata_json'], true) : null,
                'sort_order' => (int) ($row['sort_order'] ?? (($index + 1) * 10)),
                'status' => (int) ($row['status'] ?? 1),
            ];

            if ($hasImage) {
                $payload['image'] = $existing
                    ? AdminImageUpload::replace($existing->image, $image, 'media/page-section-items', $row['title_en'] ?? $row['item_key'] ?? 'section-item')
                    : AdminImageUpload::store($image, 'media/page-section-items', $row['title_en'] ?? $row['item_key'] ?? 'section-item');
            }

            if ($existing) {
                $existing->update($payload);
            } else {
                PageSectionItem::create($payload);
            }
        }

        $section->load('items');
        $itemsPayload = $section->structuredItemsPayload();
        $currentPayload = (array) ($section->items_json ?? []);

        if (!empty($itemsPayload)) {
            $section->items_json = array_is_list($currentPayload)
                ? $itemsPayload
                : array_merge($currentPayload, ['items' => $itemsPayload]);
            $section->save();
        }
    }

    private function itemRowsForForm(PageSection $section)
    {
        $rows = collect();

        if (Schema::hasTable('page_section_items')) {
            $section->loadMissing('items');
            $rows = $section->items->map(fn (PageSectionItem $item) => [
                'id' => $item->id,
                'item_key' => $item->item_key,
                'source_type' => $item->source_type,
                'source_slug' => $item->source_slug,
                'title_en' => $item->title_en,
                'title_ar' => $item->title_ar,
                'subtitle_en' => $item->subtitle_en,
                'subtitle_ar' => $item->subtitle_ar,
                'tag_en' => $item->tag_en,
                'tag_ar' => $item->tag_ar,
                'body_en' => $item->body_en,
                'body_ar' => $item->body_ar,
                'cta_label_en' => $item->cta_label_en,
                'cta_label_ar' => $item->cta_label_ar,
                'cta_url' => $item->cta_url,
                'image' => $item->image,
                'image_url' => $item->imageUrl(),
                'icon' => $item->icon,
                'metadata_json' => $item->metadata_json ? json_encode($item->metadata_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                'sort_order' => $item->sort_order,
                'status' => $item->status,
            ]);
        }

        if ($rows->isEmpty()) {
            $rawPayload = (array) ($section->items_json ?? []);
            $rawItems = isset($rawPayload['items']) && is_array($rawPayload['items'])
                ? $rawPayload['items']
                : (array_is_list($rawPayload) ? $rawPayload : []);

            $rows = collect($rawItems)
                ->filter(fn ($item) => is_array($item))
                ->map(fn ($item, $index) => $this->rowFromJsonItem($item, $index));
        }

        return $rows
            ->concat([$this->blankItemRow(), $this->blankItemRow(), $this->blankItemRow()])
            ->values();
    }

    private function rowFromJsonItem(array $item, int $index): array
    {
        return array_merge($this->blankItemRow(), [
            'item_key' => $item['key'] ?? $item['item_key'] ?? null,
            'source_type' => $item['source_type'] ?? null,
            'source_slug' => $item['source_slug'] ?? null,
            'title_en' => $item['title_en'] ?? $item['title'] ?? null,
            'title_ar' => $item['title_ar'] ?? null,
            'subtitle_en' => $item['subtitle_en'] ?? $item['subtitle'] ?? null,
            'subtitle_ar' => $item['subtitle_ar'] ?? null,
            'tag_en' => $item['tag_en'] ?? $item['tag'] ?? $item['service'] ?? null,
            'tag_ar' => $item['tag_ar'] ?? null,
            'body_en' => $item['body_en'] ?? $item['description'] ?? $item['scope'] ?? $item['summary'] ?? $item['text'] ?? null,
            'body_ar' => $item['body_ar'] ?? null,
            'cta_label_en' => $item['cta_label_en'] ?? $item['cta_label'] ?? null,
            'cta_label_ar' => $item['cta_label_ar'] ?? null,
            'cta_url' => $item['cta_url'] ?? $item['url'] ?? null,
            'image' => $item['image'] ?? null,
            'icon' => $item['icon'] ?? null,
            'metadata_json' => json_encode(array_diff_key($item, array_flip([
                'key', 'item_key', 'source_type', 'source_slug', 'title', 'title_en', 'title_ar',
                'subtitle', 'subtitle_en', 'subtitle_ar', 'tag', 'tag_en', 'tag_ar', 'service',
                'description', 'scope', 'summary', 'text', 'body_en', 'body_ar', 'cta_label',
                'cta_label_en', 'cta_label_ar', 'cta_url', 'url', 'image', 'icon',
            ])), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'sort_order' => ($index + 1) * 10,
            'status' => 1,
        ]);
    }

    private function blankItemRow(): array
    {
        return [
            'id' => null,
            'item_key' => null,
            'source_type' => null,
            'source_slug' => null,
            'title_en' => null,
            'title_ar' => null,
            'subtitle_en' => null,
            'subtitle_ar' => null,
            'tag_en' => null,
            'tag_ar' => null,
            'body_en' => null,
            'body_ar' => null,
            'cta_label_en' => null,
            'cta_label_ar' => null,
            'cta_url' => null,
            'image' => null,
            'image_url' => null,
            'icon' => null,
            'metadata_json' => null,
            'sort_order' => 0,
            'status' => 1,
        ];
    }

    private function pageOptions(): array
    {
        return [
            'home' => 'Homepage',
            'about' => 'About Page',
            'industries' => 'Industries Page',
            'service' => 'Services Page',
            'service_detail' => 'Service Detail Pages',
            'contact' => 'Contact Page',
            'blog' => 'Blog Pages',
            'project' => 'Project Pages',
            'locations' => 'Location Pages',
            'vendors_registration' => 'Vendor Registration',
            'vendors' => 'Vendor Registration (Legacy Key)',
            'careers' => 'Careers / Job Apply',
            'policies' => 'Policy Pages',
            'global' => 'Global / Shared CTA',
        ];
    }

    private function sourceTypeOptions(): array
    {
        return [
            '' => 'Manual item',
            'service' => 'Existing Service',
            'blog' => 'Existing Blog',
            'project' => 'Existing Project',
            'location' => 'Existing Location',
            'service_area' => 'SEO Service Area',
            'contact' => 'Contact / CTA',
        ];
    }

    private function pageSectionIntelligence(int $total, int $active, int $draft, int $pagesWithSections): array
    {
        return [
            [
                'label' => 'Editable Sections',
                'value' => $total,
                'description' => 'CMS-controlled sections available for PSFM page content management.',
                'route' => route('backend_Page_Sections_Index'),
                'tone' => 'bg-primary',
            ],
            [
                'label' => 'Active Sections',
                'value' => $active,
                'description' => 'Live editable sections currently supporting public content.',
                'route' => route('backend_Page_Sections_Index', ['status' => 1]),
                'tone' => $active > 0 ? 'bg-success' : 'bg-warning text-dark',
            ],
            [
                'label' => 'Draft Sections',
                'value' => $draft,
                'description' => 'Draft CMS sections kept unpublished until content is approved.',
                'route' => route('backend_Page_Sections_Index', ['status' => 0]),
                'tone' => $draft > 0 ? 'bg-danger' : 'bg-success',
            ],
            [
                'label' => 'Pages Covered',
                'value' => $pagesWithSections,
                'description' => 'Distinct page groups that have editable admin-managed sections.',
                'route' => route('backend_Page_Sections_Index'),
                'tone' => 'bg-info text-dark',
            ],
        ];
    }

    private function pageSectionOptions(int $active, int $draft): array
    {
        return [
            [
                'title' => 'CMS content safety',
                'description' => 'Use page sections for approved copy, CTAs, and proof blocks without changing routes, slugs, or template structure.',
            ],
            [
                'title' => 'Bilingual readiness',
                'description' => 'Before activating a section, confirm English and Arabic wording fit PSFM corporate tone and do not make unsupported claims.',
            ],
            [
                'title' => 'Draft review discipline',
                'description' => $draft > 0
                    ? 'Review draft sections for CTA URLs, image quality, sort order, and mobile readability before activation.'
                    : 'No draft section backlog. Continue using drafts for safe review before public display.',
            ],
            [
                'title' => 'Public content coverage',
                'description' => $active > 0
                    ? 'Active sections are available. Keep page-level messaging aligned with service, SEO, and sales priorities.'
                    : 'No active CMS sections are visible. Activate only approved content blocks.',
            ],
        ];
    }
}
